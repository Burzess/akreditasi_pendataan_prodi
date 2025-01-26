<?php

namespace App\Models;

use App\Traits\TracksUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Evaluasi extends Model
{
    use HasFactory, Notifiable, TracksUser;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'evaluasis';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'dokumen_AMI',
        'dokumen_survey',
        'created_by', 
        'updated_by',
        'kriteria_id',
    ];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
