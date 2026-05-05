<?php

namespace App\Filament\Resources\AiTools\Pages;

use App\Filament\Resources\AiTools\AiToolResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAiTool extends EditRecord
{
    protected static string $resource = AiToolResource::class;
    protected function getHeaderActions(): array { return [DeleteAction::make()]; }
}
