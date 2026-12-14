
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan status konfirmasi pada barang masuk
        Schema::table('incomings', function (Blueprint $table) {
            $table->string('confirmation_status')
                ->default('pending');

            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('confirmed_at')->nullable();
        });

        // Menambahkan status konfirmasi pada barang keluar
        Schema::table('outgoings', function (Blueprint $table) {
            $table->string('confirmation_status')
                ->default('pending');

            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('confirmed_at')->nullable();
        });

        // Transaksi lama dianggap sudah selesai.
        // Stok yang sudah tercatat tidak akan dihitung ulang.
        DB::table('incomings')->update([
            'confirmation_status' => 'confirmed',
        ]);

        DB::table('outgoings')->update([
            'confirmation_status' => 'confirmed',
        ]);
    }

    public function down(): void
    {
        Schema::table('incomings', function (Blueprint $table) {
            $table->dropForeign(['confirmed_by']);
            $table->dropColumn([
                'confirmation_status',
                'confirmed_by',
                'confirmed_at',
            ]);
        });

        Schema::table('outgoings', function (Blueprint $table) {
            $table->dropForeign(['confirmed_by']);
            $table->dropColumn([
                'confirmation_status',
                'confirmed_by',
                'confirmed_at',
            ]);
        });
    }
};
