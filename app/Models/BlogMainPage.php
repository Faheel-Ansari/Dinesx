<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogMainPage extends Model
{
    use HasFactory;
    protected $table = 'blog_main_page';
    protected $guarded = ['id','created_at','updated_at'];
}
