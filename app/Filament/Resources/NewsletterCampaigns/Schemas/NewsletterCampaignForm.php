<?php

namespace App\Filament\Resources\NewsletterCampaigns\Schemas;

use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscription;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NewsletterCampaignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Campaign')
                    ->schema([
                        TextInput::make('title')->required()->maxLength(255),
                        TextInput::make('subject')->required()->maxLength(255),
                        Textarea::make('preview_text')->maxLength(500)->columnSpanFull(),
                        RichEditor::make('body')->required()->columnSpanFull(),
                        TextInput::make('cta_label')->maxLength(255),
                        TextInput::make('cta_url')->url()->maxLength(255),
                    ])
                    ->columns(2),
                Section::make('Audience and sending')
                    ->schema([
                        Select::make('segment_source')
                            ->label('Segment')
                            ->helperText('Leave empty to send to all subscribed contacts.')
                            ->options(fn (): array => NewsletterSubscription::query()
                                ->whereNotNull('source')
                                ->distinct()
                                ->orderBy('source')
                                ->pluck('source', 'source')
                                ->all()),
                        Select::make('status')
                            ->required()
                            ->default('draft')
                            ->options(NewsletterCampaign::STATUSES),
                        DateTimePicker::make('scheduled_at'),
                    ])
                    ->columns(3),
            ]);
    }
}
