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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('اسم المورد');
            $table->string('phone')->nullable()->comment('رقم الهاتف');
            $table->string('address')->nullable()->comment('عنوان المورد');
            $table->decimal('balance', 10, 2)->default(0)->comment('الرصيد الحالي للمورد');
            $table->string('status')->default(1)->comment('حالة المورد (نشط/غير نشط)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
