<?php

namespace App\Filament\Resources\Faqs\Pages;

use App\Filament\Resources\Faqs\FaqResource;
use App\Models\Faq;
use Closure;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageFaqs extends ManageRecords
{
    protected static string $resource = FaqResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getTableRecordUrlUsing(): ?Closure
    {
        return null;
    }


    protected function getListeners(): array
    {
        return array_merge(parent::getListeners(), [
            'openNotesModal',
        ]);
    }

    // public string $notes = '';
    // public int $noteRecordId;

    // public function openNotesModal($recordId)
    // {
    //     $record = Faq::find($recordId);
    //     if (!$record) return;

    //     $this->noteRecordId = $recordId;
    //     $this->notes = $record->short_description;

    //     $this->dispatchBrowserEvent('open-notes-modal');
    // }

    // public function saveNotes()
    // {
    //     $record = Faq::find($this->noteRecordId);
    //     if ($record) {
    //         $record->update(['short_description' => $this->notes]);
    //     }

    //     $this->dispatchBrowserEvent('close-notes-modal');
    // }


    protected $listeners = ['openNotesModal'];

    public string $notes = '';
    public int $noteRecordId;

    public function openNotesModal($recordId)
    {
        $record = Faq::find($recordId);
        if (!$record) return;

        $this->noteRecordId = $recordId;
        $this->notes = $record->short_description;

        $this->dispatchBrowserEvent('open-notes-modal');
    }

    public function saveNotes()
    {
        $record = Faq::find($this->noteRecordId);
        if ($record) {
            $record->update(['short_description' => $this->notes]);
        }

        $this->dispatchBrowserEvent('close-notes-modal');
    }
}
