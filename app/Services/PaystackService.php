<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PaystackService
{
    protected string $secretKey;
    protected string $publicKey;

    public function __construct()
    {
        $this->secretKey = (string) env('PAYSTACK_SECRET_KEY');
        $this->publicKey = (string) env('PAYSTACK_PUBLIC_KEY');
    }

    public function publicKey(): string
    {
        return $this->publicKey;
    }

    public function isConfigured(): bool
    {
        return $this->secretKey !== '' && $this->publicKey !== '';
    }

    public function initializeTransaction(array $data): array
    {
        $response = Http::withToken($this->secretKey)
            ->acceptJson()
            ->timeout(30)
            ->post('https://api.paystack.co/transaction/initialize', $data);

        return $response->json() ?? [];
    }

    public function verifyTransaction(string $reference): array
    {
        $response = Http::withToken($this->secretKey)
            ->acceptJson()
            ->timeout(30)
            ->get('https://api.paystack.co/transaction/verify/' . $reference);

        return $response->json() ?? [];
    }
}
