<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("Product Info")
                    ->schema([
                        Group::make()
                            ->schema([
                                TextEntry::make('name')
                                    ->label("Product Name")
                                    ->weight("bold")
                                    ->color("primary"),
                                TextEntry::make('price')->money('INR', true)
                                    ->label("Product Amount")
                                    ->weight("bold")
                                    ->color("primary"),
                            ]),
                        Group::make()
                            ->schema([
                                TextEntry::make('created_at')
                                    ->date(),
                                TextEntry::make('updated_at')
                                    ->date(),
                            ]),
                        TextEntry::make('description')
                            ->label("Product Description")
                            ->columnSpanFull()
                            ->alignBetween()
                    ])->columns(2),
                Section::make("Product Info")
                    ->schema([
                        Group::make()
                            ->schema([
                                ImageEntry::make('image')->disk("public")
                                ->visibility('public'),
                            ]),
                    ])->columns(2),
            ])->columns(1);
    }
}
