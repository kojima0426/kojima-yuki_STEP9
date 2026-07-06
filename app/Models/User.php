<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Like;
// SanctumのAPIトークン機能を使う
use Laravel\Sanctum\HasApiTokens;

    #[Fillable([
    'name',
    'name_kanji',
    'name_kana',
    'email',
    'password',
])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    // APIトークン機能をUserモデルで使用する
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function likes()
{
    return $this->hasMany(Like::class);
}
}
