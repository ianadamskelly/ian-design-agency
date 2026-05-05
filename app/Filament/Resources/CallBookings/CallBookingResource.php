<?php

namespace App\Filament\Resources\CallBookings;

use App\Filament\Resources\CallBookings\Pages\CreateCallBooking;
use App\Filament\Resources\CallBookings\Pages\EditCallBooking;
use App\Filament\Resources\CallBookings\Pages\ListCallBookings;
use App\Filament\Resources\CallBookings\Schemas\CallBookingForm;
use App\Filament\Resources\CallBookings\Tables\CallBookingsTable;
use App\Models\CallBooking;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CallBookingResource extends Resource
{
    protected static ?string $model = CallBooking::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhone;

    protected static string|UnitEnum|null $navigationGroup = 'CRM';

    protected static ?int $navigationSort = 36;

    public static function getNavigationBadge(): ?string
    {
        $count = CallBooking::query()
            ->where('status', 'scheduled')
            ->whereDate('scheduled_at', now()->toDateString())
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function form(Schema $schema): Schema
    {
        return CallBookingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CallBookingsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCallBookings::route('/'),
            'create' => CreateCallBooking::route('/create'),
            'edit' => EditCallBooking::route('/{record}/edit'),
        ];
    }
}
