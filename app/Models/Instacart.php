<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Instacart extends Model
{
    use HasFactory;

    // 1. Beritahu Laravel nama tabel pastinya (karena bukan 'instacarts')
    protected $table = 'dw_instacart';

    // 2. Matikan timestamps karena data dari CSV Instacart tidak punya kolom itu
    public $timestamps = false;

    // 3. Lindungi dari mass assignment agar query lebih aman
    protected $guarded = []; 
}