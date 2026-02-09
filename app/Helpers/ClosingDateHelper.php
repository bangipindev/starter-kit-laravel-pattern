<?php

use Carbon\Carbon;

if (!function_exists('isAfterClosingDate')) {
    
    function isAfterClosingDate($transDate, $closingDate): bool
    {
        if (empty($closingDate) || empty($transDate)) {
            return false;
        }

        return Carbon::parse($transDate)
            ->gt(Carbon::parse($closingDate));
    }
}
