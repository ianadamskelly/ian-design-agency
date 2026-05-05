<?php

namespace App\Support;

use Illuminate\Support\Str;

class ContactLinks
{
    public static function emailHref(?string $email): ?string
    {
        if (blank($email)) {
            return null;
        }

        return 'mailto:'.trim($email);
    }

    public static function phoneHref(?string $phone): ?string
    {
        if (blank($phone)) {
            return null;
        }

        return 'tel:'.preg_replace('/[^\d+]/', '', $phone);
    }

    public static function whatsappHref(?string $whatsapp, ?string $message = null): ?string
    {
        if (blank($whatsapp)) {
            return null;
        }

        $value = trim($whatsapp);

        if (Str::startsWith($value, ['http://', 'https://'])) {
            return $value;
        }

        $number = preg_replace('/\D/', '', $value);

        if (blank($number)) {
            return null;
        }

        $url = "https://wa.me/{$number}";

        if (filled($message)) {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }
}
