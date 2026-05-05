<?php

namespace App\Support;

use App\Models\Customer;
use App\Models\TemplateItem;
use App\Models\User;

class TemplateAccess
{
    public static function canDownload(?User $user, TemplateItem $template): bool
    {
        if (! $template->is_published) {
            return false;
        }

        if ($template->access_type === 'public') {
            return true;
        }

        if (! $user) {
            return false;
        }

        $customer = $user->portalCustomer();

        return match ($template->access_type) {
            'member' => $customer->hasActiveMembership(),
            'purchased' => $template->related_product_id
                ? $customer->hasPurchasedProduct($template->related_product_id)
                : false,
            default => false,
        };
    }

    public static function labelFor(?User $user, TemplateItem $template): string
    {
        if (self::canDownload($user, $template)) {
            return 'Download';
        }

        return match ($template->access_type) {
            'member' => 'Member only',
            'purchased' => 'Purchase required',
            default => 'Unavailable',
        };
    }
}
