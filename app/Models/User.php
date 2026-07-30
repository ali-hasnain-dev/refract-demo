<?php

namespace App\Models;

use Refract\Panel;
use Refract\Panels\Contracts\RefractUser;
use Refract\Panels\Contracts\HasRefractAvatar;
use Refract\Panels\Contracts\HasRefractName;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'two_factor_secret', 'two_factor_confirmed_at', 'two_factor_recovery_codes'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable implements RefractUser, HasRefractAvatar, HasRefractName
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at'       => 'datetime',
            'password'                => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    // ── RefractUser ──────────────────────────────────────────────────────────

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    // ── HasRefractName ───────────────────────────────────────────────────────

    public function getRefractName(): string
    {
        return $this->name;
    }

    // ── HasRefractAvatar ─────────────────────────────────────────────────────

    public function getRefractAvatarUrl(): ?string
    {
        return 'https://ui-avatars.com/api/?'
            . http_build_query([
                'name'       => $this->name,
                'background' => '7c3aed',
                'color'      => 'ffffff',
                'bold'       => 'true',
                'size'       => '128',
                'rounded'    => 'true',
                'format'     => 'svg',
            ]);
    }
}
