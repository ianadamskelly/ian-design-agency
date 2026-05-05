<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\Models\Lead;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Contact')
                    ->schema([
                        TextInput::make('name')->required()->maxLength(255),
                        TextInput::make('email')->email()->maxLength(255),
                        TextInput::make('phone')->maxLength(255),
                        TextInput::make('organization_name')->maxLength(255),
                        Select::make('organization_type')
                            ->options([
                                'school' => 'School',
                                'business' => 'Business',
                                'ngo' => 'NGO',
                                'individual' => 'Individual',
                            ]),
                    ])
                    ->columns(2),
                Section::make('Enquiry')
                    ->schema([
                        TextInput::make('service_interest')->maxLength(255),
                        Select::make('budget_range')
                            ->options([
                                'not_sure' => 'Not sure yet',
                                'under_500' => 'Under $500',
                                '500_1500' => '$500 - $1,500',
                                '1500_5000' => '$1,500 - $5,000',
                                '5000_plus' => '$5,000+',
                            ]),
                        Select::make('timeline')
                            ->options([
                                'urgent' => 'Urgent',
                                'this_month' => 'This month',
                                '1_3_months' => '1-3 months',
                                'later' => 'Later',
                            ]),
                        Textarea::make('message')->columnSpanFull(),
                        TextInput::make('source')->maxLength(255),
                        TextInput::make('source_url')->maxLength(255)->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('CRM')
                    ->schema([
                        Select::make('status')
                            ->required()
                            ->default('new')
                            ->options(Lead::STATUSES),
                        Select::make('assigned_to')->relationship('assignedUser', 'name')->preload(),
                        Select::make('priority')
                            ->required()
                            ->default('normal')
                            ->options(Lead::PRIORITIES),
                        DateTimePicker::make('follow_up_at'),
                        Select::make('follow_up_channel')
                            ->options(Lead::FOLLOW_UP_CHANNELS),
                        Textarea::make('follow_up_reason')->columnSpanFull(),
                        DateTimePicker::make('follow_up_completed_at'),
                        DateTimePicker::make('last_contacted_at'),
                        DateTimePicker::make('converted_at'),
                        Textarea::make('notes')->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
