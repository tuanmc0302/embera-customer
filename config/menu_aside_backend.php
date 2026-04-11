<?php

return [
    [
        'title' => 'Tổng quan',
        'route' => 'admin.dashboard',
        'icon' => 'home',
        'permission' => 'admin.dashboard.view',
    ],
    [
        'title' => 'Quản lý người dùng',
        'icon' => 'users',
        'children' => [
            [
                'title' => 'Danh sách người dùng',
                'route' => 'admin.users.index',
                'icon' => 'users',
                'permission' => 'admin.users.view',
            ],
            [
                'title' => 'Thêm mới người dùng',
                'route' => 'admin.users.create',
                'icon' => 'users',
                'permission' => 'admin.users.create',
            ],
            [
                'title' => 'Danh sách vai trò',
                'route' => 'admin.roles.index',
                'icon' => 'shield',
                'permission' => 'admin.roles.view',
            ],
            [
                'title' => 'Thêm mới vai trò',
                'route' => 'admin.roles.create',
                'icon' => 'shield',
                'permission' => 'admin.roles.create',
            ],
        ],
    ],
    [
        'title' => 'Quản lý nội dung',
        'icon' => 'seo',
        'children' => [
            [
                'title' => 'Danh sách bài viết',
                'route' => 'admin.news.index',
                'icon' => 'seo',
                'permission' => 'admin.news.view',
            ],
            [
                'title' => 'Thêm mới bài viết',
                'route' => 'admin.news.create',
                'icon' => 'seo',
                'permission' => 'admin.news.create',
            ],
            [
                'title' => 'Danh mục bài viết',
                'route' => 'admin.news-categories.index',
                'icon' => 'seo',
                'permission' => 'admin.news-categories.view',
            ],
            [
                'title' => 'Thêm danh mục bài viết',
                'route' => 'admin.news-categories.create',
                'icon' => 'seo',
                'permission' => 'admin.news-categories.create',
            ],
            [
                'title' => 'Guide thuê/trả pin',
                'route' => 'admin.guides.index',
                'icon' => 'seo',
                'permission' => 'admin.guides.view',
            ],
            [
                'title' => 'Thêm guide thuê/trả pin',
                'route' => 'admin.guides.create',
                'icon' => 'seo',
                'permission' => 'admin.guides.create',
            ],
            [
                'title' => 'Mẫu trạm sạc',
                'route' => 'admin.products.index',
                'icon' => 'seo',
                'permission' => 'admin.products.view',
            ],
            [
                'title' => 'Thêm mẫu trạm sạc',
                'route' => 'admin.products.create',
                'icon' => 'seo',
                'permission' => 'admin.products.create',
            ],
            [
                'title' => 'Cấu hình trang giới thiệu',
                'route' => 'admin.about.edit',
                'icon' => 'about',
                'permission' => 'admin.about.manage',
            ],
            [
                'title' => 'Widget trang chủ',
                'route' => 'admin.home-widgets.edit',
                'icon' => 'home',
                'permission' => 'admin.home-widgets.manage',
            ],
            [
                'title' => 'Cấu hình FAQ',
                'route' => 'admin.faq.index',
                'icon' => 'faq',
                'permission' => 'admin.faq.manage',
            ],
            [
                'title' => 'Cấu hình SEO',
                'route' => 'admin.seo.index',
                'icon' => 'seo',
                'permission' => 'admin.seo.manage',
            ],
            [
                'title' => 'Cấu hình chung',
                'route' => 'admin.settings.index',
                'icon' => 'settings',
                'permission' => 'admin.settings.manage',
            ],
        ],
    ],
    [
        'title' => 'Hệ thống',
        'icon' => 'settings',
        'children' => [
            [
                'title' => 'Danh sách điểm đặt máy',
                'route' => 'admin.shops.index',
                'icon' => 'map-pin',
                'permission' => 'admin.shops.view',
            ],
            [
                'title' => 'Thêm mới điểm đặt máy',
                'route' => 'admin.shops.create',
                'icon' => 'map-pin',
                'permission' => 'admin.shops.create',
            ],
            [
                'title' => 'Google 2FA',
                'route' => 'admin.two-factor.settings',
                'icon' => 'shield',
            ],
            [
                'title' => 'Lưu lượng traffic',
                'route' => 'admin.traffic.index',
                'icon' => 'chart',
                'permission' => 'admin.traffic.view',
            ],
        ],
    ],
];
