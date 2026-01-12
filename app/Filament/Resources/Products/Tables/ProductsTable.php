<?php

namespace App\Filament\Resources\Products\Tables;

use App\Enums\ProductStatusEnum;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextInputColumn::make('name')
                    ->searchable()
                    ->rules(['required', 'string', 'max:255']),
                TextColumn::make('price')
                    ->money('INR', true)
                    ->sortable()
                    ->alignCenter(),
                SelectColumn::make('status')
                    ->options(ProductStatusEnum::class)
                    ->toggleable(),
                CheckboxColumn::make('is_active')
                    ->toggleable(),
                ImageColumn::make('image')
                    ->disk("public")
                    ->visibility('public')
                    ->circular()
                    ->toggleable(),
                TextColumn::make('category.name')
                    ->label('Category name'),
                TextColumn::make('tags.name')
                    ->badge()
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc')
            // ->defaultGroup('category.name')
            ->filters([
                SelectFilter::make('status')->options(ProductStatusEnum::class),
                SelectFilter::make('category_id')->relationship('category', 'name'),
                Filter::make('created_from')
                    ->schema([
                        DatePicker::make('created_from'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when($data['created_from'], function (Builder $query, $date) {
                            return  $query->where('created_at', '>=', $date);
                        });
                    }),
                Filter::make('created_until')
                    ->schema([
                        DatePicker::make('created_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return  $query->when(
                            $data['created_until'],
                            function (Builder $query, $date) {
                                return  $query->where('created_at', '<=', $date);
                            }
                        );
                    }),
            ], layout: FiltersLayout::AboveContent)
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make()
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
