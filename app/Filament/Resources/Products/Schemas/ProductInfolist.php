<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make("Tabs")
                    ->tabs([
                        Tab::make("Product Info")
                            ->icon(Heroicon::AcademicCap)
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
                                        TextEntry::make('category.name')
                                            ->label("Category Name")
                                            ->weight("bold")
                                            ->color("primary"),
                                        TextEntry::make('created_at')
                                            ->date(),
                                    ]),
                                TextEntry::make('description')
                                    ->label("Product Description")
                                    ->columnSpanFull()
                                    ->alignBetween()
                            ])->columns(2),

                        Tab::make("Media & Status")
                            ->icon(Heroicon::Photo)
                            ->schema([
                                
                                TextEntry::make('status')
                                    ->label("Product Status")
                                    ->badge()
                                    ->alignBetween(),
                                    ImageEntry::make('image')->disk("public")
                                    ->visibility('public')
                                    ->square(),
                            ])->columns(1),
                    ])->vertical(),
            ])->columns(1);
    }
}
