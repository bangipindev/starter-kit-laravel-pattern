<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Support\Facades\DB;

trait BuatToken
{

    public function createToken($userId) {
        $key            = "uoiqpwueincksbnjabsidvbuuqhioweujiobcnasjbdsdbuhqwuehbajbsdj1231asd123"; // Ganti dengan kunci rahasia Anda
        $issuedAt       = time();
        $expirationTime = $issuedAt + (12 * 60 * 60); // Token berlaku selama 12 jam
        // $expirationTime = $issuedAt + (1 * 60); // UNTUK TESTING Token berlaku selama 2 Menit
    
        // Buat payload
        $payload = [
            'iat'       => $issuedAt, // Waktu token dibuat
            'exp'       => $expirationTime, // Waktu token kadaluarsa
            'userId'    => $userId // Data pengguna
        ];
    
        // Encode payload menjadi JSON
        $payloadJson    = json_encode($payload);
        
        // Buat token dengan menggabungkan payload dan kunci rahasia
        $token          = base64_encode($payloadJson . '.' . $key);
        
        return $token;
    }

    public function verifyToken($token) {
        $key            =   "uoiqpwueincksbnjabsidvbuuqhioweujiobcnasjbdsdbuhqwuehbajbsdj1231asd123"; 
        
        // Decode token
        $decoded        =   base64_decode($token);

        // Split menjadi payload dan kunci rahasia
        $cek            =   explode('.', $decoded);
        if (count($cek) < 2) {
            return null; // Token tidak valid
        }
        
        list($payloadJson, $providedKey) = explode('.', $decoded);
        // Periksa apakah kunci rahasia cocok
        if ($providedKey !== $key) {
            return null; // Token tidak valid
        }
    
        // Decode payload JSON
        $payload        = json_decode($payloadJson, true);
    
        // Periksa masa berlaku token
        if (time() > $payload['exp']) {
            return null; // Token kadaluarsa
        }
    
        return $payload; // Token valid
    }

    public function createRefreshToken($userId) {
        $key            = "hadlishduiubjebqjvbjv12837bjbajsdt61212k128cbjabs61726bc781723"; // Ganti dengan kunci rahasia Anda
        $issuedAt       = time();
        $expirationTime = $issuedAt + (24 * 60 * 60); // Refresh token berlaku selama 1 hari
        // $expirationTime = $issuedAt + (3 * 60); // UNTUK TESTING
    
        // Buat payload
        $payload = [
            'iat'       => $issuedAt, // Waktu token dibuat
            'exp'       => $expirationTime, // Waktu token kadaluarsa
            'userId'    => $userId // Data pengguna
        ];
    
        // Encode payload menjadi JSON
        $payloadJson    = json_encode($payload);
        
        // Buat refresh token dengan menggabungkan payload dan kunci rahasia
        $refreshToken   = base64_encode($payloadJson . '.' . $key);
        
        return $refreshToken;
    }
    
    public function verifyRefreshToken($refreshToken) {
        $key            = "hadlishduiubjebqjvbjv12837bjbajsdt61212k128cbjabs61726bc781723"; 
        
        // Decode refresh token
        $decoded        = base64_decode($refreshToken);
        
        // Split menjadi payload dan kunci rahasia
        list($payloadJson, $providedKey) = explode('.', $decoded);
        
        // Periksa apakah kunci rahasia cocok
        if ($providedKey !== $key) {
            return null; // Token tidak valid
        }
        
        // Decode payload JSON
        $payload        = json_decode($payloadJson, true);
        
        // Periksa masa berlaku refresh token
        if (time() > $payload['exp']) {
            return null; // Token kadaluarsa
        }
        
        return $payload; // Token valid
    }
}