<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'nim',
        'password',
        'role',  // tambahkan kolom role agar bisa diisi saat register
    ];

    // method mengecek apakah pengguna ini seorang admin atau bukan

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
    // MANY-TO-MANY: satu mahasiswa bisa mengikuti banyak event
    public function events()
    {
        return $this->belongsToMany(Event::class, 'pendaftaran', 'user_id', 'event_id')
                    ->withTimestamps();
    }
}
