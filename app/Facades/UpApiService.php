<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \App\Services\UpApiService
 */
class UpApiService extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \App\Services\UpApiService::class;
    }
}
