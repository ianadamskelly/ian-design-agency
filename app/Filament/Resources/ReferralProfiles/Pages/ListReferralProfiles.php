<?php

namespace App\Filament\Resources\ReferralProfiles\Pages;

use App\Filament\Resources\ReferralProfiles\ReferralProfileResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListReferralProfiles extends ListRecords
{
    protected static string $resource = ReferralProfileResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
