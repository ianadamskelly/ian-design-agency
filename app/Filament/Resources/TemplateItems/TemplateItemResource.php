<?php

namespace App\Filament\Resources\TemplateItems;

use App\Filament\Resources\TemplateItems\Pages\CreateTemplateItem;
use App\Filament\Resources\TemplateItems\Pages\EditTemplateItem;
use App\Filament\Resources\TemplateItems\Pages\ListTemplateItems;
use App\Filament\Resources\TemplateItems\Schemas\TemplateItemForm;
use App\Filament\Resources\TemplateItems\Tables\TemplateItemsTable;
use App\Models\TemplateItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TemplateItemResource extends Resource
{
    protected static ?string $model = TemplateItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    protected static string|UnitEnum|null $navigationGroup = 'Platform';

    protected static ?int $navigationSort = 40;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return TemplateItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TemplateItemsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTemplateItems::route('/'),
            'create' => CreateTemplateItem::route('/create'),
            'edit' => EditTemplateItem::route('/{record}/edit'),
        ];
    }
}
