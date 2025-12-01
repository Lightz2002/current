<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function getFormActions(): array
    {
        $actions = parent::getFormActions();

        return array_merge($actions, [\Filament\Actions\Action::make('preview')
            ->label(__('Preview'))
            ->color('gray')
            ->modalContent(fn ($record): View => view(
                'iframe-preview-html',
                ['record' => $record, 'base64' => base64_encode(Str::markdown($this->data['content']))],
            ))
            ->modalFooterActions([])
            ->keyBindings(['mod+e'])]
        );
    }
}
