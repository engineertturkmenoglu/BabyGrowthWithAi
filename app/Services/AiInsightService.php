<?php

namespace App\Services;

use App\Models\AiConversation;
use App\Models\AiInsight;
use App\Models\Baby;
use Illuminate\Support\Str;

class AiInsightService
{
    /**
     * Category keywords map for auto-detection (Turkish)
     */
    protected array $categoryKeywords = [
        'sleep' => [
            'keywords' => ['uyku', 'uyut', 'uyuma', 'uyan', 'gece', 'sabah', 'şekerleme', 'sekerleme', 'nap',
                          'yat', 'yatır', 'uyandı', 'uyumuyor', 'uyanıyor', 'uyusun', 'uykusu', 'uyumak',
                          'sleep', 'sweet spot', 'wake window', 'uyaniklık', 'uyanıklık', 'regresyon',
                          'gece uyan', 'sabah erken', 'uyku eğitimi', 'uyku egitimi', 'ferber', 'cry it out'],
            'subcategories' => [
                'night_waking' => ['gece uyan', 'gece ağla', 'gece agla', 'gece besleme'],
                'nap_refusal' => ['şekerleme yapmıyor', 'gündüz uyumuyor', 'nap almıyor', 'gunduz'],
                'sleep_regression' => ['regresyon', 'regression', 'bozuldu', 'gerile'],
                'bedtime_struggle' => ['yatmak istemiyor', 'uyutamıyorum', 'uyumak istemiyor'],
                'early_waking' => ['erken uyanıyor', 'sabah erken', '5 de uyanıyor', 'erken kalk'],
                'sleep_training' => ['uyku eğitimi', 'ferber', 'cry it out', 'uyku egitimi'],
            ],
        ],
        'feeding' => [
            'keywords' => ['emzir', 'mama', 'süt', 'besle', 'beslen', 'yemek', 'ek gıda', 'ek gida',
                          'biberon', 'anne sütü', 'anne sutu', 'formül', 'formula', 'yeme', 'yemiyor',
                          'aç', 'tok', 'meme', 'göğüs', 'gogus', 'katı gıda', 'kati gida', 'puresi',
                          'kaşık', 'kasik', 'parmak gıda', 'parmak gida', 'alerji', 'intolerans'],
            'subcategories' => [
                'breastfeeding' => ['emzir', 'meme', 'anne sütü', 'gogus', 'süt geliyor'],
                'formula' => ['mama', 'formül', 'biberon'],
                'solid_food' => ['ek gıda', 'ek gida', 'katı gıda', 'kaşık', 'puresi', 'parmak'],
                'food_allergy' => ['alerji', 'intolerans', 'döküntü', 'ishal', 'kusma'],
                'appetite' => ['yemiyor', 'iştahsız', 'istahsiz', 'aç kalıyor', 'yeterli mi'],
            ],
        ],
        'health' => [
            'keywords' => ['ateş', 'ates', 'hasta', 'grip', 'soğuk algınlığı', 'ilaç', 'ilac', 'doktor',
                          'acil', 'hastane', 'enfeksiyon', 'antibiyotik', 'öksür', 'oksur', 'burun',
                          'kulak', 'ishal', 'kusma', 'pişik', 'pisik', 'aşı', 'asi', 'vitamin',
                          'D vitamini', 'demir', 'tehlike', 'acil durum', 'zehir', 'düşme', 'dusme'],
            'subcategories' => [
                'fever' => ['ateş', 'ates', 'sıcaklık'],
                'cold_flu' => ['grip', 'soğuk algınlığı', 'burun', 'öksür', 'balgam'],
                'vaccination' => ['aşı', 'asi', 'aşı sonrası', 'aşı takvimi'],
                'medication' => ['ilaç', 'antibiyotik', 'vitamin', 'D vitamini', 'demir'],
                'diaper_rash' => ['pişik', 'pisik', 'kızarıklık', 'beze bağlı'],
                'vomiting' => ['kusma', 'kusuyor', 'ishal', 'bulantı'],
                'ear_infection' => ['kulak', 'kulak ağrısı', 'kulak iltihabı'],
            ],
        ],
        'development' => [
            'keywords' => ['gelişim', 'gelisim', 'emekleme', 'yürüme', 'yurume', 'konuşma', 'konusma',
                          'dönme', 'donme', 'oturma', 'tutma', 'kavrama', 'bilişsel', 'bilissel',
                          'motor', 'dil', 'sosyal', 'gülümseme', 'gulumseme', 'başını tutma',
                          'milestone', 'hedef', 'aktivite', 'oyun', 'oyuncak'],
            'subcategories' => [
                'motor' => ['emekleme', 'yürüme', 'dönme', 'oturma', 'tutma', 'kavrama', 'motor'],
                'cognitive' => ['bilişsel', 'öğrenme', 'zeka', 'anlama', 'takip'],
                'language' => ['konuşma', 'kelime', 'dil', 'ses', 'babıldama', 'baba', 'mama deme'],
                'social' => ['sosyal', 'gülümseme', 'göz teması', 'yabancı korkusu'],
                'concern' => ['geride', 'geri kalıyor', 'yapamıyor', 'yapmıyor', 'endişe', 'normal mi'],
            ],
        ],
        'behavior' => [
            'keywords' => ['ağla', 'agla', 'huzursuz', 'sinir', 'huysuz', 'kapris', 'bağır', 'bagir',
                          'öfke', 'nöbet', 'istemezlik', 'inatçı', 'inatci', 'ayrılık', 'ayrilik',
                          'bağlanma', 'baglanma', 'alışkanlık', 'aliskanlik', 'parmak emme',
                          'emzik', 'sakinleş', 'sakinles'],
            'subcategories' => [
                'crying' => ['ağla', 'ağlıyor', 'sürekli ağlıyor'],
                'colic' => ['kolik', 'gaz', 'karın ağrısı'],
                'separation_anxiety' => ['ayrılık', 'annesiz', 'bırakınca ağlıyor'],
                'tantrums' => ['öfke', 'nöbet', 'bağırıyor', 'sinir'],
                'habits' => ['parmak emme', 'emzik', 'alışkanlık'],
            ],
        ],
        'crying' => [
            'keywords' => ['kolik', 'gaz', 'karın', 'karin', 'sancı', 'sanci', 'şişkinlik', 'siskinlik',
                          'gazı var', 'gazi var', 'karın ağrısı', 'sakinleşmiyor', 'sakinlesmiyor',
                          'avutamıyorum', 'durmuyor'],
            'subcategories' => [
                'colic' => ['kolik', 'saatlerce ağlıyor', 'akşamları ağlıyor'],
                'gas' => ['gaz', 'şişkinlik', 'gaz çıkaramıyor'],
                'teething' => ['diş', 'dis', 'diş çıkarıyor', 'kaşıntı'],
            ],
        ],
        'growth' => [
            'keywords' => ['kilo', 'boy', 'tartı', 'büyüme', 'buyume', 'persentil', 'ağırlık',
                          'agirlik', 'baş çevresi', 'bas cevresi', 'zayıf', 'kilolu', 'şişman',
                          'kilo almıyor', 'az tartıyor', 'normal mi boyu'],
            'subcategories' => [
                'weight_concern' => ['kilo almıyor', 'zayıf', 'az tartıyor'],
                'height_concern' => ['kısa', 'boyu', 'uzamıyor'],
                'overweight' => ['kilolu', 'şişman', 'fazla kilo'],
            ],
        ],
    ];

