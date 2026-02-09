<?php

namespace App\Traits;

use App\Models\User;

trait HasPermission
{

    public function permissions($request)
    {
        $token                  =   $request->bearerToken();
        $decode_user            =   base64_decode($token);
        $parts                  =   explode('.', $decode_user, 2);
        $jsonString             =   $parts[0]; // Ambil bagian JSON
        $data_json              =   json_decode($jsonString, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            $userId             =   $data_json['userId'];
            $credential_user    =   $userId;
        } else {
            $credential_user    =   null;
        }

        // $user               =   User::where('api_token', $token[1])->where('status',1)->first();
        $user                   =   User::where('id', $credential_user)->where('status',1)->first();
        $permission             =   false;
        if($user){
            if(isSuperAdm()){
                $permission = TRUE;
            }else{
                foreach (explode(',', $user->group_role) as $item) {
                    if (in_array($item, explode(',', $request->role))) $permission = TRUE;
                }
            }
        }
        return $permission;
    }
}