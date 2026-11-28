<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ConsolidateSarToOfficerRole extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. Ubah semua user dengan role 'sar' menjadi 'officer'
        DB::table('users')->where('role', 'sar')->update(['role' => 'officer']);
        
        Log::info('✅ Consistently migrated all SAR users to Officer role.');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Secara logika tidak perlu di-reverse karena tujuannya konsolidasi, 
        // tapi kita bisa biarkan kosong atau kembalikan (tapi data aslinya sudah hilang).
    }
}
