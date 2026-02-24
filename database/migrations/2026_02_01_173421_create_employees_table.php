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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            $table->string('employee_code')->unique(); // Mã nhân viên
            $table->string('full_name');               // Họ tên
            $table->date('birthday');                  // Ngày sinh
            $table->string('email')->unique();         // Email
            $table->string('phone');                   // SĐT

            $table->enum('role', ['manager', 'leader', 'employee']); // Vai trò
            $table->enum('status', ['working', 'resigned'])
                ->default('working');                // Trạng thái

            $table->date('start_date');                // Ngày vào làm
            $table->decimal('basic_salary', 15, 2);    // Lương cơ bản

            $table->string('bank_name');               // Tên ngân hàng
            $table->string('bank_account');            // Số tài khoản

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
