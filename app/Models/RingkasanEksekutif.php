<?php

namespace App\Models;

use App\Traits\TracksUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class RingkasanEksekutif extends Model
{
    use HasFactory, Notifiable, TracksUser;
    /**
     *
     * @var string
     */
    protected $table = 'ringkasan_eksekutif';


    /*
     * @var array
     */
    protected $fillable = [
        'content',
        'created_by', 
        'updated_by',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
