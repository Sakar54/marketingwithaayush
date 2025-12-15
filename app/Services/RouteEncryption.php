<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;

class RouteEncryption
{
    public static function encrypt($id)
    {
        return str_replace(['/', '+', '='], ['_', '-', ''], base64_encode(Crypt::encryptString($id)));
    }

    public static function decrypt($encryptedId)
    {
        try {
            $encryptedId = str_replace(['_', '-'], ['/', '+'], $encryptedId);
            return Crypt::decryptString(base64_decode($encryptedId));
        } catch (\Exception $e) {
            return null;
        }
    }
}