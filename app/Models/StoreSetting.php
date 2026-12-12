<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = ['bank_name', 'account_number', 'account_holder'];

    public static function current(): self
    {
        return self::query()->firstOrCreate(
            ['id' => 1],
            ['bank_name' => '', 'account_number' => '', 'account_holder' => ''],
        );
    }
}
