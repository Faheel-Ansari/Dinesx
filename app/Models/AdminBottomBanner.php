<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminBottomBanner extends Model
{
    use HasFactory;
    protected $table = 'admin_bottom_banner';
    protected $guarded = ['id', 'created_at', 'updated_at'];
}
