<?php
class LLMClient
{
    private string $apiKey;
    private string $model;
    private string $systemPrompt;

    public function __construct(array $config)
    {
        $this->apiKey = $config['OPENAI_API_KEY'] ?? '';
        $this->model = $config['OPENAI_MODEL'] ?? 'gpt-3.5-turbo';
        $this->systemPrompt = $config['SYSTEM_PROMPT'] ?? '';
    }

    public function isEnabled(): bool
    {
        return !empty($this->apiKey);
    }

    public function generate(string $userMessage, array $history = []): ?string
    {
        if (!$this->isEnabled()) {
            return null;
        }

        $endpoint = 'https://api.openai.com/v1/chat/completions';

        $messages = [];
        if (!empty($this->systemPrompt)) {
            $messages[] = [ 'role' => 'system', 'content' => $this->systemPrompt ];
        }
        // Optionally include lightweight context
        foreach ($history as $h) {
            $messages[] = [ 'role' => $h['role'], 'content' => $h['content'] ];
        }
        $messages[] = [ 'role' => 'user', 'content' => $userMessage ];

        $payload = [
            'model' => $this->model,
            'messages' => $messages,
            'temperature' => 0.2,
        ];

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey,
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

        $response = curl_exec($ch);
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new Exception('LLM request failed: ' . $error);
        }
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        $data = json_decode($response, true);
        if ($status !== 200) {
            $msg = $data['error']['message'] ?? 'Unknown error';
            throw new Exception('LLM API error (' . $status . '): ' . $msg);
        }

        return $data['choices'][0]['message']['content'] ?? null;
    }
}

