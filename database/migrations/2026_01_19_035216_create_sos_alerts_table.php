<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ============================================
 * SOS ALERTS TABLE
 * ============================================
 *
 * Menyimpan sinyal darurat dari pendaki.
 * Tim SAR bisa melihat dan merespon alert ini.
 *
 * STATUS:
 * - pending: Baru dikirim, belum ditangani
 * - acknowledged: SAR sudah melihat
 * - responding: Tim sedang menuju lokasi
 * - resolved: Sudah selesai ditangani
 * - false_alarm: Alarm palsu/dibatalkan
 */
class CreateSosAlertsTable extends Migration
{
    public function up()
    {
        Schema::create('sos_alerts', function (Blueprint $table) {
            $table->id();
            
            // User yang mengirim SOS (tanpa foreign key constraint untuk fleksibilitas)
            $table->unsignedInteger('user_id');
            
            // Lokasi saat SOS dikirim
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->integer('altitude')->nullable(); // mdpl
            
            // Konteks pendakian
            $table->unsignedBigInteger('gunung_id')->nullable();
            $table->unsignedBigInteger('jalur_id')->nullable();
            
            // Pesan darurat
            $table->text('message')->nullable();
            
            // Status penanganan
            $table->enum('status', ['pending', 'acknowledged', 'responding', 'resolved', 'false_alarm'])
                  ->default('pending');
            
            // SAR yang menangani
            $table->unsignedInteger('handled_by')->nullable();
            $table->text('handler_notes')->nullable();
            
            // Waktu penting
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            
            // Metadata
            $table->integer('battery_level')->nullable(); // Persentase baterai saat SOS
            $table->string('network_type')->nullable(); // 4G, 3G, etc
            $table->boolean('is_offline_queued')->default(false); // True jika dikirim dari offline queue
            
            $table->timestamps();
            
            // Index untuk query cepat
            $table->index('user_id');
            $table->index('status');
            $table->index('gunung_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sos_alerts');
    }
}
