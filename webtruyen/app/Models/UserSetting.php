<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    use HasFactory;

    // Chỉ định bảng user_settings
    protected $table = 'user_settings';

    // Các cột có thể được gán hàng loạt
    protected $fillable = [
        'user_id',
        'background_color',
        'text_color',
        'font_family',
        'font_size',
        'line_height',
    ];

    // Quan hệ với bảng users (người dùng)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
