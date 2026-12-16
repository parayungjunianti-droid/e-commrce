<?php

namespace App\Services;

use App\Enums\ShipmentStatus;
use App\Exceptions\ApiException;
use App\Http\Resources\ShipmentResource;
use App\Models\Shipment;
use App\Models\WebhookEvent;

class WebhookService
{
    public function __construct(private readonly ShipmentService $shipments) {}

    /**
     * @return array{status: int, body: array<string, mixed>}
     */
    public function handle(string $rawPayload, ?string $signature, ?string $ip = null): array
    {
        $payload = json_decode($rawPayload, true);
        $payload = is_array($payload) ? $payload : [];

        $trackingNumber = is_string($payload['tracking_number'] ?? null) ? $payload['tracking_number'] : null;
        $statusValue = is_string($payload['status'] ?? null) ? $payload['status'] : null;
        $valid = $this->verifySignature($rawPayload, $signature);

        $event = WebhookEvent::create([
            'tracking_number' => $trackingNumber,
            'status' => $statusValue,
            'payload' => $payload,
            'signature_valid' => $valid,
            'source_ip' => $ip,
            'received_at' => now(),
        ]);

        $reject = function (int $status, string $message, string $code, array $extra = []) use ($event): array {
            $event->update(['error_message' => $message]);

            return ['status' => $status, 'body' => ['message' => $message, 'code' => $code] + $extra];
        };

        if (! $valid) {
            return $reject(401, 'Tanda tangan webhook tidak valid.', 'INVALID_SIGNATURE');
        }

        if ($trackingNumber === null || $statusValue === null) {
            return $reject(422, 'Payload webhook tidak lengkap.', 'INVALID_PAYLOAD', [
                'errors' => [
                    'tracking_number' => $trackingNumber === null ? ['Wajib diisi.'] : [],
                    'status' => $statusValue === null ? ['Wajib diisi.'] : [],
                ],
            ]);
        }

        $status = ShipmentStatus::tryFrom($statusValue);

        if ($status === null) {
            return $reject(422, 'Kode status pengiriman tidak dikenal.', 'INVALID_STATUS');
        }

        $shipment = Shipment::where('tracking_number', $trackingNumber)->first();

        if (! $shipment instanceof Shipment) {
            return $reject(404, 'Nomor resi tidak ditemukan.', 'SHIPMENT_NOT_FOUND');
        }

        try {
            $result = $this->shipments->applyStatus($shipment, $status, $payload);
        } catch (ApiException $exception) {
            $event->update(['error_message' => $exception->getMessage()]);

            return [
                'status' => $exception->status,
                'body' => [
                    'message' => $exception->getMessage(),
                    'code' => $exception->errorCode,
                ],
            ];
        }

        $event->update(['processed_at' => now()]);

        return [
            'status' => 200,
            'body' => [
                'message' => $result['duplicate']
                    ? 'Status sudah tercatat sebelumnya.'
                    : 'Status pengiriman diperbarui.',
                'duplicate' => $result['duplicate'],
                'data' => new ShipmentResource(
                    $result['shipment']->load(['order', 'tracks'])
                ),
            ],
        ];
    }

    public function verifySignature(string $rawPayload, ?string $signature): bool
    {
        if ($signature === null || $signature === '') {
            return false;
        }

        $signature = str_starts_with($signature, 'sha256=')
            ? substr($signature, 7)
            : $signature;

        $expected = hash_hmac('sha256', $rawPayload, (string) config('shipping.webhook_secret'));

        return hash_equals($expected, $signature);
    }

    public function signatureFor(string $rawPayload): string
    {
        return 'sha256='.hash_hmac('sha256', $rawPayload, (string) config('shipping.webhook_secret'));
    }
}
