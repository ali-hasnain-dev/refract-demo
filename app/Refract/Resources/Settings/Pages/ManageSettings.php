<?php

namespace App\Refract\Resources\Settings\Pages;

use Refract\Pages\ManageSingularRecord;
use App\Refract\Resources\Settings\SettingsResource;

class ManageSettings extends ManageSingularRecord
{
    protected static ?string $resource = SettingsResource::class;
}
