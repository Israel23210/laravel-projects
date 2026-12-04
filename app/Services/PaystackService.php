<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PaystackService
{
    private const API_URL = 'https://api.paystack.co';

    public function configured(): bool
    {
        return filled(config('services.paystack.secret_key'));
    }

    public function initialize(Order $order): array
    {
        $secretKey = config('services.paystack.secret_key');
        if (blank($secretKey)) {
            throw new RuntimeException('Paystack is not configured. Add PAYSTACK_SECRET_KEY to the application environment.');
        }

        try {
            $response = Http::withToken($secretKey)
                ->acceptJson()
                ->timeout(20)
                ->post(self::API_URL.'/transaction/initialize', [
                    'email' => $order->email,
                    'amount' => $order->subtotal * 100,
                    'currency' => $order->currency,
                    'reference' => $order->payment_reference,
                    'callback_url' => route('paystack.callback'),
                    'metadata' => [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                    ],
                ]);
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Could not connect to Paystack. Please try again.', previous: $exception);
        }

        $data = $response->json('data');
        $authorizationUrl = data_get($data, 'authorization_url');
        $validAuthorizationUrl = is_string($authorizationUrl)
            && parse_url($authorizationUrl, PHP_URL_SCHEME) === 'https'
            && parse_url($authorizationUrl, PHP_URL_HOST) === 'checkout.paystack.com';

        if (! $response->successful() || ! $response->json('status') || ! $validAuthorizationUrl) {
            throw new RuntimeException('Paystack could not initialize this payment. Please try again.');
        }

        return $data;
    }

    public function verifyTransaction(string $reference): array
    {
        $secretKey = config('services.paystack.secret_key');
        if (blank($secretKey)) {
            throw new RuntimeException('Paystack is not configured.');
        }

        try {
            $response = Http::withToken($secretKey)
                ->acceptJson()
                ->timeout(20)
                ->get(self::API_URL.'/transaction/verify/'.rawurlencode($reference));
        } catch (ConnectionException $exception) {
            throw new RuntimeException('Could not verify the Paystack payment. Please try again.', previous: $exception);
        }

        if (! $response->successful() || ! $response->json('status') || ! is_array($response->json('data'))) {
            throw new RuntimeException('Paystack could not verify this payment. Please try again.');
        }

        return $response->json('data');
    }

    public function verifyWebhook(Request $request): bool
    {
        $rawBody = $request->getContent();
        $paystackSignature = $request->header('Paystack-Signature');
        $webhookSecret = config('services.paystack.webhook_secret');

        if (filled($paystackSignature) && filled($webhookSecret)) {
            return $this->verifyTimestampedSignature($rawBody, $paystackSignature, $webhookSecret);
        }

        $legacySignature = $request->header('x-paystack-signature');
        $secretKey = config('services.paystack.secret_key');

        return filled($legacySignature)
            && filled($secretKey)
            && preg_match('/^[a-f0-9]{128}$/i', $legacySignature) === 1
            && hash_equals(hash_hmac('sha512', $rawBody, $secretKey), strtolower($legacySignature));
    }

    public function confirmPayment(Order $order, array $transaction): bool
    {
        if (
            ($transaction['status'] ?? null) !== 'success'
            || ! hash_equals((string) $order->payment_reference, (string) ($transaction['reference'] ?? ''))
            || (int) ($transaction['amount'] ?? 0) !== $order->subtotal * 100
            || strtoupper((string) ($transaction['currency'] ?? '')) !== strtoupper($order->currency)
        ) {
            return false;
        }

        return DB::transaction(function () use ($order, $transaction) {
            $lockedOrder = Order::query()->lockForUpdate()->find($order->id);
            if (! $lockedOrder) {
                return false;
            }

            if ($lockedOrder->payment_status === 'paid') {
                return true;
            }

            $lockedOrder->forceFill([
                'payment_status' => 'paid',
                'status' => 'paid',
                'paystack_transaction_id' => isset($transaction['id']) ? (string) $transaction['id'] : null,
                'paid_at' => now(),
            ])->save();

            return true;
        });
    }

    private function verifyTimestampedSignature(string $rawBody, string $header, string $secret): bool
    {
        $timestamp = null;
        $signatures = [];

        foreach (explode(',', $header) as $part) {
            [$key, $value] = array_pad(explode('=', trim($part), 2), 2, null);
            if ($key === 't' && ctype_digit((string) $value)) {
                $timestamp = (int) $value;
            } elseif ($key === 'v1' && is_string($value)) {
                $signatures[] = $value;
            }
        }

        if ($timestamp === null || abs(time() - $timestamp) > 300 || $signatures === []) {
            return false;
        }

        $expectedSignature = hash_hmac('sha512', $timestamp.'.'.$rawBody, $secret);

        foreach ($signatures as $signature) {
            $parts = explode(':', $signature, 2);
            $candidate = count($parts) === 2 ? $parts[1] : $parts[0];
            if (preg_match('/^[a-f0-9]{128}$/i', $candidate) === 1 && hash_equals($expectedSignature, strtolower($candidate))) {
                return true;
            }
        }

        return false;
    }
}
