<?php

namespace App\Filament\Resources\NewsletterCampaigns\Tables;

use App\Actions\SendNewsletterCampaignAction;
use App\Models\NewsletterCampaign;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NewsletterCampaignsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('subject')->searchable(),
                TextColumn::make('segment_source')->label('Segment')->badge()->placeholder('All subscribers')->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('recipient_count')->numeric()->sortable(),
                TextColumn::make('sent_count')->numeric()->sortable(),
                TextColumn::make('scheduled_at')->dateTime()->sortable(),
                TextColumn::make('sent_at')->dateTime()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(NewsletterCampaign::STATUSES),
                SelectFilter::make('segment_source')->label('Segment'),
            ])
            ->recordActions([
                Action::make('send_now')
                    ->label('Send now')
                    ->visible(fn (NewsletterCampaign $record): bool => in_array($record->status, ['draft', 'scheduled'], true))
                    ->requiresConfirmation()
                    ->action(fn (NewsletterCampaign $record) => app(SendNewsletterCampaignAction::class)->execute($record)),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
