<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;

class File extends Model
{
    protected $table = 'files';

    protected $fillable = [
        'name',
        'path',
        'size',
        'type',
        'extension',
        'user_id',
    ];

    protected static function validationRules()
    {
        return [
            'name' => 'required|string|max:255',
            'path' => 'required|string',
            'size' => 'required|integer',
            'type' => 'required|string',
            'extension' => 'required|string',
            'user_id' => 'nullable|integer',
        ];
    }

    public static function validate($data)
    {
        return Validator::make($data, self::validationRules());
    }
}
