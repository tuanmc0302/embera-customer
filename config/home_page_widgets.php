<?php

return [
    'widgets' => [
        'hero' => [
            'label' => 'Video đầu trang',
            'supports_title' => false,
            'default_sort_order' => 1,
        ],
        'rental_steps' => [
            'label' => 'Cách thuê pin',
            'supports_title' => true,
            'title_key' => 'frontend.home.rental_steps_title',
            'default_sort_order' => 2,
        ],
        'station_designs' => [
            'label' => 'Thiết kế trạm sạc',
            'supports_title' => true,
            'title_key' => 'frontend.home.station_designs_title',
            'default_sort_order' => 3,
        ],
        'network' => [
            'label' => 'Danh sách trạm sạc',
            'supports_title' => true,
            'title_key' => 'frontend.home.network.title',
            'default_sort_order' => 4,
        ],
        'contact' => [
            'label' => 'Liên hệ hợp tác',
            'supports_title' => true,
            'title_key' => 'frontend.home.contact.title',
            'default_sort_order' => 5,
        ],
    ],
];
