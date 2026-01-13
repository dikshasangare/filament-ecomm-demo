<?php

namespace App\Filament\Resources\Faqs;

use App\Filament\Exports\FaqExporter;
use App\Filament\Imports\FaqImporter;
use App\Filament\Resources\Faqs\Pages\ManageFaqs;
use App\Models\Faq;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Actions\Exports\Models\Export;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\ImportAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Size;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = "Master";

    protected static ?int $navigationSort = 4;

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('faq_type')
                    ->default(null),
                Textarea::make('faq_question')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('faq_answer')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('is_active')
                    ->default('active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)     // disables navigation
            ->recordAction(null)
            ->columns([
                TextInputColumn::make('faq_type')
                    ->searchable(),
                TextColumn::make('faq_question')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('faq_answer')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('short_description')
                    ->label('Short Description')
                    ->limit(40)
                    ->placeholder('—')
                    ->wrap()
                    ->toggleable(),
                TextColumn::make('is_active')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                ViewColumn::make('notes_action')
                    ->label('Note')
                    ->view('filament.tables.columns.note-button'),
            ])
            ->headerActions([
                ExportAction::make('export_excel')
                    ->label('Excel')
                    ->icon('heroicon-o-table-cells')
                    ->exporter(FaqExporter::class)
                    ->formats([ExportFormat::Xlsx])
                    ->fileName(fn(Export $export): string => "faq-excel-{$export->getKey()}"),
                ExportAction::make('export_csv')
                    ->label('CSV')
                    ->icon('heroicon-o-document-text')
                    ->exporter(FaqExporter::class)
                    ->formats([ExportFormat::Csv])
                    ->fileName(fn(Export $export): string => "faq-csv-{$export->getKey()}"),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([

                Action::make('short_description')
                    ->hidden()
                    ->modalHeading('Add Short Description')
                    ->modalSubmitActionLabel('Save')
                    ->form([
                        Textarea::make('short_description')
                            ->label('Short Description')
                            ->rows(4)
                            ->required(),
                    ])
                    ->fillForm(fn(Faq $record) => [
                        'short_description' => $record->short_description,
                    ])
                    ->action(function (Faq $record, array $data) {
                        $record->update([
                            'short_description' => $data['short_description'],
                        ]);
                    }),

                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                    ForceDeleteAction::make(),
                    RestoreAction::make(),
                ])
                    ->label('Action')
                    ->icon(Heroicon::ChevronDown)
                    ->size(Size::Small)
                    ->color('primary')
                    ->button()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageFaqs::route('/'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
