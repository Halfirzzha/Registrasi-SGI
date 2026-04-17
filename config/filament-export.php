<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Export Format
    |--------------------------------------------------------------------------
    | Format default saat modal export dibuka.
    | Pilihan: 'xlsx', 'csv', 'pdf'
    */
    'default_format' => 'xlsx',

    /*
    |--------------------------------------------------------------------------
    | Timestamp Format (untuk nama file)
    |--------------------------------------------------------------------------
    | Format timestamp yang ditambahkan ke nama file hasil export.
    */
    'time_format' => 'd-M-Y_H-i',

    /*
    |--------------------------------------------------------------------------
    | Default PDF Page Orientation
    |--------------------------------------------------------------------------
    | Orientasi halaman saat export ke PDF.
    | Pilihan: 'portrait', 'landscape'
    */
    'default_page_orientation' => 'landscape',

    /*
    |--------------------------------------------------------------------------
    | Disable Additional Columns
    |--------------------------------------------------------------------------
    | Jika true, fitur withColumns() untuk menambah kolom custom dinonaktifkan.
    */
    'disable_additional_columns' => false,

    /*
    |--------------------------------------------------------------------------
    | Disable Filter Columns
    |--------------------------------------------------------------------------
    | Jika true, user tidak bisa memilih/unselect kolom di modal export.
    | Set false agar user bisa memilih kolom yang ingin diekspor.
    */
    'disable_filter_columns' => false,

    /*
    |--------------------------------------------------------------------------
    | Disable File Name Input
    |--------------------------------------------------------------------------
    | Jika true, user tidak bisa mengubah nama file di modal export.
    */
    'disable_file_name' => false,

    /*
    |--------------------------------------------------------------------------
    | Disable Preview
    |--------------------------------------------------------------------------
    | Jika true, tombol Preview di modal export disembunyikan.
    | Direkomendasikan false untuk transparansi data sebelum download.
    */
    'disable_preview' => false,

    /*
    |--------------------------------------------------------------------------
    | Use Snappy (wkhtmltopdf)
    |--------------------------------------------------------------------------
    | Jika true, gunakan Snappy (barryvdh/laravel-snappy) sebagai PDF driver.
    | Jika false (default), gunakan DomPDF (barryvdh/laravel-dompdf).
    */
    'use_snappy' => false,

    /*
    |--------------------------------------------------------------------------
    | Action Icon
    |--------------------------------------------------------------------------
    | Icon untuk tombol export di tabel.
    */
    'action_icon' => 'heroicon-o-arrow-down-tray',

];
