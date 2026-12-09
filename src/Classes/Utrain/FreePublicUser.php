<?php

namespace App\Utrain;

class FreePublicUser extends PublicUser{
    protected $age;

    public function __construct($nom, $age, $statut = '')
    {
        parent::__construct($nom, $statut);
        $this->age = $age;
    }

    public function setPrixAbo()
    {
        $this->prixAbo = parent::setPrixAbo();
        if($this->age <= 18){
            return $this->prixAbo = 0;
        }
        return $this->prixAbo;
    }
}