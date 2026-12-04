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
        // 1. Vehicles table
        if (!Schema::hasTable('vehicles')) {
            Schema::create('vehicles', function (Blueprint $table) {
                $table->id();
                $table->string('plate_number')->unique();
                $table->string('owner_name');
                $table->string('vehicle_type')->nullable();
                $table->string('status')->default('active'); // active, inactive
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('vehicles', function (Blueprint $table) {
                if (!Schema::hasColumn('vehicles', 'status')) {
                    $table->string('status')->default('active')->after('vehicle_type');
                }
                if (!Schema::hasColumn('vehicles', 'notes')) {
                    $table->text('notes')->nullable()->after('status');
                }
            });
        }

        // 2. Gates table
        if (!Schema::hasTable('gates')) {
            Schema::create('gates', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('location');
                $table->string('status')->default('online'); // online, offline
                $table->string('state')->default('closed'); // closed, opened
                $table->string('hardware_ip')->nullable();
                $table->integer('hardware_port')->nullable();
                $table->string('hardware_token')->nullable();
                $table->boolean('is_hardware_connected')->default(false);
                $table->string('last_action')->nullable();
                $table->timestamp('last_action_at')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('gates', function (Blueprint $table) {
                if (!Schema::hasColumn('gates', 'state')) {
                    $table->string('state')->default('closed')->after('status');
                }
                if (!Schema::hasColumn('gates', 'hardware_ip')) {
                    $table->string('hardware_ip')->nullable()->after('state');
                }
                if (!Schema::hasColumn('gates', 'hardware_port')) {
                    $table->integer('hardware_port')->nullable()->after('hardware_ip');
                }
                if (!Schema::hasColumn('gates', 'hardware_token')) {
                    $table->string('hardware_token')->nullable()->after('hardware_port');
                }
                if (!Schema::hasColumn('gates', 'is_hardware_connected')) {
                    $table->boolean('is_hardware_connected')->default(false)->after('hardware_token');
                }
                if (!Schema::hasColumn('gates', 'last_action')) {
                    $table->string('last_action')->nullable()->after('is_hardware_connected');
                }
                if (!Schema::hasColumn('gates', 'last_action_at')) {
                    $table->timestamp('last_action_at')->nullable()->after('last_action');
                }
            });
        }

        // 3. Access Logs table
        if (!Schema::hasTable('access_logs')) {
            Schema::create('access_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('gate_id')->nullable()->index();
                $table->unsignedBigInteger('vehicle_id')->nullable()->index();
                $table->string('plate_number')->index();
                $table->decimal('confidence', 5, 2)->default(0.00);
                $table->string('result')->default('REVIEW'); // GRANTED, DENIED, REVIEW
                $table->string('decision_reason')->nullable();
                $table->string('snapshot_path')->nullable();
                $table->text('operator_notes')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('access_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('access_logs', 'gate_id')) {
                    $table->unsignedBigInteger('gate_id')->nullable()->index()->after('id');
                }
                if (!Schema::hasColumn('access_logs', 'vehicle_id')) {
                    $table->unsignedBigInteger('vehicle_id')->nullable()->index()->after('gate_id');
                }
                if (!Schema::hasColumn('access_logs', 'confidence')) {
                    $table->decimal('confidence', 5, 2)->default(0.00)->after('plate_number');
                }
                if (!Schema::hasColumn('access_logs', 'decision_reason')) {
                    $table->string('decision_reason')->nullable()->after('result');
                }
                if (!Schema::hasColumn('access_logs', 'snapshot_path')) {
                    $table->string('snapshot_path')->nullable()->after('decision_reason');
                }
                if (!Schema::hasColumn('access_logs', 'operator_notes')) {
                    $table->text('operator_notes')->nullable()->after('snapshot_path');
                }
            });
        }

        // 4. Password Reset Verification Codes table
        if (!Schema::hasTable('password_reset_codes')) {
            Schema::create('password_reset_codes', function (Blueprint $table) {
                $table->id();
                $table->string('email')->index();
                $table->string('code');
                $table->timestamp('expires_at');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Safe down: do not erase existing data if not intended
        Schema::dropIfExists('password_reset_codes');
    }
};
