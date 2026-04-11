<?php

return [
    'sections' => [
        [
            'title' => 'Nhận diện thương hiệu',
            'description' => 'Cấu hình logo và favicon dùng chung cho toàn bộ website.',
            'fields' => [
                [
                    'key' => 'site_logo',
                    'label' => 'Logo website',
                    'type' => 'image',
                    'default' => 'frontend/embera/assets/images/Embera-Logo-04.png',
                ],
                [
                    'key' => 'site_logo_footer',
                    'label' => 'Logo footer',
                    'type' => 'image',
                    'default' => 'frontend/embera/assets/images/logo1.png',
                ],
                [
                    'key' => 'site_favicon',
                    'label' => 'Favicon',
                    'type' => 'image',
                    'default' => 'frontend/embera/assets/images/Embera-Logo-04.png',
                ],
            ],
        ],
        [
            'title' => 'Mạng xã hội và liên kết nhanh',
            'description' => 'Cấu hình các liên kết dùng cho footer, iframe Facebook và nút nổi.',
            'fields' => [
                [
                    'key' => 'facebook_url',
                    'label' => 'Facebook',
                    'type' => 'url',
                    'default' => 'https://www.facebook.com/profile.php?id=61570510405979',
                ],
                [
                    'key' => 'messenger_url',
                    'label' => 'Messenger',
                    'type' => 'url',
                    'default' => 'https://m.me/',
                ],
                [
                    'key' => 'zalo_url',
                    'label' => 'Zalo',
                    'type' => 'url',
                    'default' => 'https://zalo.me/',
                ],
            ],
        ],
        [
            'title' => 'Thông tin liên hệ',
            'description' => 'Thông tin liên hệ hiển thị trong footer và các khối dùng chung.',
            'fields' => [
                [
                    'key' => 'company_address',
                    'label' => 'Địa chỉ',
                    'type' => 'textarea',
                    'default' => '166 Phạm Văn Đồng, phường Đông Ngạc, Hà Nội, Việt Nam',
                ],
                [
                    'key' => 'company_hotline',
                    'label' => 'Hotline',
                    'type' => 'phone',
                    'default' => '0982 262 004',
                ],
                [
                    'key' => 'company_email',
                    'label' => 'Email',
                    'type' => 'email',
                    'default' => 'info@embera.vn',
                ],
            ],
        ],
        [
            'title' => 'Google Analytics 4',
            'description' => 'Cấu hình kết nối Google Analytics để xem lưu lượng truy cập trong trang quản trị.',
            'fields' => [
                [
                    'key' => 'ga4_property_id',
                    'label' => 'GA4 Property ID',
                    'type' => 'text',
                    'default' => '',
                ],
                [
                    'key' => 'ga4_service_account_json',
                    'label' => 'Service Account JSON (toàn bộ nội dung)',
                    'type' => 'textarea',
                    'default' => '',
                ],
            ],
        ],
    ],
];
