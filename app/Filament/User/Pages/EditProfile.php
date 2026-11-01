<?php

declare(strict_types=1);

namespace App\Filament\User\Pages;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use LaraZeus\Tabler\Tabler;

final class EditProfile extends \Filament\Auth\Pages\EditProfile
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('id')
                    ->label('User ID')
                    ->prefix('#')
                    ->disabled()
                    ->dehydrated(false),
                $this->getUsernameFormComponent(),
                $this->getNameFormComponent(),
                TextInput::make('company_name')
                    ->label('Company / Business Name')
                    ->placeholder('e.g. White Info Ltd.')
                    ->maxLength(255),
                \Filament\Forms\Components\FileUpload::make('user_photo')
                    ->label('Profile / Portrait Photo')
                    ->image()
                    ->disk('public')
                    ->directory('ids')
                    ->visibility('public')
                    ->openable()
                    ->downloadable()
                    ->maxSize(4096),
                \Filament\Forms\Components\FileUpload::make('front_nid')
                    ->label('Front Side of National ID (NID)')
                    ->image()
                    ->disk('public')
                    ->directory('ids')
                    ->visibility('public')
                    ->openable()
                    ->downloadable()
                    ->maxSize(4096),
                \Filament\Forms\Components\FileUpload::make('back_nid')
                    ->label('Back Side of National ID (NID)')
                    ->image()
                    ->disk('public')
                    ->directory('ids')
                    ->visibility('public')
                    ->openable()
                    ->downloadable()
                    ->maxSize(4096),
                \Filament\Forms\Components\FileUpload::make('trade_license')
                    ->label('Trade License Document (Optional / If Business)')
                    ->acceptedFileTypes(['image/*', 'application/pdf'])
                    ->disk('public')
                    ->directory('ids')
                    ->visibility('public')
                    ->openable()
                    ->downloadable()
                    ->maxSize(10240),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),
                $this->getCurrentPasswordFormComponent(),
            ]);
    }

    protected function getUsernameFormComponent(): Component
    {
        return TextInput::make('username')
            ->label('Username')
            ->prefix('@')
            ->disabled()
            ->dehydrated(false)
            ->helperText('🔒 Unique username. This identifier cannot be changed.');
    }

    protected function getNameFormComponent(): Component
    {
        $isCustomer = $this->getUser()->isUser();

        return TextInput::make('name')
            ->label(__('filament-panels::auth/pages/edit-profile.form.name.label'))
            ->prefixIcon(Tabler::User)
            ->required()
            ->maxLength(255)
            ->disabled($isCustomer)
            ->dehydrated(! $isCustomer);
    }

    protected function getEmailFormComponent(): Component
    {
        $isCustomer = $this->getUser()->isUser();

        return TextInput::make('email')
            ->label(__('filament-panels::auth/pages/edit-profile.form.email.label'))
            ->prefixIcon(Tabler::Mail)
            ->email()
            ->required()
            ->maxLength(255)
            ->unique(table: 'users', column: 'email', ignoreRecord: true)
            ->disabled($isCustomer)
            ->dehydrated(! $isCustomer);
    }
}
