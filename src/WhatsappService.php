<?php

namespace AhmedTaha\WhatsAppBevatel;

use AhmedTaha\WhatsAppBevatel\WhatsappMessageBuilder;

class WhatsappService
{
    private WhatsappMessageSender $sender;

    public function __construct(WhatsappMessageSender $sender)
    {
        $this->sender = $sender;
    }

    public function message()
    {
        return new WhatsappMessageBuilder($this->sender);
    }
}
