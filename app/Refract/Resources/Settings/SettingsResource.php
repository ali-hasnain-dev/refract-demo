<?php

namespace App\Refract\Resources\Settings;

use App\Models\Setting;
use Refract\SingularResource;
use App\Refract\Resources\Settings\Schemas\SettingsForm;

class SettingsResource extends SingularResource
{
    protected static string  $model          = Setting::class;
    protected static ?string $navigationIcon = 'settings';
    protected static string  $recordLabel    = 'Settings';

    public static function form(): array
    {
        return SettingsForm::fields();
    }
}
