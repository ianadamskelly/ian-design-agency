<?php

namespace App\Filament\Resources\Testimonials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TestimonialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('organization')->searchable()->sortable(),
                TextColumn::make('service.title')->label('Service')->searchable(),
                TextColumn::make('product.title')->label('Product')->searchable(),
                TextColumn::make('project.title')->label('Project')->searchable(),
                TextColumn::make('rating')->sortable(),
                TextColumn::make('source_type')->badge()->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                IconColumn::make('is_featured')->boolean()->sortable(),
                IconColumn::make('is_published')->boolean()->sortable(),
                TextColumn::make('updated_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'visible' => 'Visible in context',
                    'hidden' => 'Hidden',
                    'needs_review' => 'Needs review',
                ]),
                SelectFilter::make('source_type')->options([
                    'admin' => 'Admin entered',
                    'portal' => 'Client portal',
                    'product' => 'Product review',
                ]),
                TernaryFilter::make('is_published'),
                TernaryFilter::make('is_featured'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
