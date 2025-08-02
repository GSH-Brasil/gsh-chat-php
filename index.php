<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    $prompt = $input['prompt'] ?? '';
    $secret_key = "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";

    $response = file_get_contents("https://api.openai.com/v1/chat/completions", false, stream_context_create([
        "http" => [
            "method" => "POST",
            "header" => "Content-Type: application/json\r\nAuthorization: Bearer $secret_key",
            "content" => json_encode([
                "model" => "gpt-4o",
                "messages" => [
                    ["role" => "system", "content" => "You are a friendly Portuguese teacher for Spanish-speaking students at A1 to B2 level."],
                    ["role" => "user", "content" => $prompt]
                ]
            ])
        ]
    ]));

    header('Content-Type: application/json');
    echo $response;
    exit;
}
?>
