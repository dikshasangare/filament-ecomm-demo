<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use NumberFormatter;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Group::make()
                            ->schema([
                                TextInput::make('name')
                                    ->required(),
                                TextInput::make('email')
                                    ->label('Email address')
                                    ->email()
                                    ->required(),
                            ])->columns(2),
                        Group::make()
                            ->schema([
                                TextInput::make('contact_no')
                                    ->nullable()
                                    ->label("Contact Number")
                                    ->numeric(),
                                TextInput::make('password')
                                    ->password()
                                    ->required(),
                            ])->columns(2),

                        Select::make('roles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable(),

                        CheckboxList::make('roles')
                            ->relationship('roles', 'name')
                            ->searchable(),
                    ])->columnSpanFull()
            ]);
    }
}
