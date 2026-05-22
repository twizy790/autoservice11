<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (!Schema::hasColumn('appointments', 'customer_name')) {
                $table->string('customer_name')->after('appointment_time');
            }

            if (!Schema::hasColumn('appointments', 'customer_phone')) {
                $table->string('customer_phone')->after('customer_name');
            }

            if (!Schema::hasColumn('appointments', 'customer_email')) {
                $table->string('customer_email')->nullable()->after('customer_phone');
            }

            if (!Schema::hasColumn('appointments', 'car_model')) {
                $table->string('car_model')->nullable()->after('customer_email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $columns = ['customer_name', 'customer_phone', 'customer_email', 'car_model'];

            foreach ($columns as $column) {
                if (Schema::hasColumn('appointments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
