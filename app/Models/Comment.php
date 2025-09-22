<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['report_id', 'user_id', 'content'];

    // Relationship with the Report model
    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    // Relationship with the User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
     // Relasi dengan model Comment
     public function comments()
     {
         return $this->hasMany(Comment::class);
     }
}
