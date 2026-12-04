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
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'password_changed_at')) {
                    $table->timestamp('password_changed_at')->nullable()->after('must_change_password');
                }
                if (!Schema::hasColumn('users', 'terms_accepted_at')) {
                    $table->timestamp('terms_accepted_at')->nullable()->after('password_changed_at');
                }
                if (!Schema::hasColumn('users', 'terms_version')) {
                    $table->string('terms_version', 32)->nullable()->after('terms_accepted_at');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $columns = array_filter([
                    Schema::hasColumn('users', 'password_changed_at') ? 'password_changed_at' : null,
                    Schema::hasColumn('users', 'terms_accepted_at') ? 'terms_accepted_at' : null,
                    Schema::hasColumn('users', 'terms_version') ? 'terms_version' : null,
                ]);
                if (!empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
