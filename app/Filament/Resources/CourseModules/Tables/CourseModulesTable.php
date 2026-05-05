<?php

namespace App\Filament\Resources\CourseModules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CourseModulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('course.title')->searchable()->sortable(),
                TextColumn::make('sort_order')->sortable(),
                TextColumn::make('lessons_count')->counts('lessons')->label('Lessons')->sortable(),
                IconColumn::make('is_published')->boolean()->sortable(),
            ])
            ->filters([
                SelectFilter::make('course_id')->relationship('course', 'title')->label('Course'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
