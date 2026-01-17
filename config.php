<?php
// Configuration for AI provider integration
// Set OPENAI_API_KEY to enable external AI responses. Leave empty to use local ChatbotAI.

return [
    'AI_PROVIDER' => getenv('AI_PROVIDER') ?: 'openai',
    'OPENAI_API_KEY' => getenv('OPENAI_API_KEY') ?: '',
    // Model can be customized; defaults to a capable, cost‑effective option
    'OPENAI_MODEL' => getenv('OPENAI_MODEL') ?: 'gpt-3.5-turbo',
    // Optional: system prompt to keep tone professional and helpful
    'SYSTEM_PROMPT' => 'You are a helpful, concise assistant. Provide professional, structured answers with clear steps when useful. Keep responses accurate and avoid fabrication.',
];

