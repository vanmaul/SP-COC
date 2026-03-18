<?php

return [
    /*
    |--------------------------------------------------------------------------
    | OCMS Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration untuk Operational Commercial Management System
    |
    */

    'app_name' => env('APP_NAME', 'COCMS'),
    'app_version' => '1.0.0',
    
    /*
    |--------------------------------------------------------------------------
    | Document Number Formats
    |--------------------------------------------------------------------------
    */
    'document_formats' => [
        'surat_permintaan' => 'SP/OC/{year}/{number}',
        'surat_jalan' => 'SJ/OC/{year}/{number}',
        'surat_pembelian' => 'SPB/OC/{year}/{number}',
    ],

    /*
    |--------------------------------------------------------------------------
    | Roles Configuration
    |--------------------------------------------------------------------------
    */
    'roles' => [
        'super_admin' => 'Super Admin',
        'manager' => 'Manager',
        'kepala_divisi' => 'Kepala Divisi',
        'staff_oc' => 'Staff OC',
        'cabang' => 'Cabang',
    ],

    /*
    |--------------------------------------------------------------------------
    | Status Workflow
    |--------------------------------------------------------------------------
    */
    'status' => [
        'draft' => 'Draft',
        'diajukan' => 'Diajukan',
        'revisi' => 'Revisi',
        'disetujui_kadiv' => 'Disetujui Kadiv',
        'disetujui_manager' => 'Disetujui Manager',
        'diproses_oc' => 'Diproses OC',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ],

    /*
    |--------------------------------------------------------------------------
    | Status Colors (for UI)
    |--------------------------------------------------------------------------
    */
    'status_colors' => [
        'draft' => 'secondary',
        'diajukan' => 'info',
        'revisi' => 'warning',
        'disetujui_kadiv' => 'primary',
        'disetujui_manager' => 'primary',
        'diproses_oc' => 'info',
        'selesai' => 'success',
        'ditolak' => 'danger',
    ],

    /*
    |--------------------------------------------------------------------------
    | Activity Log Actions
    |--------------------------------------------------------------------------
    */
    'actions' => [
        'created' => 'Dibuat',
        'updated' => 'Diperbarui',
        'deleted' => 'Dihapus',
        'submitted' => 'Diajukan',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'revised' => 'Direvisi',
        'distributed' => 'Didistribusikan',
    ],

    /*
    |--------------------------------------------------------------------------
    | Stock Alert Settings
    |--------------------------------------------------------------------------
    */
    'stock_alert' => [
        'enabled' => true,
        'threshold_percentage' => 20, // Alert jika stok <= 20% dari minimal_stok
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination Settings
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'per_page' => 15,
        'max_per_page' => 100,
    ],

    /*
    |--------------------------------------------------------------------------
    | Upload Settings
    |--------------------------------------------------------------------------
    */
    'upload' => [
        'max_size' => 5120, // KB (5MB)
        'allowed_types' => ['pdf', 'jpg', 'jpeg', 'png'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    */
    'notifications' => [
        'enabled' => true,
        'retention_days' => 90, // Hapus notifikasi lebih dari 90 hari
    ],

    /*
    |--------------------------------------------------------------------------
    | Mapbox Settings
    |--------------------------------------------------------------------------
    */
    'mapbox' => [
        'public_token' => env('MAPBOX_PUBLIC_TOKEN', ''),
        'default_center' => [
            (float) env('MAPBOX_DEFAULT_LAT', -2.548926),
            (float) env('MAPBOX_DEFAULT_LNG', 118.0148634),
        ],
        'default_zoom' => (float) env('MAPBOX_DEFAULT_ZOOM', 4.2),
    ],
];
