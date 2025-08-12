<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\File;

class Patient extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'birth_date',
        'contact_info',
        'user_id',
    ];

    /**
     * Get the files for the patient.
     */
    public function files()
    {
        return $this->hasMany(File::class);
    }

    /**
     * Get the user (doctor) that owns the patient.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
