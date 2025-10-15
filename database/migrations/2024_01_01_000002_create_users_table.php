<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->integer('employee_id')->unique();
            $table->string('emp_code', 50);
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('emp_name', 200);
            $table->string('username', 100);
            $table->string('email', 150)->unique();
            $table->integer('designation_xid');
            $table->string('designation', 150);
            $table->string('branch', 100);
            $table->string('practise', 100);
            $table->string('emp_status', 50);
            $table->date('date_of_join');
            $table->string('role', 50)->nullable();
            $table->timestamps();
            $table->index('employee_id');
            $table->index('email');
            $table->index('designation_xid');
            $table->index('branch');
            $table->index('practise');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};



