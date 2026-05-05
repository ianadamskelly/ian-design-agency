<?php

namespace App\Filament\Resources\CourseLessons\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CourseLessonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('module.course.title')->label('Course')->searchable(),
                TextColumn::make('module.title')->label('Module')->searchable(),
                TextColumn::make('sort_order')->sortable(),
                IconColumn::make('is_preview')->boolean()->sortable(),
                IconColumn::make('is_published')->boolean()->sortable(),
            ])
            ->filters([
                SelectFilter::make('course_module_id')->relationship('module', 'title')->label('Module'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
