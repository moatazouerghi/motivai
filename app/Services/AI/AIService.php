<?php

namespace App\Services\AI;

use OpenAI;
use OpenAI\Exceptions\RateLimitException;
use Throwable;

class AIService
{
    protected $client;

    public function __construct()
    {
        $this->client = OpenAI::client(config('services.openai.key'));
    }

    public function testSimple(): string
    {
        try {
            $response = $this->client->chat()->create([
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'user', 'content' => 'Écris une phrase simple pour tester MotivAI.'],
                ],
            ]);

            return $response['choices'][0]['message']['content'];

        } catch (RateLimitException $e) {
            // Cas où le quota ou la limite est dépassée
            return "Erreur OpenAI : limite de requêtes atteinte (RateLimit). Vérifiez votre quota ou vos crédits API.";
        } catch (Throwable $e) {
            // Autres erreurs générales (réseau, config, etc.)
            return "Erreur OpenAI : " . $e->getMessage();
        }
    }
}
