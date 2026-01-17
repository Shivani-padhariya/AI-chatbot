<?php
header('Content-Type: application/json');

// Config and AI classes
require_once 'config.php';
require_once 'ChatbotAI.php';
require_once 'LLMClient.php';

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request method']);
    exit;
}

// Check if the message parameter exists
if (!isset($_POST['message'])) {
    echo json_encode(['error' => 'No message provided']);
    exit;
}

// Get the user message
$userMessage = trim($_POST['message']);

// Load config
$config = require __DIR__ . '/config.php';

// Initialize providers
$chatbot = new ChatbotAI();
$llm = new LLMClient($config);

// Add a small delay to simulate thinking (1 to 3 seconds)
sleep(rand(1, 3));

// Get intent via local analyzer (fast and reliable)
$intent = $chatbot->analyzeIntent($userMessage);

// Prefer external LLM if configured, fall back to local ChatbotAI
try {
    if ($llm->isEnabled()) {
        // Optionally pass minimal conversation history
        $history = $chatbot->getConversationHistory();
        $response = $llm->generate($userMessage, $history) ?? $chatbot->getResponse($userMessage);
        // Update local history for continuity
        $chatbot->updateConversationHistory('user', $userMessage);
        $chatbot->updateConversationHistory('assistant', $response);
    } else {
        $response = $chatbot->getResponse($userMessage);
    }
} catch (Exception $e) {
    // Fallback to local if external fails
    $response = $chatbot->getResponse($userMessage);
    $errorMessage = $e->getMessage();
}

// Return the response as JSON
echo json_encode([
    'response' => $response,
    'intent' => $intent,
    'provider' => $llm->isEnabled() ? 'openai' : 'local',
    'error' => isset($errorMessage) ? $errorMessage : null,
]);
