<?php

$supabaseUrl = rtrim((string) env('SUPABASE_URL', ''), '/');
$supabaseStorageBucket = (string) env('SUPABASE_STORAGE_BUCKET', 'uploads');

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Upload Gambar Konten Admin
        |--------------------------------------------------------------------------
        |
        | File disimpan langsung di public/uploads agar path relatif "uploads/..."
        | yang tersimpan di database tepat dipakai oleh asset($path) pada view
        | publik tanpa memerlukan symbolic link storage.
        |
        */

        'uploads' => [
            'driver' => 'local',
            'root' => public_path('uploads'),
            'visibility' => 'public',
            'throw' => true,
            'report' => false,
        ],

        /*
        |--------------------------------------------------------------------------
        | Supabase Storage (Online)
        |--------------------------------------------------------------------------
        |
        | Disk S3-compatible untuk penyimpanan gambar online. Disk ini hanya
        | dipakai bila PORTAL_UPLOAD_DISK=supabase; default lokal tetap
        | memakai disk "uploads" di public/uploads.
        |
        */

        'supabase' => [
            'driver' => 's3',
            'key' => env('SUPABASE_STORAGE_KEY'),
            'secret' => env('SUPABASE_STORAGE_SECRET'),
            'region' => env('SUPABASE_STORAGE_REGION', 'us-east-1'),
            'bucket' => $supabaseStorageBucket,
            'url' => env('SUPABASE_STORAGE_PUBLIC_URL')
                ?: ($supabaseUrl !== '' ? $supabaseUrl.'/storage/v1/object/public/'.$supabaseStorageBucket : null),
            'endpoint' => env('SUPABASE_STORAGE_ENDPOINT')
                ?: ($supabaseUrl !== '' ? $supabaseUrl.'/storage/v1/s3' : null),
            'use_path_style_endpoint' => (bool) env('SUPABASE_STORAGE_USE_PATH_STYLE_ENDPOINT', true),
            'visibility' => 'public',
            'throw' => true,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
