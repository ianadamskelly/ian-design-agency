<?php

namespace App\Filament\Resources\AiTools;

use App\Filament\Resources\AiTools\Pages\CreateAiTool;
use App\Filament\Resources\AiTools\Pages\EditAiTool;
use App\Filament\Resources\AiTools\Pages\ListAiTools;
use App\Filament\Resources\AiTools\Schemas\AiToolForm;
use App\Filament\Resources\AiTools\Tables\AiToolsTable;
use App\Models\AiTool;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AiToolResource extends Resource
{
    protected static ?string $model = AiTool::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;
    protected static string|UnitEnum|null $navigationGroup = 'Platform';
    protected static ?int $navigationSort = 120;
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema { return AiToolForm::configure($schema); }
    public static function table(Table $table): Table { return AiToolsTable::configure($table); }

    public static function getPages(): array
    {
        return [
            'index' => ListAiTools::route('/'),
            'create' => CreateAiTool::route('/create'),
            'edit' => EditAiTool::route('/{record}/edit'),
        ];
    }
}
