<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeDeskripsiToLongtextOnJalursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE jalurs MODIFY deskripsi LONGTEXT");
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE gunungs MODIFY deskripsi LONGTEXT");
    }

    public function down()
    {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE jalurs MODIFY deskripsi VARCHAR(255)");
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE gunungs MODIFY deskripsi VARCHAR(255)");
    }
}
