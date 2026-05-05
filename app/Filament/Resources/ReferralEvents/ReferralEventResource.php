<?php

namespace App\Filament\Resources\ReferralEvents;

use App\Filament\Resources\ReferralEvents\Pages\ListReferralEvents;
use App\Filament\Resources\ReferralEvents\Tables\ReferralEventsTable;
use App\Models\ReferralEvent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ReferralEventResource extends Resource
{
    protected static ?string $model = ReferralEvent::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;
    protected static string|UnitEnum|null $navigationGroup = 'Platform';
    protected static ?int $navigationSort = 110;

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return ReferralEventsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReferralEvents::route('/'),
        ];
    }
}
