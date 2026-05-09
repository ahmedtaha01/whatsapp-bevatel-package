<?php

namespace AhmedTaha\WhatsAppBevatel;

use AhmedTaha\WhatsAppBevatel\Enums\WhatsappButtonSubType;
use AhmedTaha\WhatsAppBevatel\Enums\WhatsappMediaType;
use AhmedTaha\WhatsAppBevatel\Enums\WhatsappTemplateLanguage;
use Illuminate\Http\Client\Response;

class WhatsappMessageBuilder
{
    private array $message = [];
    private int $buttonIndex = 0;
    private WhatsappMessageSender $sender;

    public function __construct(WhatsappMessageSender $sender)
    {
        $this->sender = $sender;
    }

    public function setInboxId(string $inboxId): self
    {
        $this->message['inbox_id'] = $inboxId;

        return $this;
    }

    public function setPhone(string $phone): self
    {
        $this->message['contact'] = [
            'phone_number' => $phone,
        ];

        return $this;
    }

    public function setTemplate(string $name, WhatsappTemplateLanguage $language): self
    {
        $this->message['message'] = [
            'template' => [
                'name' => $name,
                'language' => $language->value,
            ]
        ];

        return $this;
    }

    public function setBody(array $body): self
    {
        $this->message['message']['template']['parameters']['body'] = $body;

        return $this;
    }

    public function setMedia(string $link, WhatsappMediaType $type, string $filename): self
    {
        $this->message['message']['template']['parameters']['media'] = [
            'link' => $link,
            'type' => $type->value,
            'filename' => $filename,
        ];

        return $this;
    }

    public function setHeader(array $header): self
    {
        $this->message['message']['template']['parameters']['header'] = $header;

        return $this;
    }

    public function addButton(WhatsappButtonSubType $type, string $text): self
    {
        $this->message['message']['template']['parameters']['buttons_components'] = [
            'type' => 'button',
            'sub_type' => $type->value,
            'index' => $this->buttonIndex,
            'parameters' => [
                'type' => 'text',
                'text' => $text,
            ]
        ];

        $this->buttonIndex++;

        return $this;
    }


    public function send(): Response
    {
        return $this->sender->send($this->message);
    }
}
