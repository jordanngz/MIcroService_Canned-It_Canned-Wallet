<?php

namespace App\Services;

use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Support\Str;

class XenditService
{
    protected $client;
    protected $secretKey;
    protected $publicKey;
    protected $callbackToken;
    protected $baseUrl = 'https://api.xendit.co';

    public function __construct()
    {
        $this->secretKey = config('services.xendit.secret_key');
        $this->publicKey = config('services.xendit.public_key');
        $this->callbackToken = config('services.xendit.callback_token');
        
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'auth' => [$this->secretKey, ''],
        ]);
    }

    /**
     * Create a topup invoice
     */
    public function createTopupInvoice(User $user, float $amount)
    {
        try {
            $externalId = 'topup-' . $user->id . '-' . time() . '-' . Str::random(8);
            
            $response = $this->client->post('/v2/invoices', [
                'json' => [
                    'external_id' => $externalId,
                    'amount' => (int) $amount,
                    'payer_email' => $user->email,
                    'description' => 'Topup Wallet - ' . $user->name,
                    'invoice_duration' => 3600, // 1 hour
                    'success_redirect_url' => route('wallet.success'),
                    'failure_redirect_url' => route('wallet.failed'),
                    'currency' => 'IDR',
                ],
            ]);

            $data = json_decode($response->getBody(), true);

            return [
                'success' => true,
                'invoice_id' => $data['id'],
                'external_id' => $externalId,
                'invoice_url' => $data['invoice_url'],
            ];
        } catch (\Exception $e) {
            \Log::error('Xendit Invoice Creation Error', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'amount' => $amount,
            ]);

            return [
                'success' => false,
                'message' => 'Gagal membuat invoice pembayaran. Silakan coba lagi.',
            ];
        }
    }

    /**
     * Verify callback token
     */
    public function verifyCallback($token)
    {
        return $token === $this->callbackToken;
    }

    /**
     * Get invoice details
     */
    public function getInvoice($invoiceId)
    {
        try {
            $response = $this->client->get('/v2/invoices/' . $invoiceId);
            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            \Log::error('Xendit Get Invoice Error', ['error' => $e->getMessage()]);
            return null;
        }
    }
}
