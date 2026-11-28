<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAudioNoteToSosAlertsTable extends Migration
{
    public function up()
    {
        Schema::table('sos_alerts', function (Blueprint $table) {
            if (!Schema::hasColumn('sos_alerts', 'audio_note')) {
                $table->string('audio_note')->nullable()->after('is_offline_queued');
            }
        });
    }

    public function down()
    {
        Schema::table('sos_alerts', function (Blueprint $table) {
            $table->dropColumn('audio_note');
        });
    }
}
