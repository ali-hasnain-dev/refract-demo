<?php

namespace App\Refract\Resources\Products\Pages;

use Refract\Pages\EditPage;
use App\Refract\Resources\Products\ProductResource;

class EditProduct extends EditPage
{
    protected static ?string $resource = ProductResource::class;

    // Default inherited from EditPage: shows a "Delete" danger button.
    // Override to customise — e.g. add ForceDelete/Restore for soft-delete resources:
    //
    // use Refract\Pages\Actions\DeleteAction;
    // use Refract\Pages\Actions\ForceDeleteAction;
    // use Refract\Pages\Actions\RestoreAction;
    //
    // public static function getHeaderActions(): array
    // {
    //     return [
    //         DeleteAction::make(),
    //         ForceDeleteAction::make(),
    //         RestoreAction::make(),
    //     ];
    // }
}
