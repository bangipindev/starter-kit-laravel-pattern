<?php

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

if (!function_exists('formatComparisonSymbol')) {
    function formatComparisonSymbol($string)
    {
        // Langkah 1: Escape HTML agar < dan > jadi < dan >
        $escaped = htmlspecialchars($string, ENT_QUOTES, 'UTF-8');

        // Langkah 2: Tambahkan spasi setelah < atau >
        $formatted = preg_replace('/(&(lt|gt);)(\d)/', '$1 $3', $escaped);

        return $formatted;
    }
}

if (!function_exists('findDataByName')) {
    function findDataByName($data, $name)
    {
        foreach ($data as $item) {
            if ($item->name === $name) {
                return $item;
            }
        }
        return null;
    }
}


if (!function_exists('findDataByNameAssociative')) {
    function findDataByNameAssociative($data, $name)
    {
        foreach ($data as $item) {
            if ($item['name'] === $name) {
                return $item;
            }
        }
        return null;
    }
}

if (!function_exists('customPaginate')) {
    function customPaginate($items, $perPage = 10, $page = null, $options = [])
    {
        $options = [
            'path'      => LengthAwarePaginator::resolveCurrentPath(),
            'pageName'  => 'page'
        ];
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}
