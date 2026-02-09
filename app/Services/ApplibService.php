<?php

namespace App\Services;

use App\Repositories\{UserRepository};

class ApplibService
{
    protected $userRepo;

    public function __construct()
    {
        $this->userRepo         = new UserRepository();
    }

    public function getAlamatKirim($customer_id)
    {
        $query      =   $this->userRepo->findById($customer_id);
        if ($query) {
            $hasil  =   $query->id;
        } else {
            $hasil  =   '';
        }
        return $hasil;
    }
}
