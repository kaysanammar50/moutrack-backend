<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DutyLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = \App\Models\User::where('role', 'officer')->first();
        $receiver = \App\Models\User::where('role', 'sar')->first();
        $gunung = \App\Models\GunungModel::first();

        if (!$user || !$gunung) return;

        \App\Models\DutyLog::create([
            'user_id' => $user->id_user,
            'gunung_id' => $gunung->id,
            'shift_type' => 'night',
            'notes' => 'Shift malam terpantau kondusif. Cuaca sedikit berkabut di Pos 3. Semua pendaki yang registrasi sudah melapor di pos bayangan.',
            'handover_to_user_id' => $receiver ? $receiver->id_user : null,
            'weather_status' => 'Berkabut',
            'hiker_count_active' => 12
        ]);

        \App\Models\DutyLog::create([
            'user_id' => $user->id_user,
            'gunung_id' => $gunung->id,
            'shift_type' => 'morning',
            'notes' => 'Pengecekan rutin alat SAR. Drone sudah di-charge penuh. Logistik tambahan sudah masuk ke gudang.',
            'weather_status' => 'Cerah',
            'hiker_count_active' => 8
        ]);
    }
}
