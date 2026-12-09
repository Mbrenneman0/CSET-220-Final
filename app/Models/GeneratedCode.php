<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;

class GeneratedCode extends Model
{
    public const CODE = 'code';

    protected $primaryKey = 'code';

    protected $keyType = 'string';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        self::CODE,
    ];

    public static function generate(): string
    {
         while (true) {
            $code = sprintf('%04d', random_int(0, 9999));

            try {
                self::create([
                    self::CODE => $code,
                ]);

                return $code;
            } catch (UniqueConstraintViolationException $e) {
                // Code already generated. Try again.
            }
        }
    }
}
