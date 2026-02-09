<?php

namespace App\Traits;
use Illuminate\Support\Facades\DB;

trait CheckVersionMysql
{

    public function checkversion()
    {
        $databasess         =   DB::select( DB::raw('SHOW VARIABLES LIKE "version"') );
            
        $mysql_version      =   $databasess[0]->Value;
        $mariadb_version    =   '';

        if (strpos($mysql_version, 'Maria') !== false) {
            $mariadb_version = $mysql_version;
            $mysql_version = '';
        }
        return $mysql_version;
    }
}