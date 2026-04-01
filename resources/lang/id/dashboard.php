<?php

return [
    // Header
    'command_center' => 'Pusat Komando Mountrack',
    'admin_overview' => 'TINJAUAN ADMINISTRATIF',
    'field_ops' => 'HUB OPERASI LAPANGAN',
    'rescue_ops' => 'PUSAT OPS PENYELAMATAN',
    'territory_assignment' => 'PENUGASAN WILAYAH',
    
    // Actions
    'sos_ops' => 'OPS SOS',
    'reports' => 'LAPORAN',
    'asset' => 'ASET',
    'guides' => 'PEMANDU',
    'field_report' => 'MANAJEMEN LAPORAN LAPANGAN',
    'guide_deployment' => 'PENEMPATAN PEMANDU',
    'emergency_response' => 'RESPON DARURAT (SOS)',
    
    // Metrics
    'sos_active' => 'SOS AKTIF',
    'field_unit' => 'UNIT LAPANGAN',
    'active_peaks' => 'PUNCAK AKTIF',
    'explorers' => 'PENJELAJAH',
    'today' => 'Hari Ini',
    'new' => 'Baru',
    'load' => 'Beban',
    'active' => 'AKTIF',
    
    // Sections
    'incident_feed' => 'FEED INSIDEN REAL-TIME',
    'priority_units' => 'UNIT PRIORITAS',
    'network_dynamics' => 'DINAMIKA JARINGAN',
    'live_data' => 'DATA LANGSUNG',
    'peak_sentiment' => 'SENTIMEN PUNCAK',
    'system_logs' => 'LOG SISTEM',
    'tactical_monitor' => 'MONITOR TAKTIS LANGSUNG',
    'full_ops' => 'OPS PENUH',
    
    // Status
    'urgent' => 'MENDESAK',
    'acknowledge' => 'TERIMA',
    'dispatch_team' => 'KIRIM TIM',
    'all_clear' => 'SEMUA SEKTOR AMAN',
    'no_alerts' => 'Tidak ada peringatan operasional saat ini.',
    
    // Legend
    'explorer_present' => 'Penjelajah Hadir',
    'sos_signal' => 'Sinyal SOS',

    // === PHASE 8: Sidebar Navigation ===
    'nav' => [
        'intelligence'       => 'Intelijen',
        'management'         => 'Manajemen',
        'dashboard'          => 'Dasbor',
        'live_monitoring'    => 'Monitoring Langsung',
        'safety_analytics'   => 'Analitik Keselamatan',
        'mountain_data'      => 'Data Gunung',
        'trails'             => 'Jalur Pendakian',
        'guides'             => 'Pemandu',
        'education'          => 'Edukasi',
        'rules_fees'         => 'Aturan & Tarif',
        'current_conditions' => 'Kondisi Terkini',
        'gallery'            => 'Galeri',
        'gear'               => 'Master Peralatan',
        'water_reports'      => 'Laporan Mata Air',
        'intelligence_hub'   => 'Intelligence Hub',
        'signal_monitoring'  => 'Monitoring Sinyal',
        'hiker_manifest'     => 'Manifest Pendaki',
        'sos_center'         => 'Pusat SOS',
        'verify_reports'     => 'Verifikasi Laporan',
        'emergency_contacts' => 'Kontak Darurat',
        'emergency_toolkit'  => 'Perlengkapan Darurat',
        'broadcast'          => 'Siaran',
        'users'              => 'Pengguna',
        'light_mode'         => 'Mode Terang',
        'dark_mode'          => 'Mode Gelap',
    ],

    // === Analytics Page ===
    'analytics' => [
        'title'              => 'Analitik Keselamatan',
        'subtitle'           => 'Wawasan berbasis data untuk manajemen risiko',
        'filter'             => 'Filter',
        'export_report'      => 'Ekspor Laporan',
        'incident_rate'      => 'Tingkat Insiden',
        'avg_response_time'  => 'Rata-rata Waktu Respons',
        'safe_returns'       => 'Keselamatan Kembali',
        'active_hikers'      => 'Pendaki Aktif',
        'incident_breakdown' => 'Rincian Insiden',
        'smart_monitoring'   => 'Sistem Monitoring Cerdas',
        'resource_chart'     => 'Ketersediaan Sumber Daya SAR',
        'predictive_matrix'  => 'Matriks Keselamatan Prediktif',
        'weather_vs_risk'    => 'Cuaca vs Risiko',
        'heatmap'            => 'Peta Panas Cakupan Sinyal',
        'mountain_matrix'    => 'Matriks Keselamatan Gunung',
        'weather_severity'   => 'Tingkat Cuaca (Global)',
        'active_risks'       => 'Risiko Aktif',
        'fatigue_alerts'     => 'Peringatan Kelelahan Pendaki',
        'battery_critical'   => 'Baterai Kritis',
    ],

    // === Live Monitoring Page ===
    'live_monitor' => [
        'title'              => 'MONITOR LANGSUNG',
        'subtitle'           => 'Sistem Lacak Pendaki Real-time',
        'active_transmission'=> 'Transmisi Aktif',
        'safe'               => 'AMAN',
        'caution'            => 'WASPADA',
        'sos'                => 'SOS',
        'syncing'            => 'Sinkronisasi satelit...',
        'emergency_broadcast'=> 'SIARAN DARURAT',
        'connection'         => 'Koneksi',
        'stable'             => 'Stabil',
        'last_update'        => 'Update Terakhir',
        'weather'            => 'Kondisi Cuaca',
        'no_hikers'          => 'Tidak ada pendaki aktif dalam 24 jam terakhir.',
        'no_data'            => 'Gagal memuat data dari satelit.',
    ],

    // === Mountain Data Page ===
    'mountain' => [
        'list'               => 'Daftar Gunung',
        'add'                => 'Tambah Gunung',
        'search_placeholder' => 'Cari nama atau lokasi...',
        'sort'               => 'Urutkan',
        'name_az'            => 'Nama A-Z',
        'name_za'            => 'Nama Z-A',
        'height_low_high'    => 'Tinggi Rendah-Tinggi',
        'height_high_low'    => 'Tinggi Tinggi-Rendah',
        'table' => [
            'no'             => 'No',
            'name'           => 'Nama Gunung',
            'height'         => 'Tinggi (mdpl)',
            'location'       => 'Lokasi',
            'description'    => 'Deskripsi',
            'photo'          => 'Foto',
            'action'         => 'Aksi',
            'no_photo'       => 'Tidak ada',
            'empty'          => 'Tidak ada data gunung ditemukan.',
            'confirm_delete' => 'Yakin mau hapus?',
        ],
    ],
];
