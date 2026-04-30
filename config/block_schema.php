<?php

/**
 * Block Schema Configuration
 *
 * Sumber kebenaran tunggal untuk semua block type yang tersedia.
 * Backend menggunakan ini untuk whitelist field saat validasi.
 * Frontend menggunakan ini untuk merender form dinamis di admin panel.
 *
 * Field types yang didukung: text, textarea, url, image, select
 */

return [

    'hero' => [
        'label' => 'Hero Banner',
        'fields' => [
            [
                'name'     => 'title',
                'type'     => 'text',
                'label'    => 'Judul',
                'required' => true,
            ],
            [
                'name'     => 'subtitle',
                'type'     => 'text',
                'label'    => 'Subjudul',
                'required' => false,
            ],
            [
                'name'     => 'image',
                'type'     => 'image',
                'label'    => 'URL Gambar',
                'required' => false,
            ],
            [
                'name'     => 'cta_text',
                'type'     => 'text',
                'label'    => 'Teks Tombol',
                'required' => false,
            ],
            [
                'name'     => 'cta_url',
                'type'     => 'url',
                'label'    => 'URL Tombol',
                'required' => false,
            ],
        ],
    ],

    'text' => [
        'label' => 'Blok Teks',
        'fields' => [
            [
                'name'     => 'heading',
                'type'     => 'text',
                'label'    => 'Judul Seksi',
                'required' => false,
            ],
            [
                'name'     => 'body',
                'type'     => 'textarea',
                'label'    => 'Konten',
                'required' => true,
            ],
            [
                'name'     => 'align',
                'type'     => 'select',
                'label'    => 'Perataan',
                'required' => false,
                'options'  => ['left', 'center', 'right'],
            ],
        ],
    ],

    'image' => [
        'label' => 'Image Showcase',
        'fields' => [
            [
                'name'     => 'title',
                'type'     => 'text',
                'label'    => 'Judul',
                'required' => false,
            ],
            [
                'name'     => 'image_url',
                'type'     => 'image',
                'label'    => 'URL Gambar',
                'required' => true,
            ],
            [
                'name'     => 'caption',
                'type'     => 'textarea',
                'label'    => 'Caption',
                'required' => false,
            ],
        ],
    ],

    'video' => [
        'label' => 'Video Embed',
        'fields' => [
            [
                'name'     => 'title',
                'type'     => 'text',
                'label'    => 'Judul',
                'required' => false,
            ],
            [
                'name'     => 'video_url',
                'type'     => 'url',
                'label'    => 'URL Video Embed',
                'required' => true,
            ],
            [
                'name'     => 'description',
                'type'     => 'textarea',
                'label'    => 'Deskripsi',
                'required' => false,
            ],
        ],
    ],

    'feature_cards' => [
        'label' => 'Kartu Fitur',
        'fields' => [
            [
                'name'     => 'section_title',
                'type'     => 'text',
                'label'    => 'Judul Seksi',
                'required' => true,
            ],
            [
                'name'     => 'layout_mode',
                'type'     => 'select',
                'label'    => 'Mode Penempatan',
                'required' => true,
                'options'  => ['grid', 'coordinates'],
            ],
            [
                'name'     => 'grid_columns',
                'type'     => 'select',
                'label'    => 'Kolom Grid',
                'required' => false,
                'options'  => ['2', '3', '4'],
            ],
            [
                'name'     => 'cards',
                'type'     => 'array',
                'label'    => 'Daftar Card',
                'required' => true,
            ],
        ],
    ],

    'dashboard_chart' => [
        'label' => 'Dashboard Chart',
        'fields' => [
            [
                'name'     => 'title',
                'type'     => 'text',
                'label'    => 'Judul Grafik',
                'required' => true,
            ],
            [
                'name'     => 'summary',
                'type'     => 'textarea',
                'label'    => 'Ringkasan',
                'required' => false,
            ],
            [
                'name'     => 'metric_one_label',
                'type'     => 'text',
                'label'    => 'Metric 1 Label',
                'required' => true,
            ],
            [
                'name'     => 'metric_one_value',
                'type'     => 'text',
                'label'    => 'Metric 1 Value (0-100)',
                'required' => true,
            ],
            [
                'name'     => 'metric_two_label',
                'type'     => 'text',
                'label'    => 'Metric 2 Label',
                'required' => true,
            ],
            [
                'name'     => 'metric_two_value',
                'type'     => 'text',
                'label'    => 'Metric 2 Value (0-100)',
                'required' => true,
            ],
            [
                'name'     => 'metric_three_label',
                'type'     => 'text',
                'label'    => 'Metric 3 Label',
                'required' => true,
            ],
            [
                'name'     => 'metric_three_value',
                'type'     => 'text',
                'label'    => 'Metric 3 Value (0-100)',
                'required' => true,
            ],
            [
                'name'     => 'metric_four_label',
                'type'     => 'text',
                'label'    => 'Metric 4 Label',
                'required' => true,
            ],
            [
                'name'     => 'metric_four_value',
                'type'     => 'text',
                'label'    => 'Metric 4 Value (0-100)',
                'required' => true,
            ],
            [
                'name'     => 'accent',
                'type'     => 'select',
                'label'    => 'Accent Warna',
                'required' => true,
                'options'  => ['primary', 'secondary'],
            ],
        ],
    ],

];
