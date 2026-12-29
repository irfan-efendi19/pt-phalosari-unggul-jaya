<?php

namespace App\Filament\Resources\Categories\Pages;

use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Category;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditCategory extends EditRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->before(function (DeleteAction $action, Category $record): void {
                    if ($record->articles()->withTrashed()->exists()) {
                        Notification::make()
                            ->danger()
                            ->title('Kategori tidak dapat dihapus')
                            ->body("Kategori \"{$record->name}\" masih berisi artikel.")
                            ->send();

                        $action->halt();
                    }
                }),
        ];
    }
}
