<?php

namespace App\Filament\Resources\AiToolRuns;

use App\Filament\Resources\AiToolRuns\Pages\ListAiToolRuns;
use App\Filament\Resources\AiToolRuns\Tables\AiToolRunsTable;
use App\Models\AiToolRun;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AiToolRunResource extends Resource
{
    protected static ?string $model = AiToolRun::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCpuChip;
    protected static string|UnitEnum|null $navigationGroup = 'Platform';
    protected static ?int $navigationSort = 130;

    public static function form(Schema $schema): Schema { return $schema; }
    public static function table(Table $table): Table { return AiToolRunsTable::configure($table); }

    public static function getPages(): array
    {
        return [
            'index' => ListAiToolRuns::route('/'),
        ];
    }
}
