<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AffanPayService
{
    private string $baseUrl = 'https://app.affanpay.my/api';
    private ?string $token = null;

    public function getToken(): ?string
    {
        if ($this->token) {
            return $this->token;
        }

        $email = config('services.affanpay.email');
        $password = config('services.affanpay.password');

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
            ])->post("{$this->baseUrl}/token", [
                'email' => $email,
                'password' => $password,
            ]);

            if ($response->successful()) {
                $this->token = $response->json('token');
                return $this->token;
            }

            Log::error('AffanPay token error', $response->json());
            return null;
        } catch (\Exception $e) {
            Log::error('AffanPay token exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function createBill(array $data): ?array
    {
        $token = $this->getToken();
        if (!$token) {
            return null;
        }

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => "Bearer {$token}",
            ])->post("{$this->baseUrl}/v1/bill", $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('AffanPay create bill error', $response->json());
            return null;
        } catch (\Exception $e) {
            Log::error('AffanPay create bill exception', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function requery(string $billId): ?array
    {
        $token = $this->getToken();
        if (!$token) {
            return null;
        }

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Authorization' => "Bearer {$token}",
            ])->get("{$this->baseUrl}/v1/requery", [
                'bill_id' => $billId,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('AffanPay requery error', $response->json());
            return null;
        } catch (\Exception $e) {
            Log::error('AffanPay requery exception', ['error' => $e->getMessage()]);
            return null;
        }
    }
}
