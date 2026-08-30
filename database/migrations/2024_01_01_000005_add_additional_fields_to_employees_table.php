<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->after('name');
            $table->string('contract_image')->nullable()->after('date_of_birth');
            $table->string('national_id')->nullable()->after('contract_image');
            $table->string('phone')->nullable()->after('national_id');
            $table->string('iban')->nullable()->after('phone');
            $table->enum('gender', ['male', 'female'])->nullable()->after('iban');
            $table->enum('education_level', ['high_school', 'university'])->nullable()->after('gender');
            $table->date('start_date')->nullable()->after('education_level');
            $table->decimal('salary', 10, 2)->nullable()->after('start_date');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'date_of_birth',
                'contract_image',
                'national_id',
                'phone',
                'iban',
                'gender',
                'education_level',
                'start_date',
                'salary',
            ]);
        });
    }
};
