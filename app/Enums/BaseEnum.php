<?php

namespace App\Enums;
use MyCLabs\Enum\Enum;
class BaseEnum extends Enum
{
    public static function all($placeholder = null)
    {
        $list = [];

        if ($placeholder) {
            $list[] = $placeholder;
        }

        foreach (static::toArray() as $key) {
            $list[$key] = __($key);
        }

        return $list;
    }

    public static function valName($val, $default = null)
    {
        $list = [];
        // $class = static::class;

        foreach (static::toArray() as $key) {
            // $list[$key] = __("enum.$class.$key"); jika menggunakan lang
            $list[$key] = __($key);
        }

        return isset($list[$val]) ? $list[$val] : $default;
    }
}
