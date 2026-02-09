<?php

namespace Database\Seeders\Masterdata;

use App\Jobs\ProccessDataUserJob;
use App\Jobs\ProcessUserJob;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use SplFileObject;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sql = isAppsName() ? new SplFileObject(database_path('sql/db/users.sql')) : new SplFileObject(database_path('sql/db/users.sql'));

        $chunkSize = 1000;
        $queries   = [];

        // Pecah per 1000 record
        foreach ($sql as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $queries[] = $line;

            if (count($queries) >= $chunkSize) {
                // Seeder HARUS sync
                dispatch_sync(new ProccessDataUserJob($queries));
                $queries = []; // reset memory
            }
        }

        // sisa data
        if (!empty($queries)) {
            dispatch_sync(new ProccessDataUserJob($queries));
        }
    }
}
