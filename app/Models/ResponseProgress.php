<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResponseProgress extends Model
{
    protected $fillable = [
        'response_id',
        'report_id',
        'content',
    ];

    public function report()
    {
        return $this->belongsTo(Report::class, 'report_id');
    }

    public function response()
    {
        return $this->belongsTo(Response::class, 'response_id');
    }

        protected $casts = [
            'response' => 'array',
        ];
}
