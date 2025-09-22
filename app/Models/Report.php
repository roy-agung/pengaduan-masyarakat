<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'user_email',
        'description',
        'type',
        'province',
        'regency',
        'subdistrict',
        'village',
        'voting',
        'image',
        'statement',
        'date',
        'created_at',
        'updated_at',
    ];
    protected $casts = [
        'voting' => 'array',
        'type' => 'string',
        'statement' => 'boolean',
    ];

        // Relasi ke model User
        public function user()
        {
            return $this->belongsTo(User::class, 'user_id');  // Asumsi bahwa `report` berhubungan dengan satu `user`
        }
    
        // Relasi lainnya, seperti 'response' dan 'responseProgress'
    

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function response()
    {
        return $this->hasMany(Response::class); // Relasi ke banyak tanggapan (response)
    }
    public function Progresses()
    {
        return $this->hasMany(ResponseProgress::class); // Relasi ke banyak tanggapan (response)
    }

}
