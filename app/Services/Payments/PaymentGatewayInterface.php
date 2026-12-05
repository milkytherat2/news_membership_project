<?php

namespace App\Services\Payments;

interface PaymentGatewayInterface
{
    public function createCheckout(array $paymentData): array;

    public function verifyWebhook(array $payload, string $signature): array;

    public function queryTransaction(string $providerReference): array;
}
