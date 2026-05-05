<?php

namespace App\Filament\Resources\ReferralProfiles\Pages;

use App\Filament\Resources\ReferralProfiles\ReferralProfileResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditReferralProfile extends EditRecord
{
    protected static string $resource = ReferralProfileResource::class;
    protected function getHeaderActions(): array { return [DeleteAction::make()]; }
}
