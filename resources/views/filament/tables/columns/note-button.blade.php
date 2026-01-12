@php
$record = $getRecord();
@endphp

@once
<!-- Modal rendered only once -->
<x-filament::modal id="notes-modal" max-width="md">
    <x-slot name="heading">
        Add Notes
    </x-slot>

  

    <x-slot name="footer">
        <x-filament::button wire:click="saveNotes" color="primary">Save</x-filament::button>
        <x-filament::button color="gray" x-on:click="$dispatch('close-notes-modal')">Cancel</x-filament::button>
    </x-slot>
</x-filament::modal>
@endonce

<x-filament::button
    size="sm"
    color="primary"
    wire:click="mountTableAction('short_description', {{ $record->getKey() }})">
    Notes
</x-filament::button>