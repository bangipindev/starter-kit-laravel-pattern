<?php

namespace App\Services;

use App\Enums\HaversineEnum;

class HaversineService
{

    public function haversineDistance($lat1, $lon1)
    {
        $depotLatitude      =   isAppsName() ? "-6.2148896" : "-7.4168661";
        $depotLongitude     =   isAppsName() ? "106.5015673" : "112.3980334";
        $earthRadius        =   6371; // Radius bumi dalam kilometer

        $dLat               =   deg2rad((float)$depotLatitude - $lat1);
        $dLon               =   deg2rad((float)$depotLongitude - $lon1);

        $a                  =   sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($depotLatitude)) * sin($dLon / 2) * sin($dLon / 2);

        $c                  =   2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance           =   $earthRadius * $c; // Jarak lurus dalam km

        // Faktor jalan: 1.5x karena jalan tidak lurus
        $distanceWithFactor =   $distance * HaversineEnum::ROAD_FACTOR;

        return round($distanceWithFactor, 2); // Bulatkan ke 2 angka di belakang koma
    }

    public function determineGeographicZone($customerLat, $customerLng)
    {
        $depotLatitude      =   isAppsName() ? "-6.2148896" : "-7.4168661";
        $depotLongitude     =   isAppsName() ? "106.5015673" : "112.3980334";

        // Konversi derajat ke radian
        $lat1               =   deg2rad($depotLatitude);
        $lat2               =   deg2rad($customerLat);
        $dLng               =   deg2rad($customerLng - $depotLongitude);

        // Hitung komponen y dan x untuk bearing
        $y                  =   sin($dLng) * cos($lat2);
        $x                  =   cos($lat1) * sin($lat2) - sin($lat1) * cos($lat2) * cos($dLng);

        // Hitung bearing dalam derajat
        $bearing            =   rad2deg(atan2($y, $x));

        // Normalisasi bearing ke rentang 0–360
        $normalizedBearing  =   fmod(($bearing + 360), 360);

        // Inisialisasi variabel zona
        $zone               =   "";
        $direction          =   "";

        // Tentukan zona utama berdasarkan bearing
        if (($normalizedBearing >= 315 && $normalizedBearing < 360) || ($normalizedBearing >= 0 && $normalizedBearing < 45)) {
            $zone       = "Zona Utara";
            $direction  = "Utara";
        } elseif ($normalizedBearing >= 45 && $normalizedBearing < 135) {
            $zone       = "Zona Timur";
            $direction  = "Timur";
        } elseif ($normalizedBearing >= 135 && $normalizedBearing < 225) {
            $zone       = "Zona Selatan";
            $direction  = "Selatan";
        } elseif ($normalizedBearing >= 225 && $normalizedBearing < 315) {
            $zone       = "Zona Barat";
            $direction  = "Barat";
        }

        // Tentukan sub-zona
        $subZone        = "";
        if (($normalizedBearing >= 337.5 && $normalizedBearing < 360) || ($normalizedBearing >= 0 && $normalizedBearing < 22.5)) {
            $subZone    = "U";
        } elseif ($normalizedBearing >= 22.5 && $normalizedBearing < 67.5) {
            $subZone    = "UT";
        } elseif ($normalizedBearing >= 67.5 && $normalizedBearing < 112.5) {
            $subZone    = "T";
        } elseif ($normalizedBearing >= 112.5 && $normalizedBearing < 157.5) {
            $subZone    = "TS";
        } elseif ($normalizedBearing >= 157.5 && $normalizedBearing < 202.5) {
            $subZone    = "S";
        } elseif ($normalizedBearing >= 202.5 && $normalizedBearing < 247.5) {
            $subZone    = "SB";
        } elseif ($normalizedBearing >= 247.5 && $normalizedBearing < 292.5) {
            $subZone    = "B";
        } elseif ($normalizedBearing >= 292.5 && $normalizedBearing < 337.5) {
            $subZone    = "BU";
        }

        // Kembalikan hasil dalam bentuk array
        return [
            'geografis' => $zone,
            'direction' => $direction,
            'bearing'   => round($normalizedBearing),
            'subZone'   => $subZone
        ];
    }
}
