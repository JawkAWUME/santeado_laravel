<?php

namespace App\Traits;

trait CustomUserDetails
{
    public function getAuthIdentifierName()
    {
        return 'id';
    }

    public function getAuthIdentifier()
    {
        return $this->id;
    }

    public function getAuthPasswordName()
    {
        return 'mot_de_passe';
    }

    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    public function getRememberToken()
    {
        return null;
    }

    public function setRememberToken($value) {}
    public function getRememberTokenName() { return null; }

    public function getRoleAttribute()
    {
        return $this->attributes['role'];
    }
}