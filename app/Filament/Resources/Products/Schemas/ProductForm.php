<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Enums\ProductStatusEnum;
use App\Filament\Tables\CategoriesTable;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\ModalTableSelect;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Tiptap\Editor;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make("Product Info")
                        ->description("Fill all the fields")
                        ->icon(Heroicon::RocketLaunch)
                        ->schema([
                            Group::make()
                                ->schema([
                                    TextInput::make('name')
                                        ->unique()
                                        ->required(),
                                    TextInput::make('price')
                                        ->required()
                                        ->numeric()
                                        ->default(0.0)
                                        ->prefix('INR'),
                                ])->columns(2),
                            MarkdownEditor::make('description')
                                ->default(null)
                                ->columnSpanFull(),

                        ]),
                    Step::make("Meta Details")
                        ->description("Fill meta details")
                        ->icon(Heroicon::AdjustmentsHorizontal)
                        ->schema([
                            ModalTableSelect::make('category_id')
                                ->relationship('category', 'name')
                                ->tableConfiguration(CategoriesTable::class),
                            Select::make('tags')
                                ->relationship('tags', 'name')
                                ->multiple(),
                        ]),
                    Step::make("Media & Status")
                        ->description("Fill media and status")
                        ->icon(Heroicon::ArrowUpTray)
                        ->schema([
                            FileUpload::make('image')
                                ->disk('public')
                                ->directory('product-images')
                                ->visibility('public')
                                ->image(),
                            Select::make('status')
                                ->options(ProductStatusEnum::class)->required(),
                        ])
                ])->skippable()
                    ->submitAction(
                        Action::make("save")
                            ->label("Save Product")
                            ->button()
                            ->color("primary")
                            ->submit("save")
                    ),

            ])->columns(1);
    }
}
