<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Fields')
                    ->description("Fill all the fields")
                    ->icon(Heroicon::RocketLaunch)
                    ->schema([
                        Group::make()
                            ->schema([
                                Select::make('user_id')
                                    ->relationship('user', 'name')
                                    ->required(),
                                Select::make('product_id')
                                    ->relationship('product', 'name')
                                    ->required(),
                            ])->columns(2),

                        Group::make()
                            ->schema([
                                TextInput::make('quantity')
                                    ->required()
                                    ->numeric(),
                                TextInput::make('price')
                                    ->required()
                                    ->numeric()
                                    ->prefix('$'),
                            ])->columns(2),

                    ])->columnSpanFull(),
            ]);
    }
}
