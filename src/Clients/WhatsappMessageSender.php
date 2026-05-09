<?php

namespace AhmedTaha\WhatsAppBevatel;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class WhatsappMessageSender
{
    private string $accountId;
    private string $accessToken;
    private string $baseUrl;

    public function __construct()
    {
        $this->accountId        = config('whatsapp.account_id');
        $this->accessToken      = config('whatsapp.access_token');
        $this->baseUrl          = config('whatsapp.url');
    }

    public function send(array $message): Response
    {
        return Http::withHeaders([
            'api_account_id'    => $this->accountId,
            'api_access_token'  => $this->accessToken,
            'Accept'            => '*/*',
            'Content-Type'      => 'application/json',
        ])->post($this->baseUrl, $message);
    }

}
