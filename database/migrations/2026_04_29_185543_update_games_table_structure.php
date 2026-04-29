<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('games', function (Blueprint $table) {
            // نضمن إن السعر يقبل الكسور بشكل صحيح
            $table->decimal('price', 8, 2)->change();
            
            // إضافة عمود المخزون إذا لم يكن موجوداً
            if (!Schema::hasColumn('games', 'stock')) {
                $table->integer('stock')->default(10); 
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('games', function (Blueprint $table) {
            // للتراجع عن التعديلات
            if (Schema::hasColumn('games', 'stock')) {
                $table->dropColumn('stock');
            }
        }); //
    } 
}; 