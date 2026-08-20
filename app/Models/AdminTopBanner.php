<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminTopBanner extends Model
{
    use HasFactory;
    protected $table = 'admin_top_banner';
    protected $guarded = ['id', 'created_at', 'updated_at'];
}
