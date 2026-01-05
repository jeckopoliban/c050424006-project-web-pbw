<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'settings';
    protected $fillable = ['key', 'value'];
    public $timestamps = true;

    public static function getValue($key, $default = null) {
        $row = static::where('key', $key)->first();
        return $row ? $row->value : $default;
    }
    public static function setValue($key, $value) {
        return static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