    /**
     * Concern level keywords
     */
    protected array $concernKeywords = [
        5 => ['acil', 'tehlike', 'zehir', 'nefes alamıyor', 'morarma', 'bilinç kaybı', 'bayıl', 'kasılma'],
        4 => ['yüksek ateş', 'yuksek ates', '39', '40', 'kusma devam', 'ishal devam', 'doktora gitmeli',
              'hastane', 'düşme', 'dusme', 'yaralandı'],
        3 => ['endişe', 'endise', 'normal mi', 'sorun mu', 'korkuyorum', 'geride', 'yapamıyor',
              'ateşi var', 'kilo almıyor', 'yemiyor hiç'],
        2 => ['biraz endişe', 'acaba', 'merak ediyorum', 'sormak istiyorum', 'emin değilim'],
    ];

    /**
     * Extract insight from a user question and AI response
     */
    public function extractInsight(
        string $userQuestion,
        string $aiResponse,
        ?Baby $baby,
        int $userId,
        ?int $conversationId = null,
    ): ?AiInsight {
        if (!$baby) return null;

        // Detect category
        $category = $this->detectCategory($userQuestion);
        $subcategory = $this->detectSubcategory($userQuestion, $category);
        $concernLevel = $this->detectConcernLevel($userQuestion);
        $tags = $this->extractTags($userQuestion, $category);

        // Create a concise summary of the question
        $questionSummary = $this->summarizeQuestion($userQuestion);

        // Extract key recommendation from AI response
        $recommendation = $this->extractRecommendation($aiResponse);

        return AiInsight::create([
            'baby_id' => $baby->id,
            'user_id' => $userId,
            'conversation_id' => $conversationId,
            'category' => $category,
            'subcategory' => $subcategory,
            'question_summary' => $questionSummary,
            'ai_recommendation' => $recommendation,
            'tags' => $tags,
            'concern_level' => $concernLevel,
        ]);
    }

