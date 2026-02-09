<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\UserRole;

class UserRepository
{
    public function objectUser()
    {
        return new User();
    }

    public function findById($id)
    {
        return User::find($id);
    }

    public function getById($id)
    {
        return User::where('id', $id)->get();
    }

    public function getAllUser()
    {
        return User::all();
    }
}
