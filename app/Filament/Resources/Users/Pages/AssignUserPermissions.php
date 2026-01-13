<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Spatie\Permission\Models\Permission;

class AssignUserPermissions extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = UserResource::class;


    public User $user;

    public array $permissions = [];

    public function mount(User $record): void
    {
        $this->user = $record;

        $this->form->fill([
            'permissions' => $this->user->permissions->pluck('name')->toArray(),
        ]);
    }

    protected function getFormSchema(): array
    {
        return [
            CheckboxList::make('permissions')
                ->label('Permissions')
                ->options(
                    Permission::pluck('name', 'name')->toArray()
                )
                ->columns(2)
                ->required(),
        ];
    }

    public function submit(): void
    {
        $this->user->syncPermissions($this->permissions);

        Notification::make()
            ->title('Permissions updated successfully')
            ->success()
            ->send();

        $this->redirect(
            route('filament.admin.resources.users.index')
        );
    }

    protected string $view = 'filament.resources.users.pages.assign-user-permissions';
}
