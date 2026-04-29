<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    // تحديد اسم الجدول (اختياري لو كان اسم الجدول games)
    protected $table = 'games';

    /**
     * الـ Fillable: هذي أهم خطوة في الـ MVC
     * هنا نحدد الأعمدة اللي مسموح للكنترولر يحفظ فيها بيانات
     */
    protected $fillable = [
        'title',       // اسم اللعبة
        'description', // وصف اللعبة
        'price',       // السعر
        'category',    // نوع اللعبة (أكشن، رعب، إلخ)
        'image',       // مسار الصورة
        'stock',       // الكمية المتوفرة (اختياري)
    ];

    /**
     */
    public function getPriceAttribute($value)
    {
        return number_format($value, 2) . ' ريال';
    }
}