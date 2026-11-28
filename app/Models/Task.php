<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


use function Laravel\Prompts\title;

class Task extends Model
{
    use HasFactory;
    protected $fillable = ['title','description','priority','user_id'];
    public function user(){
        return $this->belongsTo(User::class);
    }
     public function categories(){
        return $this->belongsToMany(Category::class,'category_task');
    }
    public function favoriteByUser(){
        $this->belongsToMany(User::class,'favorites');
    }
}
