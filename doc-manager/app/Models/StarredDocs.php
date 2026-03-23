<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StarredDocs extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'document_id',
        'created_at',
        'updated_at',
    ];
}
