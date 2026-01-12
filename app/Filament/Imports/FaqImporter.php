<?php

namespace App\Filament\Imports;

use App\Models\Faq;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class FaqImporter extends Importer
{
    protected static ?string $model = Faq::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('faq_type')
                ->requiredMapping()
                ->rules(['required']),
            ImportColumn::make('faq_question')
                ->requiredMapping()
                ->rules(['required']),
            ImportColumn::make('faq_answer')
                ->requiredMapping()
                ->rules(['required'])
        ];
    }

    public function resolveRecord(): Faq
    {
        return new Faq();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your faq import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
