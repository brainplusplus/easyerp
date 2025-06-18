<?php

namespace App\Models\Resources;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Observers\UserObserver;
use App\Traits\HasJsonColumns;
use App\Traits\OrderedUuid;
//use Filament\Models\Contracts\FilamentUser;
//use Filament\Models\Contracts\HasAvatar;
//use Filament\Panel;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Filament\Models\Contracts\HasAvatar;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Jeffgreco13\FilamentBreezy\Traits\TwoFactorAuthenticatable;

//use Jeffgreco13\FilamentBreezy\Traits\TwoFactorAuthenticatable;
//use Laravel\Sanctum\HasApiTokens;
//use Spatie\Permission\Traits\HasRoles;

#[ObservedBy(UserObserver::class)]
class ResUser extends Authenticatable implements HasAvatar //, FilamentUser
{
//    use HasApiTokens, HasFactory, Notifiable, TwoFactorAuthenticatable, HasRoles, OrderedUuid;
    use HasFactory, Notifiable,
        OrderedUuid, TwoFactorAuthenticatable,
        HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    protected $table = 'res_users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
//    protected $fillable = [
//        'name',
//        'email',
//        'password',
//        'avatar_url',
//        'lang',
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getFilamentAvatarUrl(): ?string
    {
        $has_avatar_url = Cache::remember('has_avatar_url:'.$this->avatar_url,   now()->addMinutes(30), function () {
            try{
                return Storage::disk(env('FILESYSTEM_DISK', 's3'))
                    ->exists($this->avatar_url);
            }catch (\Throwable $e) {
                return false;
            }
        });
        $avatar_url = $this->avatar_url && $has_avatar_url
            ? Storage::disk(env('FILESYSTEM_DISK', 's3'))
            ->url($this->avatar_url) : 'https://ui-avatars.com/api/?name='.urlencode($this->name);
//        dd($avatar_url);
        return $avatar_url;
    }
//    public function canAccessPanel(Panel $panel): bool
//    {
////        if ($panel->getId() === 'admin') {
////            return str_ends_with($this->email, '@yourdomain.com') && $this->hasVerifiedEmail();
////        }
//        return true;
//    }
}
