<?php

namespace App\Traits;

use App\Services\RouteEncryption;

trait HasEncryptedRoutes
{
    public function getEncryptedIdAttribute()
    {
        return RouteEncryption::encrypt($this->id);
    }

    public static function findByEncryptedId($encryptedId)
    {
        $id = RouteEncryption::decrypt($encryptedId);
        return $id ? static::find($id) : null;
    }
}