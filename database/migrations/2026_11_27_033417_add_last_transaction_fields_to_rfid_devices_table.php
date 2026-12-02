
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfid_devices', function (Blueprint $table) {
            $table->string('last_transaction_type')->nullable();
            $table->string('last_transaction_status')->nullable();
            $table->string('last_transaction_member')->nullable();
            $table->string('last_transaction_book')->nullable();
            $table->timestamp('last_transaction_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rfid_devices', function (Blueprint $table) {
            $table->dropColumn([
                'last_transaction_type',
                'last_transaction_status',
                'last_transaction_member',
                'last_transaction_book',
                'last_transaction_at',
            ]);
        });
    }
};
