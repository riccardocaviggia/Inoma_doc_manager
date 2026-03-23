<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Document extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'path',
        'category_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function starred()
    {
        return $this->hasOne(StarredDocs::class, "document_id", "user_id")->where('user_id', Auth::id());
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /*public function isOwnedBy(User $user): bool
    {
        return $this->user_id === $user->id;
    }*/
}
