<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $fillable = ['title', 'author', 'isbn', 'status'];

   public function users()
{
    return $this->belongsToMany(User::class)->withTimestamps();
}
}
