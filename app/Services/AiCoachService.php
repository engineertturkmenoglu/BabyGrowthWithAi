<?php

namespace App\Services;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\Baby;
use App\Models\User;
use App\Services\AiInsightService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiCoachService
{
    /**
     * Send a message to the AI coach and get a response.
     */
    public function chat(AiConversation $conversation, string $userMessage): AiMessage
    {
        // Save user message
        $conversation->messages()->create([
            'role' => 'user',
            'content' => $userMessage,
        ]);

        // Build messages array
        $messages = $this->buildMessages($conversation);

        // Call the configured AI provider
        $provider = config('ai.provider', 'groq');
        $response = match ($provider) {
            'groq' => $this->callGroq($messages),
            'gemini' => $this->callGemini($messages),
            'openai' => $this->callOpenAI($messages),
            default => ['content' => $this->getFallbackResponse(), 'tokens_used' => 0],
        };

        // Save assistant message
        $aiMessage = $conversation->messages()->create([
            'role' => 'assistant',
            'content' => $response['content'],
            'tokens_used' => $response['tokens_used'] ?? null,
        ]);

        // Update conversation title if it's the first exchange
        if ($conversation->messages()->count() <= 2 && !$conversation->title) {
            $conversation->update([
                'title' => \Str::limit($userMessage, 50),
            ]);
        }

        // Extract and save AI insight for baby analytics
        try {
            $insightService = app(AiInsightService::class);
            $insightService->extractInsight(
                userQuestion: $userMessage,
                aiResponse: $response['content'],
                baby: $conversation->baby,
                userId: $conversation->user_id,
                conversationId: $conversation->id,
            );
        } catch (\Throwable $e) {
            Log::warning('Failed to extract AI insight', ['error' => $e->getMessage()]);
        }

        return $aiMessage;
    }

    /**
     * Invalidate cached baby context. Call when new sleep/feeding/diaper/health/growth
     * records are added so next message gets fresh data.
     */
    public static function invalidateBabyContextCache(Baby $baby): void
    {
        Cache::forget("ai_coach_context:baby:{$baby->id}");
    }

    /**
     * Build the messages array for the AI API.
     */
    protected function buildMessages(AiConversation $conversation): array
    {
        $messages = [];

        // System prompt
        $messages[] = [
            'role' => 'system',
            'content' => $this->buildSystemPrompt($conversation),
        ];

        // Conversation history (limit to last N messages)
        $maxMessages = config('ai.limits.max_conversation_messages', 50);
        $history = $conversation->messages()
            ->orderBy('created_at')
            ->limit($maxMessages)
            ->get();

        foreach ($history as $msg) {
            $messages[] = [
                'role' => $msg->role,
                'content' => $msg->content,
            ];
        }

        return $messages;
    }

    /**
     * Build the system prompt with baby context.
     */
    protected function buildSystemPrompt(AiConversation $conversation): string
    {
        $basePrompt = config('ai.system_prompt');

        // Add baby context if available
        $baby = $conversation->baby;
        if ($baby) {
            $context = $this->getBabyContext($baby);
            $basePrompt .= "\n\n--- BABY CONTEXT ---\n" . $context;
        }

        return $basePrompt;
    }

    /**
     * Get contextual information about the baby for the AI.
     * Uses cache to avoid recalculating on every message (token maliyeti optimizasyonu).
     */
    protected function getBabyContext(Baby $baby): string
    {
        $ttl = config('ai.context_cache_ttl', 300);
        $cacheKey = "ai_coach_context:baby:{$baby->id}";

        return Cache::remember($cacheKey, $ttl, fn () => $this->buildBabyContext($baby));
    }

    /**
     * Build raw baby context (uncached). Used internally by getBabyContext.
     */
    protected function buildBabyContext(Baby $baby): string
    {
        $ageWeeks = $baby->age_in_weeks;
        $ageMonths = $baby->age_in_months;

        $context = "=== BABY PROFILE ===\n";
        $context .= "Name: {$baby->name}\n";
        $context .= "Age: {$ageMonths} months ({$ageWeeks} weeks, {$baby->age_in_days} days)\n";
        $context .= "Birth Date: {$baby->birth_date->format('d.m.Y')}\n";
        $context .= "Gender: " . ($baby->gender ?? 'not specified') . "\n";

        // --- RECOMMENDED SLEEP SCHEDULE ---
        $wakeWindow = \App\Models\WakeWindow::forAge($ageWeeks);
        if ($wakeWindow) {
            $windows = implode(', ', $wakeWindow->windows_minutes);
            $context .= "\n--- RECOMMENDED SCHEDULE ---\n";
            $context .= "Wake Windows: {$windows} minutes\n";
            $context .= "Naps/day: {$wakeWindow->nap_count}\n";
            $context .= "Day Sleep: {$wakeWindow->total_day_sleep_minutes} min\n";
            $context .= "Night Sleep: {$wakeWindow->total_night_sleep_minutes} min\n";
        }

        // --- GROWTH DATA (ALL) ---
        $growthRecords = $baby->growthRecords()->orderBy('measured_at', 'desc')->limit(5)->get();
        if ($growthRecords->isNotEmpty()) {
            $latest = $growthRecords->first();
            $context .= "\n--- GROWTH DATA ---\n";
            $context .= "Latest measurement ({$latest->measured_at->format('d.m.Y')}):\n";
            if ($latest->weight_kg) $context .= "  Weight: {$latest->weight_kg} kg\n";
            if ($latest->height_cm) $context .= "  Height: {$latest->height_cm} cm\n";
            if ($latest->head_circumference_cm) $context .= "  Head: {$latest->head_circumference_cm} cm\n";

            // Growth trend
            if ($growthRecords->count() >= 2) {
                $prev = $growthRecords->skip(1)->first();
                $daysBetween = (int) $prev->measured_at->diffInDays($latest->measured_at);
                if ($daysBetween > 0) {
                    if ($latest->weight_kg && $prev->weight_kg) {
                        $wDiff = round($latest->weight_kg - $prev->weight_kg, 2);
                        $context .= "  Weight trend: " . ($wDiff >= 0 ? "+{$wDiff}" : $wDiff) . " kg in {$daysBetween} days\n";
                    }
                    if ($latest->height_cm && $prev->height_cm) {
                        $hDiff = round($latest->height_cm - $prev->height_cm, 1);
                        $context .= "  Height trend: " . ($hDiff >= 0 ? "+{$hDiff}" : $hDiff) . " cm in {$daysBetween} days\n";
                    }
                }
            }

            // Growth prediction
            try {
                $predService = app(\App\Services\GrowthPredictionService::class);
                $predictions = $predService->predict($baby);
                if (!empty($predictions['predictions'])) {
                    $p3 = $predictions['predictions'][2] ?? null; // 3 month prediction
                    if ($p3) {
                        $context .= "  3-month prediction: ~{$p3['weight']}kg, ~{$p3['height']}cm\n";
                    }
                }
            } catch (\Throwable $e) {}
        }

        // --- SLEEP DATA (detailed) ---
        $recentSleeps = $baby->sleepRecords()
            ->whereNotNull('ended_at')
            ->latest('started_at')
            ->limit(10)
            ->get();

        if ($recentSleeps->isNotEmpty()) {
            $context .= "\n--- SLEEP DATA ---\n";
            $todayTotal = $baby->sleepRecords()->today()->completed()->sum('duration_minutes');
            $todayNaps = $baby->sleepRecords()->today()->naps()->count();
            $context .= "Today: {$todayTotal} min total, {$todayNaps} naps\n";

            // Last 7 days average
            $weekSleeps = $baby->sleepRecords()->where('started_at', '>=', now()->subDays(7))
                ->completed()->get();
            $dailyTotals = $weekSleeps->groupBy(fn($r) => $r->started_at->format('Y-m-d'))
                ->map(fn($g) => $g->sum('duration_minutes'));
            if ($dailyTotals->isNotEmpty()) {
                $avgSleep = round($dailyTotals->avg() / 60, 1);
                $context .= "7-day avg: {$avgSleep} hrs/day\n";
            }

            // Sleep quality
            $qualityRecords = $recentSleeps->where('quality', '>', 0);
            if ($qualityRecords->isNotEmpty()) {
                $avgQuality = round($qualityRecords->avg('quality'), 1);
                $context .= "Avg sleep quality: {$avgQuality}/5\n";
            }

            // Recent records with notes
            $context .= "Recent sleep:\n";
            foreach ($recentSleeps->take(5) as $sleep) {
                $context .= "- {$sleep->type}: {$sleep->started_at->format('d.m H:i')}-{$sleep->ended_at->format('H:i')} ({$sleep->duration_formatted})";
                if ($sleep->quality) $context .= " [quality: {$sleep->quality}/5]";
                if ($sleep->notes) $context .= " Note: {$sleep->notes}";
                $context .= "\n";
            }
        }

        // --- FEEDING DATA (comprehensive) ---
        $recentFeedings = $baby->feedingRecords()
            ->where('started_at', '>=', now()->subDay())
            ->latest('started_at')
            ->limit(10)
            ->get();

        if ($recentFeedings->isNotEmpty()) {
            $context .= "\n--- FEEDING DATA (Last 24h) ---\n";
            $breastCount = $recentFeedings->whereIn('type', ['breast_left', 'breast_right'])->count();
            $bottleCount = $recentFeedings->where('type', 'bottle')->count();
            $solidCount = $recentFeedings->where('type', 'solid')->count();
            $totalMl = $recentFeedings->sum('amount_ml');
            $avgDuration = $recentFeedings->where('duration_minutes', '>', 0)->avg('duration_minutes');

            $context .= "Total: {$recentFeedings->count()} feedings (Breast: {$breastCount}, Bottle: {$bottleCount}, Solid: {$solidCount})\n";
            if ($totalMl > 0) $context .= "Total volume: {$totalMl}ml\n";
            if ($avgDuration) $context .= "Avg duration: " . round($avgDuration) . " min\n";

            foreach ($recentFeedings->take(6) as $feed) {
                $context .= "- {$feed->getTypeLabel()}: {$feed->started_at->format('H:i')}";
                if ($feed->duration_minutes) $context .= " ({$feed->duration_minutes}min)";
                if ($feed->amount_ml) $context .= " {$feed->amount_ml}ml";
                if ($feed->food_name) $context .= " Food: {$feed->food_name}";
                if ($feed->notes) $context .= " | {$feed->notes}";
                $context .= "\n";
            }

            // Foods tried
            $allFoods = $baby->feedingRecords()
                ->where('type', 'solid')
                ->whereNotNull('food_name')
                ->where('food_name', '!=', '')
                ->pluck('food_name')
                ->map(fn($f) => mb_strtolower(trim($f)))
                ->unique()
                ->values();
            if ($allFoods->isNotEmpty()) {
                $context .= "All solid foods tried so far: " . $allFoods->implode(', ') . "\n";
            }
        }

        // --- DIAPER DATA (with colors) ---
        $recentDiapers = $baby->diaperRecords()
            ->where('changed_at', '>=', now()->subDay())
            ->latest('changed_at')
            ->get();

        if ($recentDiapers->isNotEmpty()) {
            $context .= "\n--- DIAPER DATA (Last 24h) ---\n";
            $wetCount = $recentDiapers->whereIn('type', ['wet', 'both'])->count();
            $dirtyCount = $recentDiapers->whereIn('type', ['dirty', 'both'])->count();
            $context .= "Total: {$recentDiapers->count()} changes (Wet: {$wetCount}, Dirty: {$dirtyCount})\n";

            // Color info
            $colorsUsed = $recentDiapers->whereNotNull('color')->where('color', '!=', '')->pluck('color')->countBy();
            if ($colorsUsed->isNotEmpty()) {
                $colorLabels = ['yellow' => 'Sari', 'green' => 'Yesil', 'brown' => 'Kahve', 'black' => 'Siyah', 'orange' => 'Turuncu', 'red' => 'Kirmizi', 'white' => 'Beyaz'];
                $colorStr = $colorsUsed->map(fn($c, $k) => ($colorLabels[$k] ?? $k) . ": {$c}")->implode(', ');
                $context .= "Diaper colors: {$colorStr}\n";
            }

            // Notes
            $diaperNotes = $recentDiapers->whereNotNull('notes')->where('notes', '!=', '')->pluck('notes');
            if ($diaperNotes->isNotEmpty()) {
                $context .= "Diaper notes: " . $diaperNotes->implode(' | ') . "\n";
            }

            // Hydration indicator
            $avgWetDaily = \App\Models\DiaperRecord::where('baby_id', $baby->id)
                ->whereIn('type', ['wet', 'both'])
                ->where('changed_at', '>=', now()->subDays(3))
                ->count() / 3;
            $context .= "Hydration (3-day avg wet/day): " . round($avgWetDaily, 1) . " (normal: 6+)\n";
        }

        // --- HEALTH DATA ---
        $recentHealth = $baby->healthRecords()
            ->latest('recorded_at')
            ->limit(10)
            ->get();

        if ($recentHealth->isNotEmpty()) {
            $context .= "\n--- HEALTH DATA ---\n";
            foreach ($recentHealth as $record) {
                $context .= "- [{$record->getTypeLabel()}] {$record->title}";
                if ($record->value) $context .= " ({$record->value}{$record->unit})";
                $context .= " - {$record->recorded_at->format('d.m.Y')}";
                if ($record->description) $context .= " | {$record->description}";
                $context .= "\n";
            }

            // Active medications
            $medications = $recentHealth->where('type', 'medication');
            if ($medications->isNotEmpty()) {
                $context .= "Active medications: " . $medications->pluck('title')->unique()->implode(', ') . "\n";
            }
        }

        // --- VACCINATION STATUS ---
        $schedule = collect(config('vaccination_schedule', []));
        $doneVaccineNames = $baby->healthRecords()->where('type', 'vaccination')->pluck('title')->toArray();
        $totalVaccines = $schedule->count();
        $doneCount = count($doneVaccineNames);
        if ($totalVaccines > 0) {
            $context .= "\n--- VACCINATION STATUS ---\n";
            $context .= "Progress: {$doneCount}/{$totalVaccines} completed\n";

            // Overdue vaccines
            $overdue = $schedule->filter(function ($v) use ($baby, $doneVaccineNames) {
                return !in_array($v['name'], $doneVaccineNames) && $baby->birth_date->addMonths($v['age_months'])->isPast();
            });
            if ($overdue->isNotEmpty()) {
                $context .= "OVERDUE: " . $overdue->pluck('name')->implode(', ') . "\n";
            }

            // Upcoming
            $upcoming = $schedule->filter(function ($v) use ($baby, $doneVaccineNames) {
                $dueDate = $baby->birth_date->addMonths($v['age_months']);
                return !in_array($v['name'], $doneVaccineNames) && !$dueDate->isPast() && (int) $dueDate->diffInDays(now()) <= 30;
            });
            if ($upcoming->isNotEmpty()) {
                $context .= "Upcoming (30 days): " . $upcoming->map(fn($v) => $v['name'] . " (" . $baby->birth_date->addMonths($v['age_months'])->format('d.m') . ")")->implode(', ') . "\n";
            }
        }

        // --- TEETHING STATUS ---
        $teethingRecords = \App\Models\TeethingRecord::where('baby_id', $baby->id)->get();
        $teethSchedule = collect(config('teething_schedule', []));
        if ($teethSchedule->isNotEmpty()) {
            $context .= "\n--- TEETHING STATUS ---\n";
            $emergedCount = $teethingRecords->count();
            $context .= "Teeth emerged: {$emergedCount}/20\n";

            if ($teethingRecords->isNotEmpty()) {
                $context .= "Emerged teeth: " . $teethingRecords->pluck('tooth_name')->implode(', ') . "\n";
                $lastTooth = $teethingRecords->sortByDesc('erupted_at')->first();
                if ($lastTooth && $lastTooth->erupted_at) {
                    $context .= "Last tooth: {$lastTooth->tooth_name} ({$lastTooth->erupted_at->format('d.m.Y')})\n";
                }
            }

            // Expected teeth now
            $expectedNow = $teethSchedule->filter(fn($t) => $ageMonths >= $t['range_start'] && $ageMonths <= $t['range_end']);
            $emergedPositions = $teethingRecords->pluck('position')->toArray();
            $expectedNotEmerged = $expectedNow->filter(fn($t) => !in_array($t['position'], $emergedPositions));
            if ($expectedNotEmerged->isNotEmpty()) {
                $context .= "Expected now but not emerged: " . $expectedNotEmerged->pluck('name')->implode(', ') . "\n";
            }

            // Late teeth
            $late = $teethSchedule->filter(fn($t) => $ageMonths > $t['range_end'] && !in_array($t['position'], $emergedPositions));
            if ($late->isNotEmpty()) {
                $context .= "LATE teeth: " . $late->pluck('name')->implode(', ') . "\n";
            }
        }

        // --- CROSS DATA ANALYSIS ---
        try {
            $crossService = app(\App\Services\CrossDataAnalysisService::class);

            // Wellness score
            $wellness = $crossService->overallWellnessScore($baby, 7);
            $context .= "\n--- WELLNESS SCORE (7-day) ---\n";
            $context .= "Overall: {$wellness['overall']}/100\n";
            $context .= "Sleep: {$wellness['sleep']}/100, Feeding: {$wellness['feeding']}/100, Hydration: {$wellness['hydration']}/100\n";
            $context .= "Growth: {$wellness['growth']}/100, Health: {$wellness['health']}/100, Vaccination: {$wellness['vaccination']}/100\n";

            // Teething-Sleep correlation
            $teethSleep = $crossService->teethingSleepCorrelation($baby);
            if ($teethSleep['active_teething'] ?? false) {
                $context .= "\n--- TEETHING-SLEEP ANALYSIS ---\n";
                $context .= $teethSleep['message'] . "\n";
            }

            // Hydration
            $hydration = $crossService->feedingDiaperHydration($baby);
            if ($hydration['hydration_status'] !== 'good') {
                $context .= "\n--- HYDRATION ALERT ---\n";
                $context .= $hydration['message'] . "\n";
            }

            // Food allergy detection
            $food = $crossService->foodAllergyDetection($baby, 30);
            if (!empty($food['suspicious_foods'])) {
                $context .= "\n--- FOOD ALLERGY ALERT ---\n";
                foreach ($food['alerts'] as $alert) {
                    $context .= "- {$alert}\n";
                }
            }

            // Diaper color
            $diaperColor = $crossService->diaperColorAnalysis($baby);
            if (!empty($diaperColor['alerts'])) {
                $context .= "\n--- DIAPER COLOR ALERT ---\n";
                foreach ($diaperColor['alerts'] as $alert) {
                    $context .= "- [{$alert['severity']}/3] {$alert['message']}\n";
                }
            }

            // Sleep quality
            $sleepQuality = $crossService->sleepQualityAnalysis($baby);
            if ($sleepQuality['has_data'] ?? false) {
                $context .= "\n--- SLEEP QUALITY ---\n";
                $context .= "{$sleepQuality['message']} Trend: {$sleepQuality['trend_label']}\n";
                if ($sleepQuality['night_quality'] > 0) {
                    $context .= "Night: {$sleepQuality['night_quality']}/5, Nap: {$sleepQuality['nap_quality']}/5\n";
                }
            }

            // Daily patterns
            $pattern = $crossService->dailyPatternAnalysis($baby);
            if ($pattern['best_nap_time'] ?? null) {
                $context .= "\n--- OBSERVED PATTERNS ---\n";
                $context .= "Best nap time: {$pattern['best_nap_time']}\n";
                if ($pattern['usual_bedtime']) $context .= "Usual bedtime: {$pattern['usual_bedtime']}\n";
                if ($pattern['peak_feeding_hour']) $context .= "Peak feeding hour: {$pattern['peak_feeding_hour']}\n";
            }
        } catch (\Throwable $e) {
            Log::warning('Cross-data analysis failed for AI context', ['error' => $e->getMessage()]);
        }

        // --- AI INSIGHTS SUMMARY ---
        $topConcerns = \App\Models\AiInsight::where('baby_id', $baby->id)
            ->where('concern_level', '>=', 3)
            ->where('created_at', '>=', now()->subDays(14))
            ->latest()
            ->limit(5)
            ->get();

        if ($topConcerns->isNotEmpty()) {
            $context .= "\n--- PARENT'S RECENT CONCERNS ---\n";
            foreach ($topConcerns as $concern) {
                $context .= "- [{$concern->getCategoryLabel()}] {$concern->question_summary} (Level: {$concern->concern_level}/5)\n";
            }
        }

        // Frequent question topics
        $frequentTopics = \App\Models\AiInsight::where('baby_id', $baby->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->get()
            ->groupBy('category')
            ->map->count()
            ->sortDesc()
            ->take(3);

        if ($frequentTopics->isNotEmpty()) {
            $categoryLabels = ['sleep' => 'Uyku', 'feeding' => 'Beslenme', 'health' => 'Saglik', 'development' => 'Gelisim', 'behavior' => 'Davranis', 'general' => 'Genel'];
            $topicsStr = $frequentTopics->map(fn($c, $k) => ($categoryLabels[$k] ?? $k) . " ({$c}x)")->implode(', ');
            $context .= "Parent frequently asks about: {$topicsStr}\n";
        }

        // --- ANOMALY ALERTS ---
        try {
            $anomalyService = app(\App\Services\AnomalyDetectionService::class);
            $alerts = $anomalyService->detectAnomalies($baby);
            $criticalAlerts = array_filter($alerts, fn($a) => $a['severity'] >= 2);
            if (!empty($criticalAlerts)) {
                $context .= "\n--- ACTIVE ALERTS ---\n";
                foreach (array_slice($criticalAlerts, 0, 5) as $alert) {
                    $sev = $alert['severity'] === 3 ? 'CRITICAL' : 'WARNING';
                    $context .= "- [{$sev}] {$alert['title']}: {$alert['message']}\n";
                }
            }
        } catch (\Throwable $e) {}

        return $context;
    }

    /**
     * Call Groq API (OpenAI-compatible, free tier with Llama 3).
     */
    protected function callGroq(array $messages): array
    {
        $apiKey = config('ai.groq.api_key');

        if (empty($apiKey)) {
            return [
                'content' => "AI koç kullanmak için Groq API key gerekli.\n\n**Ücretsiz key almak için:**\n1. https://console.groq.com adresine gidin\n2. Google/GitHub ile giriş yapın\n3. API Keys bölümünden yeni key oluşturun\n4. .env dosyasındaki GROQ_API_KEY= satırına yapıştırın\n\nGroq tamamen ücretsiz ve çok hızlıdır!",
                'tokens_used' => 0,
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => config('ai.groq.model', 'llama-3.3-70b-versatile'),
                'messages' => $messages,
                'max_tokens' => config('ai.groq.max_tokens', 1000),
                'temperature' => config('ai.groq.temperature', 0.7),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'content' => $data['choices'][0]['message']['content'] ?? 'No response received.',
                    'tokens_used' => $data['usage']['total_tokens'] ?? null,
                ];
            }

            $status = $response->status();
            $body = $response->body();

            Log::error('Groq API error', ['status' => $status, 'body' => $body]);

            if ($status === 429) {
                return [
                    'content' => "Groq API rate limit aşıldı. Lütfen birkaç saniye bekleyip tekrar deneyin.",
                    'tokens_used' => 0,
                ];
            }

            if ($status === 401) {
                return [
                    'content' => "Groq API key geçersiz. Lütfen .env dosyasındaki GROQ_API_KEY değerini kontrol edin.\n\nYeni key almak için: https://console.groq.com",
                    'tokens_used' => 0,
                ];
            }

            return [
                'content' => $this->getErrorResponse(),
                'tokens_used' => 0,
            ];
        } catch (\Exception $e) {
            Log::error('Groq API exception', ['message' => $e->getMessage()]);

            return [
                'content' => $this->getErrorResponse(),
                'tokens_used' => 0,
            ];
        }
    }

    /**
     * Call Google Gemini API.
     */
    protected function callGemini(array $messages): array
    {
        $apiKey = config('ai.gemini.api_key');

        if (empty($apiKey)) {
            return [
                'content' => $this->getFallbackResponse(),
                'tokens_used' => 0,
            ];
        }

        try {
            // Convert messages to Gemini format
            $systemInstruction = '';
            $contents = [];

            foreach ($messages as $msg) {
                if ($msg['role'] === 'system') {
                    $systemInstruction = $msg['content'];
                    continue;
                }

                $role = $msg['role'] === 'assistant' ? 'model' : 'user';
                $contents[] = [
                    'role' => $role,
                    'parts' => [['text' => $msg['content']]],
                ];
            }

            $model = config('ai.gemini.model', 'gemini-1.5-flash');

            // Try v1beta first, fallback to v1
            $url = "https://generativelanguage.googleapis.com/v1/models/{$model}:generateContent?key={$apiKey}";

            $body = [
                'contents' => $contents,
                'generationConfig' => [
                    'maxOutputTokens' => config('ai.gemini.max_tokens', 1000),
                    'temperature' => 0.7,
                ],
            ];

            // Add system instruction
            if ($systemInstruction) {
                $body['systemInstruction'] = [
                    'parts' => [['text' => $systemInstruction]],
                ];
            }

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($url, $body);

            if ($response->successful()) {
                $data = $response->json();

                $content = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'No response received.';
                $tokensUsed = ($data['usageMetadata']['totalTokenCount'] ?? null);

                return [
                    'content' => $content,
                    'tokens_used' => $tokensUsed,
                ];
            }

            $status = $response->status();
            $body = $response->body();

            Log::error('Gemini API error', [
                'status' => $status,
                'body' => $body,
            ]);

            // Provide specific error messages
            if ($status === 429 || str_contains($body, 'RESOURCE_EXHAUSTED')) {
                return [
                    'content' => "API kota limiti aşıldı. Lütfen birkaç dakika bekleyip tekrar deneyin.\n\nEğer sorun devam ederse, https://aistudio.google.com/apikey adresinden yeni bir API key oluşturmanız gerekebilir.",
                    'tokens_used' => 0,
                ];
            }

            if ($status === 400) {
                return [
                    'content' => "API isteği geçersiz. Lütfen API key'inizin doğru olduğundan emin olun.",
                    'tokens_used' => 0,
                ];
            }

            return [
                'content' => $this->getErrorResponse(),
                'tokens_used' => 0,
            ];
        } catch (\Exception $e) {
            Log::error('Gemini API exception', ['message' => $e->getMessage()]);

            return [
                'content' => $this->getErrorResponse(),
                'tokens_used' => 0,
            ];
        }
    }

    /**
     * Call OpenAI API.
     */
    protected function callOpenAI(array $messages): array
    {
        $apiKey = config('ai.openai.api_key');

        if (empty($apiKey)) {
            return [
                'content' => $this->getFallbackResponse(),
                'tokens_used' => 0,
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('ai.openai.model', 'gpt-4o-mini'),
                'messages' => $messages,
                'max_tokens' => config('ai.openai.max_tokens', 1000),
                'temperature' => config('ai.openai.temperature', 0.7),
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'content' => $data['choices'][0]['message']['content'] ?? 'No response received.',
                    'tokens_used' => $data['usage']['total_tokens'] ?? null,
                ];
            }

            Log::error('OpenAI API error', ['status' => $response->status(), 'body' => $response->body()]);

            return [
                'content' => $this->getErrorResponse(),
                'tokens_used' => 0,
            ];
        } catch (\Exception $e) {
            Log::error('OpenAI API exception', ['message' => $e->getMessage()]);

            return [
                'content' => $this->getErrorResponse(),
                'tokens_used' => 0,
            ];
        }
    }

    /**
     * Check if user has exceeded daily message limit.
     */
    public function hasExceededDailyLimit(User $user): bool
    {
        $limit = $user->isPremium()
            ? config('ai.limits.premium_messages_per_day', 100)
            : config('ai.limits.free_messages_per_day', 3);

        $todayCount = AiMessage::whereHas('conversation', fn($q) => $q->where('user_id', $user->id))
            ->where('role', 'user')
            ->whereDate('created_at', today())
            ->count();

        return $todayCount >= $limit;
    }

    /**
     * Get remaining messages for today.
     */
    public function getRemainingMessages(User $user): int
    {
        $limit = $user->isPremium()
            ? config('ai.limits.premium_messages_per_day', 100)
            : config('ai.limits.free_messages_per_day', 3);

        $todayCount = AiMessage::whereHas('conversation', fn($q) => $q->where('user_id', $user->id))
            ->where('role', 'user')
            ->whereDate('created_at', today())
            ->count();

        return max(0, $limit - $todayCount);
    }

    /**
     * Fallback response when API key is not configured.
     */
    protected function getFallbackResponse(): string
    {
        return "AI koç şu anda demo modunda. Lütfen .env dosyasına API anahtarınızı ekleyin.\n\nBu arada bazı genel öneriler:\n\n1. Yaşa uygun uyanıklık pencerelerini takip edin\n2. Tutarlı bir uyku rutini oluşturun\n3. Uyku ortamının karanlık ve serin olduğundan emin olun\n4. Gerekirse beyaz gürültü kullanın\n\n*Bu bilgi amaçlıdır, profesyonel tıbbi tavsiye yerine geçmez.*";
    }

    /**
     * Error response when API call fails.
     */
    protected function getErrorResponse(): string
    {
        return "Üzgünüm, şu anda bağlantı kuramıyorum. Lütfen bir dakika sonra tekrar deneyin.\n\nSorun devam ederse internet bağlantınızı kontrol edin.";
    }
}
