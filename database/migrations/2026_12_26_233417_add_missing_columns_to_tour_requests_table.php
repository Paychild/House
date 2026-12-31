<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('tour_requests', function (Blueprint $table) {
        if (! Schema::hasColumn('tour_requests', 'name')) {
            $table->string('name')->nullable()->after('property_id');
        }
        if (! Schema::hasColumn('tour_requests', 'email')) {
            $table->string('email')->nullable()->after('name');
        }
        if (! Schema::hasColumn('tour_requests', 'phone')) {
            $table->string('phone')->nullable()->after('email');
        }
        if (! Schema::hasColumn('tour_requests', 'preferred_date')) {
            $table->date('preferred_date')->nullable()->after('phone');
        }
        if (! Schema::hasColumn('tour_requests', 'notes')) {
            $table->text('notes')->nullable()->after('preferred_date');
        }
        if (! Schema::hasColumn('tour_requests', 'user_id')) {
            $table->foreignId('user_id')->nullable()->after('notes')->constrained('users')->nullOnDelete();
        }
    });
}

public function down(): void
{
    Schema::table('tour_requests', function (Blueprint $table) {
        if (Schema::hasColumn('tour_requests', 'user_id')) {
            $table->dropConstrainedForeignId('user_id');
        }
        foreach (['notes', 'preferred_date', 'phone', 'email', 'name'] as $column) {
            if (Schema::hasColumn('tour_requests', $column)) {
                $table->dropColumn($column);
            }
        }
    });
}

};
