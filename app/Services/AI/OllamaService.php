<?php
namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Generator;

class OllamaService
{
    protected string $baseUrl;
    protected string $model;

    public function __construct()
    {
        $this->baseUrl = config('services.ollama.url');
        $this->model = config('services.ollama.model');
    }

    // للمهمات السريعة (بدون ستريم)
    public function ask(string $prompt)
    {
        $response = Http::timeout(120)->post("{$this->baseUrl}/api/generate", [
            'model' => $this->model,
            'prompt' => $prompt,
            'stream' => false,
        ]);

        return $response->json('response');
    }

    // الميثود السحرية للـ Streaming (استخدم هذه مع Reverb)
    public function streamChat(string $prompt): Generator
    {
        $response = Http::withOptions([
            'stream' => true, 
        ])->timeout(120)->post("{$this->baseUrl}/api/generate", [
            'model' => $this->model,
            'prompt' => $prompt,
            'stream' => true,
        ]);

        $body = $response->toPsrResponse()->getBody();

        while (!$body->eof()) {
            $line = $this->readLine($body);
            if (empty($line)) continue;

            $data = json_decode($line, true);
            
            if (isset($data['response'])) {
                yield $data['response']; 
            }

            if ($data['done'] ?? false) break;
        }
    }

    // ميثود مساعدة للقراءة من الـ Buffer
    protected function readLine($body): string
    {
        $buffer = '';
        while (!$body->eof()) {
            $char = $body->read(1);
            if ($char === "\n") break;
            $buffer .= $char;
        }
        return $buffer;
    }
}