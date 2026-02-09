<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\{InteractsWithQueue, SerializesModels};
use Illuminate\Support\Facades\DB;
use Throwable;

class ProccessDataUserJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $queries;

    public function __construct(array $queries)
    {
        $this->queries = $queries;
    }

    public function handle(): void
    {
        DB::beginTransaction();

        try {
            foreach ($this->queries as $sql) {

                // safety minimal (optional tapi recommended)
                if (!str_starts_with(strtolower(trim($sql)), 'insert into `users`')) {
                    continue;
                }

                DB::unprepared($sql);
            }

            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
