<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Envia eventos de servidor para a API de Conversões (CAPI) da Meta.
 *
 * Cada unidade tem seu próprio Conjunto de dados (pixel) e token de
 * integração direta, configurados em config('services.meta_capi.<slug>').
 * O event_id enviado aqui deve ser o MESMO event_id usado no fbq() do
 * navegador na LP, para que a Meta deduplique os dois eventos.
 */
class MetaConversionsApiService
{
    private string $baseUrl = 'https://graph.facebook.com/v21.0';

    public function sendLeadEvent(
        string $pixelId,
        string $accessToken,
        string $eventId,
        string $eventSourceUrl,
        ?string $phone = null,
        ?string $name = null,
        ?string $testEventCode = null,
    ): void {
        $userData = [];

        if ($phone) {
            $userData['ph'] = [$this->hash($this->normalizePhone($phone))];
        }

        if ($name) {
            $userData['fn'] = [$this->hash($this->normalizeName($name))];
        }

        $body = [
            'access_token' => $accessToken,
            'data' => [[
                'event_name' => 'Lead',
                'event_time' => time(),
                'event_id' => $eventId,
                'action_source' => 'website',
                'event_source_url' => $eventSourceUrl,
                'user_data' => $userData,
            ]],
        ];

        if ($testEventCode) {
            $body['test_event_code'] = $testEventCode;
        }

        try {
            $response = Http::post("{$this->baseUrl}/{$pixelId}/events", $body);

            if ($response->failed()) {
                Log::warning('Falha ao enviar evento Lead para a Meta CAPI', [
                    'pixel_id' => $pixelId,
                    'event_id' => $eventId,
                    'status' => $response->status(),
                    'body' => $response->json(),
                ]);
            }
        } catch (\Throwable $e) {
            // Nunca deixar a falha de envio do CAPI quebrar o cadastro do lead.
            Log::error('Exceção ao enviar evento Lead para a Meta CAPI', [
                'pixel_id' => $pixelId,
                'event_id' => $eventId,
                'message' => $e->getMessage(),
            ]);
        }
    }

    private function hash(string $value): string
    {
        return hash('sha256', $value);
    }

    private function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D/', '', $phone);

        // Garante DDI 55 (Brasil) se vier só com DDD + número.
        if (strlen($digits) <= 11) {
            $digits = '55' . $digits;
        }

        return $digits;
    }

    private function normalizeName(string $name): string
    {
        return mb_strtolower(trim($name));
    }
}
