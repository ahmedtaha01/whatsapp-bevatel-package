<?php

namespace AhmedTaha\WhatsAppBevatel\Facades;

use AhmedTaha\WhatsAppBevatel\WhatsappService;
use Illuminate\Support\Facades\Facade;

class WhatsApp extends Facade
{
    protected static function getFacadeAccessor()
    {
        return WhatsappService::class;
    }
}