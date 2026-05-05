<?php

namespace App\Filament\Resources\CallAvailabilities;

use App\Filament\Resources\CallAvailabilities\Pages\CreateCallAvailability;
use App\Filament\Resources\CallAvailabilities\Pages\EditCallAvailability;
use App\Filament\Resources\CallAvailabilities\Pages\ListCallAvailabilities;
use App\Filament\Resources\CallAvailabilities\Schemas\CallAvailabilityForm;
use App\Filament\Resources\CallAvailabilities\Tables\CallAvailabilitiesTable;
use App\Models\CallAvailability;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CallAvailabilityResource extends Resource
{
    protected static ?string $model = CallAvailability::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 35;

    protected static ?string $recordTitleAttribute = 'label';

    public static function form(Schema $schema): Schema
    {
        return CallAvailabilityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CallAvailabilitiesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCallAvailabilities::route('/'),
            'create' => CreateCallAvailability::route('/create'),
            'edit' => EditCallAvailability::route('/{record}/edit'),
        ];
    }
}
