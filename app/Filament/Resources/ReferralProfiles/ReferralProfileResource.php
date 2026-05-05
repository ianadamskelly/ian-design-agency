<?php

namespace App\Filament\Resources\ReferralProfiles;

use App\Filament\Resources\ReferralProfiles\Pages\CreateReferralProfile;
use App\Filament\Resources\ReferralProfiles\Pages\EditReferralProfile;
use App\Filament\Resources\ReferralProfiles\Pages\ListReferralProfiles;
use App\Filament\Resources\ReferralProfiles\Schemas\ReferralProfileForm;
use App\Filament\Resources\ReferralProfiles\Tables\ReferralProfilesTable;
use App\Models\ReferralProfile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ReferralProfileResource extends Resource
{
    protected static ?string $model = ReferralProfile::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;
    protected static string|UnitEnum|null $navigationGroup = 'Platform';
    protected static ?int $navigationSort = 90;
    protected static ?string $recordTitleAttribute = 'code';

    public static function form(Schema $schema): Schema { return ReferralProfileForm::configure($schema); }
    public static function table(Table $table): Table { return ReferralProfilesTable::configure($table); }

    public static function getPages(): array
    {
        return [
            'index' => ListReferralProfiles::route('/'),
            'create' => CreateReferralProfile::route('/create'),
            'edit' => EditReferralProfile::route('/{record}/edit'),
        ];
    }
}
