<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id()->comment('主鍵ID'); // id
            $table->string('code')->unique()->comment('產品代碼'); // 產品代碼
            $table->string('name')->comment('產品名稱'); // 產品名稱
            $table->string('type')->comment('產品類別'); // 類別
            $table->date('get_date')->nullable()->comment('日期'); // 日期
            $table->integer('specifications')->nullable()->default(0)->comment('規格'); // 規格
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