    /**
     * Detect the primary category of a question
     */
    protected function detectCategory(string $question): string
    {
        $question = mb_strtolower($question);
        $scores = [];

        foreach ($this->categoryKeywords as $category => $data) {
            $score = 0;
            foreach ($data['keywords'] as $keyword) {
                if (str_contains($question, mb_strtolower($keyword))) {
                    $score++;
                }
            }
            $scores[$category] = $score;
        }

        arsort($scores);
        $topCategory = array_key_first($scores);

        return ($scores[$topCategory] ?? 0) > 0 ? $topCategory : 'general';
    }

    /**
     * Detect subcategory within a category
     */
    protected function detectSubcategory(string $question, string $category): ?string
    {
        if (!isset($this->categoryKeywords[$category]['subcategories'])) {
            return null;
        }

        $question = mb_strtolower($question);
        $best = null;
        $bestScore = 0;

        foreach ($this->categoryKeywords[$category]['subcategories'] as $subcat => $keywords) {
            $score = 0;
            foreach ($keywords as $keyword) {
                if (str_contains($question, mb_strtolower($keyword))) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $subcat;
            }
        }

        return $best;
    }

    /**
     * Detect concern level from the question
     */
    protected function detectConcernLevel(string $question): int
    {
        $question = mb_strtolower($question);

        foreach ($this->concernKeywords as $level => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($question, mb_strtolower($keyword))) {
                    return $level;
                }
            }
        }

        return 1; // Default: informational
    }

    /**
     * Extract tags from the question
     */
    protected function extractTags(string $question, string $category): array
    {
        $question = mb_strtolower($question);
        $tags = [$category]; // Category is always a tag

        // Add matched keywords as tags
        if (isset($this->categoryKeywords[$category]['keywords'])) {
            foreach ($this->categoryKeywords[$category]['keywords'] as $keyword) {
                if (str_contains($question, mb_strtolower($keyword))) {
                    $tags[] = str_replace(' ', '_', $keyword);
                }
            }
        }

        // Check for age-related keywords
        if (preg_match('/(\d+)\s*(ay|hafta|gun|gün|aylık|aylik)/u', $question, $matches)) {
            $tags[] = $matches[1] . '_' . $matches[2];
        }

        return array_unique(array_slice($tags, 0, 10)); // Max 10 tags
    }

    /**
     * Create a concise summary of the question
     */
    protected function summarizeQuestion(string $question): string
    {
        // Remove greetings and filler words
        $cleaned = preg_replace('/^(merhaba|selam|iyi gunler|iyi günler|hocam|koçum|kocum)\s*/iu', '', $question);
        $cleaned = trim($cleaned);

        // Truncate if too long
        return Str::limit($cleaned, 200);
    }

    /**
     * Extract key recommendation from AI response (first actionable sentence)
     */
    protected function extractRecommendation(string $response): ?string
    {
        // Get first meaningful paragraph (skip greetings)
        $paragraphs = preg_split('/\n\n+/', $response);

        foreach ($paragraphs as $paragraph) {
            $paragraph = trim($paragraph);
            // Skip very short or greeting paragraphs
            if (mb_strlen($paragraph) < 30) continue;
            if (preg_match('/^(merhaba|selam|anlıyorum|tabii)/iu', $paragraph)) continue;

            return Str::limit($paragraph, 300);
        }

        return Str::limit($response, 300);
    }

    /**
     * Get insight analytics for a baby
     */
    public function getBabyAnalytics(Baby $baby, int $days = 30): array
    {
        $insights = AiInsight::where('baby_id', $baby->id)
            ->where('created_at', '>=', now()->subDays($days))
            ->get();

        // Category distribution
        $categoryDistribution = $insights->groupBy('category')->map->count()->sortDesc()->toArray();

        // Subcategory distribution
        $subcategoryDistribution = $insights->whereNotNull('subcategory')
            ->groupBy('subcategory')->map->count()->sortDesc()->toArray();

        // Concern level distribution
        $concernDistribution = $insights->groupBy('concern_level')->map->count()->toArray();

        // Most common tags
        $allTags = $insights->pluck('tags')->flatten()->filter()->countBy()->sortDesc()->take(15)->toArray();

        // Recent high concern items
        $highConcern = AiInsight::where('baby_id', $baby->id)
            ->where('concern_level', '>=', 3)
            ->latest()
            ->limit(5)
            ->get();

        // Timeline - questions per day
        $timeline = $insights->groupBy(fn($i) => $i->created_at->format('d.m'))
            ->map->count()
            ->toArray();

        // Total questions
        $totalQuestions = $insights->count();

        return [
            'total_questions' => $totalQuestions,
            'category_distribution' => $categoryDistribution,
            'subcategory_distribution' => $subcategoryDistribution,
            'concern_distribution' => $concernDistribution,
            'top_tags' => $allTags,
            'high_concern' => $highConcern,
            'timeline' => $timeline,
        ];
    }
}
