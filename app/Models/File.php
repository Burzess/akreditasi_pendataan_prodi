<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;

class File extends Model
{
    protected $table = 'files';

    protected $fillable = [
        'api_id',
        'folder_id',
        'title',
        'original_url',
        'short_url',
        'size',
    ];

    protected static function validationRules()
    {
        return [
            'api_id' => 'required|integer',
            'folder_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'original_url' => 'required|string',
            'short_url' => 'nullable|string',
            'size' => 'required|integer',
        ];
    }

    public static function validate($data)
    {
        return Validator::make($data, self::validationRules());
    }
}
