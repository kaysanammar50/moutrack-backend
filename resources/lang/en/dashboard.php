<?php

return [
    // Header
    'command_center' => 'Mountrack Command',
    'admin_overview' => 'ADMINISTRATIVE OVERVIEW',
    'field_ops' => 'FIELD OPERATIONS HUB',
    'rescue_ops' => 'RESCUE OPS CENTER',
    'territory_assignment' => 'TERRITORY ASSIGNMENT',

    // Actions
    'sos_ops' => 'SOS OPS',
    'reports' => 'REPORTS',
    'asset' => 'ASSET',
    'guides' => 'GUIDES',
    'field_report' => 'FIELD REPORT MGMT',
    'guide_deployment' => 'GUIDE DEPLOYMENT',
    'emergency_response' => 'EMERGENCY RESPONSE (SOS)',

    // Metrics
    'sos_active' => 'SOS ACTIVE',
    'field_unit' => 'FIELD UNIT',
    'active_peaks' => 'ACTIVE PEAKS',
    'explorers' => 'EXPLORERS',
    'today' => 'Today',
    'new' => 'New',
    'load' => 'Load',
    'active' => 'ACTIVE',

    // Sections
    'incident_feed' => 'REAL-TIME INCIDENT FEED',
    'priority_units' => 'PRIORITY UNITS',
    'network_dynamics' => 'NETWORK DYNAMICS',
    'live_data' => 'LIVE DATA',
    'peak_sentiment' => 'PEAK SENTIMENT',
    'system_logs' => 'SYSTEM LOGS',
    'tactical_monitor' => 'TACTICAL LIVE MONITOR',
    'full_ops' => 'FULL OPS',

    // Status
    'urgent' => 'URGENT',
    'acknowledge' => 'ACKNOWLEDGE',
    'dispatch_team' => 'DISPATCH TEAM',
    'all_clear' => 'ALL SECTORS CLEAR',
    'no_alerts' => 'No operational alerts at this time.',

    // Legend
    'explorer_present' => 'Explorer Present',
    'sos_signal' => 'SOS Signal',

    // === PHASE 8: Sidebar Navigation ===
    'nav' => [
        'intelligence'       => 'Intelligence',
        'management'         => 'Management',
        'dashboard'          => 'Dashboard',
        'live_monitoring'    => 'Live Monitoring',
        'safety_analytics'   => 'Safety Analytics',
        'mountain_data'      => 'Mountain Data',
        'trails'             => 'Hiking Trails',
        'guides'             => 'Guides',
        'education'          => 'Education',
        'rules_fees'         => 'Rules & Fees',
        'current_conditions' => 'Current Conditions',
        'gallery'            => 'Gallery',
        'gear'               => 'Master Gear',
        'water_reports'      => 'Water Source Reports',
        'intelligence_hub'   => 'Intelligence Hub',
        'signal_monitoring'  => 'Signal Monitoring',
        'hiker_manifest'     => 'Hiker Manifest',
        'sos_center'         => 'SOS Center',
        'verify_reports'     => 'Verify Reports',
        'emergency_contacts' => 'Emergency Contacts',
        'emergency_toolkit'  => 'Emergency Toolkit',
        'broadcast'          => 'Broadcast',
        'users'              => 'Users',
        'light_mode'         => 'Light Mode',
        'dark_mode'          => 'Dark Mode',
    ],

    // === Analytics Page ===
    'analytics' => [
        'title'              => 'Safety Analytics',
        'subtitle'           => 'Data-driven insights for risk management',
        'filter'             => 'Filter',
        'export_report'      => 'Export Report',
        'incident_rate'      => 'Incident Rate',
        'avg_response_time'  => 'Avg Response Time',
        'safe_returns'       => 'Safe Returns',
        'active_hikers'      => 'Active Hikers',
        'incident_breakdown' => 'Incident Breakdown',
        'smart_monitoring'   => 'Smart Monitoring System',
        'resource_chart'     => 'SAR Resource Availability',
        'predictive_matrix'  => 'Predictive Safety Matrix',
        'weather_vs_risk'    => 'Weather vs Risk',
        'heatmap'            => 'Signal Coverage Heatmap',
        'mountain_matrix'    => 'Mountain Safety Matrix',
        'weather_severity'   => 'Weather Severity (Global)',
        'active_risks'       => 'Active Risks',
        'fatigue_alerts'     => 'Hiker Fatigue Alerts',
        'battery_critical'   => 'Battery Critical',
    ],

    // === Live Monitoring Page ===
    'live_monitor' => [
        'title'              => 'LIVE MONITOR',
        'subtitle'           => 'Real-time Hiker Tracking System',
        'active_transmission'=> 'Active Transmissions',
        'safe'               => 'SAFE',
        'caution'            => 'CAUTION',
        'sos'                => 'SOS',
        'syncing'            => 'Syncing satellite...',
        'emergency_broadcast'=> 'EMERGENCY BROADCAST',
        'connection'         => 'Connection',
        'stable'             => 'Stable',
        'last_update'        => 'Last Update',
        'weather'            => 'Weather Conditions',
        'no_hikers'          => 'No active hikers in the last 24 hours.',
        'no_data'            => 'Failed to load data from satellite.',
    ],

    // === Mountain Data Page ===
    'mountain' => [
        'list'               => 'Mountain List',
        'add'                => 'Add Mountain',
        'search_placeholder' => 'Search name or location...',
        'sort'               => 'Sort',
        'name_az'            => 'Name A-Z',
        'name_za'            => 'Name Z-A',
        'height_low_high'    => 'Height Low-High',
        'height_high_low'    => 'Height High-Low',
        'table' => [
            'no'             => 'No',
            'name'           => 'Mountain Name',
            'height'         => 'Height (masl)',
            'location'       => 'Location',
            'description'    => 'Description',
            'photo'          => 'Photo',
            'action'         => 'Action',
            'no_photo'       => 'None',
            'empty'          => 'No mountain data found.',
            'confirm_delete' => 'Are you sure you want to delete this?',
        ],
    ],
];
