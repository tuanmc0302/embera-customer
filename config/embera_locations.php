<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shop location ordering
    |--------------------------------------------------------------------------
    |
    | Shop names contain area codes in the format "(MB-HN-CG)". The frontend
    | station list uses this config to keep locations from the same province
    | and district next to each other. HN is intentionally pinned first.
    |
    */

    'province_order' => [
        'HN',
        'BN',
        'HD',
        'HP',
        'NB',
    ],

    'provinces' => [
        'HN' => 'Hà Nội',
        'BN' => 'Bắc Ninh',
        'HD' => 'Hải Dương',
        'HP' => 'Hải Phòng',
        'NB' => 'Ninh Bình',
        'HCM' => 'Hồ Chí Minh',
        'SG' => 'Hồ Chí Minh',
        'DN' => 'Đà Nẵng',
    ],

    'district_order' => [
        'HN' => ['BD', 'CG', 'DD', 'HBT', 'HD', 'HK', 'NB', 'NTS', 'TH', 'TL', 'TX'],
        'BN' => ['KB', 'NX', 'TC', 'VC'],
        'HD' => ['TT'],
        'HP' => ['AD', 'HB', 'HSM', 'LC', 'NQ'],
        'NB' => ['KB'],
    ],

    'districts' => [
        'HN' => [
            'BD' => 'Ba Đình',
            'CG' => 'Cầu Giấy',
            'DD' => 'Đống Đa',
            'HBT' => 'Hai Bà Trưng',
            'HD' => 'Hà Đông',
            'HK' => 'Hoàn Kiếm',
            'NB' => 'Nội Bài',
            'NTS' => 'Ngã Tư Sở',
            'TH' => 'Tây Hồ',
            'TL' => 'Từ Liêm',
            'TX' => 'Thanh Xuân',
        ],
        'BN' => [
            'KB' => 'Kinh Bắc',
            'NX' => 'Ninh Xá',
            'TC' => 'Thị Cầu',
            'VC' => 'Võ Cường',
        ],
        'HD' => [
            'TT' => 'Thành phố Hải Dương',
        ],
        'HP' => [
            'AD' => 'An Dương',
            'HB' => 'Hồng Bàng',
            'HSM' => 'Hồ Sen Mới',
            'LC' => 'Lê Chân',
            'NQ' => 'Ngô Quyền',
        ],
        'NB' => [
            'KB' => 'Kim Bảng',
        ],
    ],
];
