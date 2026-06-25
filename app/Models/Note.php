<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $table = 'catatan';
    
    protected $fillable = [
        'user_id', 'judul', 'isi', 'tema', 'is_pinned', 'image', 'is_archived'
    ];
}