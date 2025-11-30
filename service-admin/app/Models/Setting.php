<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /**
     * Disable timestamps when not explicitly used.
     */
    public $timestamps = true;

    public static function value(string $key, $default = null)
    {
        return static::find($key)?->value ?? $default;
    }

    public static function setValue(string $key, ?string $value): self
    {
        return static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
