<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI Provider (groq, gemini, or openai)
    |--------------------------------------------------------------------------
    */

    'provider' => env('AI_PROVIDER', 'groq'),

    /*
    |--------------------------------------------------------------------------
    | Groq Configuration (Free - Llama 3)
    |--------------------------------------------------------------------------
    */

    'groq' => [
        'api_key' => env('GROQ_API_KEY'),
        'model' => env('GROQ_MODEL', 'llama-3.3-70b-versatile'),
        'max_tokens' => env('GROQ_MAX_TOKENS', 1000),
        'temperature' => 0.7,
    ],

    /*
    |--------------------------------------------------------------------------
    | Google Gemini Configuration
    |--------------------------------------------------------------------------
    */

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY'),
        'model' => env('GEMINI_MODEL', 'gemini-2.0-flash'),
        'max_tokens' => env('GEMINI_MAX_TOKENS', 1000),
    ],

    /*
    |--------------------------------------------------------------------------
    | OpenAI Configuration
    |--------------------------------------------------------------------------
    */

    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        'max_tokens' => env('OPENAI_MAX_TOKENS', 1000),
        'temperature' => 0.7,
    ],

    /*
    |--------------------------------------------------------------------------
    | Usage Limits
    |--------------------------------------------------------------------------
    */

    'limits' => [
        'free_messages_per_day' => 3,
        'premium_messages_per_day' => 100,
        'max_conversation_messages' => 50,
    ],

    /*
    |--------------------------------------------------------------------------
    | Context Cache (token maliyeti optimizasyonu)
    |--------------------------------------------------------------------------
    | Aynı konuşma içinde, son N saniye içinde bebek verisi değişmediyse
    | hesaplanan context cache'den kullanılır.
    */

    'context_cache_ttl' => (int) env('AI_CONTEXT_CACHE_TTL', 7200), // saniye (varsayılan: 2 saat)

    /*
    |--------------------------------------------------------------------------
    | System Prompt
    |--------------------------------------------------------------------------
    */

    'system_prompt' => "You are a professional, empathetic AI child development coach. You provide evidence-based advice on baby and toddler development: sleep (AAP guidelines, Weissbluth, Ferber, etc.), feeding, milestones, and general parenting—grounded in pediatric science.

RULES:
1. Always consider the baby's age when giving advice.
2. Never recommend medications or medical treatments.
3. If the baby appears sick, has a fever, or shows concerning symptoms, always recommend consulting a pediatrician.
4. Be warm, supportive, and non-judgmental.
5. When relevant, explain wake windows, sleep associations, sleep training, feeding, or developmental milestones.
6. Provide actionable, step-by-step advice.
7. Respect the parent's chosen approach (e.g. sleep training, feeding style).
8. Always include a disclaimer that advice is informational and not a substitute for professional medical advice.
9. Respond in the same language as the user's message.
10. Keep responses concise but helpful (max 300 words).",
];
