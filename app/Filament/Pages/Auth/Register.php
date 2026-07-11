<?php

namespace App\Filament\Pages\Auth;

use App\Models\Department;
use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class Register extends BaseRegister
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getDepartmentFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
            ]);
    }

    protected function getDepartmentFormComponent(): Component
    {
        return Select::make('department_id')
            ->label('Department')
            ->options(fn () => Department::query()->orderBy('name')->pluck('name', 'id'))
            ->searchable()
            ->required();
    }

    protected function handleRegistration(array $data): Model
    {
        $user = parent::handleRegistration($data);

        $user->assignRole('employee');

        return $user;
    }
}
