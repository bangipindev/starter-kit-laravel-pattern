<?php

namespace App\Traits;

trait Downtime {

    public  function hitungSelisihWaktu($jamAwal, $jamAkhir){
        $waktuAwal  =   strtotime($jamAwal);
        $waktuAkhir =   strtotime($jamAkhir);
        
        // Periksa apakah jam awal lebih kecil dari jam akhir
        if ($waktuAwal < $waktuAkhir) {
            // Hitung selisih waktu dalam detik
            $selisihDetik = $waktuAkhir - $waktuAwal;
            // Konversi selisih ke jam, menit, dan detik
            $jam    =   floor($selisihDetik / 3600);
            $menit  =   floor(($selisihDetik % 3600) / 60);
            $detik  =   $selisihDetik % 60;
            
            if($jam != 0){
                return " {$jam} jam, {$menit} menit, {$detik} detik";
            }else{
                return "0 jam" ; 
            }
            
        } else {
            return "0 jam";
        }
    }
}