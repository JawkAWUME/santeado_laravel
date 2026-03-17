<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\RoleUser; // ← Add this
use App\Casts\CoordonneesCast; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
     protected $fillable = [
        'nom', 'prenom', 'sexe', 'mot_de_passe', 'adresse',
        'numero_telephone', 'email', 'role', 'enabled'
    ];

    protected $hidden = ['mot_de_passe'];
    protected $casts = ['role' => RoleUser::class, 'enabled' => 'boolean',
'coordonnees'  => CoordonneesCast::class];

    public function getCoordonneesAttribute()
    {
        return new Coordonnees(
            adresse: $this->attributes['adresse'] ?? null,
            numero_telephone: $this->attributes['numero_telephone'] ?? null,
            email: $this->attributes['email'] ?? null,
        );
    }

    public function setCoordonneesAttribute(Coordonnees $coordonnees)
    {
        $this->attributes['adresse'] = $coordonnees->adresse;
        $this->attributes['numero_telephone'] = $coordonnees->numero_telephone;
        $this->attributes['email'] = $coordonnees->email;
    }

    
    
    public function profil()
    {
        return match($this->role) {
            RoleUser::PATIENT => $this->hasOne(Patient::class),
            RoleUser::PRO_SANTE => $this->hasOne(ProSante::class),
            RoleUser::ADMIN => $this->hasOne(Admin::class),
            default => $this->hasOne(Admin::class)->whereRaw('1=0'), // relation vide, jamais null,
        };
    }

    public function getAuthPassword() { return $this->mot_de_passe; }

    // Dans App\Models\User
    public function proSante()
    {
        return $this->hasOne(ProSante::class);
    }

    public function patient()
    {
        return $this->hasOne(Patient::class);
    }

    public function admin()
    {
        return $this->hasOne(Admin::class);
    }
}
