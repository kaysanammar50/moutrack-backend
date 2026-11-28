<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFotoToCheckpointsTable extends Migration
{
    public function up()
    {
        Schema::table('checkpoints', function (Blueprint $table) {
            if (!Schema::hasColumn('checkpoints', 'foto')) {
                $table->string('foto')->nullable()->after('description');
            }
        });
    }

    public function down()
    {
        Schema::table('checkpoints', function (Blueprint $table) {
            if (Schema::hasColumn('checkpoints', 'foto')) {
                $table->dropColumn('foto');
            }
        });
    }
}
