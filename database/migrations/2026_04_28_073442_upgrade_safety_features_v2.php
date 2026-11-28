<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpgradeSafetyFeaturesV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        // Upgrade kondisi_gunung: tambah status & level bahaya
        Schema::table('kondisi_gunung', function (Blueprint $table) {
            if (!Schema::hasColumn('kondisi_gunung', 'status')) {
                $table->enum('status', ['buka', 'tutup'])->default('buka')->after('gunung_id');
            }
            if (!Schema::hasColumn('kondisi_gunung', 'level')) {
                $table->enum('level', ['normal', 'waspada', 'siaga', 'awas'])->default('normal')->after('status');
            }
            if (!Schema::hasColumn('kondisi_gunung', 'suhu_celsius')) {
                $table->float('suhu_celsius')->nullable()->after('level');
            }
            if (!Schema::hasColumn('kondisi_gunung', 'kecepatan_angin')) {
                $table->float('kecepatan_angin')->nullable()->after('suhu_celsius');
            }
            if (!Schema::hasColumn('kondisi_gunung', 'cuaca_icon')) {
                $table->string('cuaca_icon')->nullable()->after('kecepatan_angin');
            }
            if (!Schema::hasColumn('kondisi_gunung', 'cuaca_desc')) {
                $table->string('cuaca_desc')->nullable()->after('cuaca_icon');
            }
        });

        // Upgrade checkpoints: tambah estimasi waktu ke pos berikutnya
        Schema::table('checkpoints', function (Blueprint $table) {
            if (!Schema::hasColumn('checkpoints', 'estimasi_menit')) {
                $table->integer('estimasi_menit')->nullable()->after('type')
                    ->comment('Estimasi menit ke checkpoint berikutnya');
            }
            if (!Schema::hasColumn('checkpoints', 'jarak_meter')) {
                $table->integer('jarak_meter')->nullable()->after('estimasi_menit')
                    ->comment('Jarak meter ke checkpoint berikutnya');
            }
            if (!Schema::hasColumn('checkpoints', 'urutan')) {
                $table->integer('urutan')->default(0)->after('jarak_meter');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kondisi_gunung', function (Blueprint $table) {
            $table->dropColumn(['status', 'level', 'suhu_celsius', 'kecepatan_angin', 'cuaca_icon', 'cuaca_desc']);
        });
        Schema::table('checkpoints', function (Blueprint $table) {
            $table->dropColumn(['estimasi_menit', 'jarak_meter', 'urutan']);
        });
    }
}
