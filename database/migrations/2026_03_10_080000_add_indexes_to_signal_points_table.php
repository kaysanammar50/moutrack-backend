<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 🛡️ SECURITY AUDIT FIX: Tambah index ke signal_points
 * 
 * MASALAH SEBELUMNYA:
 * - Tabel signal_points TIDAK punya index pada kolom yang sering di-query
 * - Query trending data (gunung_id + created_at) = full table scan
 * - Query nearby hikers (user_id + created_at) = full table scan
 * - Dengan ratusan ribu rows, query bisa 10-50x lebih lambat
 *
 * FIX:
 * - Tambah composite index pada kolom yang sering digunakan dalam WHERE/GROUP BY
 */
class AddIndexesToSignalPointsTable extends Migration
{
    public function up()
    {
        Schema::table('signal_points', function (Blueprint $table) {
            // Index untuk trending query: WHERE gunung_id = ? AND created_at >= ?
            $table->index(['gunung_id', 'created_at'], 'idx_signal_gunung_time');
            
            // Index untuk nearby/last-seen query: WHERE user_id = ? ORDER BY created_at
            $table->index(['user_id', 'created_at'], 'idx_signal_user_time');
            
            // Index untuk status filter (if used)
            $table->index('status');
        });
    }

    public function down()
    {
        Schema::table('signal_points', function (Blueprint $table) {
            $table->dropIndex('idx_signal_gunung_time');
            $table->dropIndex('idx_signal_user_time');
            $table->dropIndex(['status']);
        });
    }
}
