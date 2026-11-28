<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPriorityScoreToSosAlertsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sos_alerts', function (Blueprint $table) {
            $table->integer('priority_score')->default(0)->after('status');
            $table->string('incident_type')->nullable()->after('priority_score'); // FALL, MANUAL, MEDICAL, etc.
        });
    }

    public function down()
    {
        Schema::table('sos_alerts', function (Blueprint $table) {
            $table->dropColumn(['priority_score', 'incident_type']);
        });
    }
}
