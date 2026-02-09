<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Carbon\Carbon;

class DateService
{
    protected $optionRepo;

    public function __construct()
    {
        $this->optionRepo = new UserRepository();
    }

    public function defaultTanggalAudit(): string
    {
        return '2024-12-30';
    }

    public function batasMinimalSatuBulan(): string
    {
        return Carbon::now()->subDays(30)->format('Y-m-d');
    }
}
