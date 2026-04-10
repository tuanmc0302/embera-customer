<?php

return [
    [
        'title' => 'Tổng quan',
        'route' => 'admin.dashboard',
        'icon' => 'home',
        'permission' => 'admin.dashboard.view',
    ],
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
        'title' => 'Danh sách bài viết',
        'route' => 'admin.news.index',
        'icon' => 'seo',
        'permission' => 'admin.news.view',
    ],
    [
        'title' => 'Danh mục bài viết',
        'route' => 'admin.news-categories.index',
        'icon' => 'seo',
        'permission' => 'admin.news-categories.view',
    ],
    [
        'title' => 'Thêm mới danh mục',
        'route' => 'admin.news-categories.create',
        'icon' => 'seo',
        'permission' => 'admin.news-categories.create',
    ],
    [
        'title' => 'Thêm mới bài viết',
        'route' => 'admin.news.create',
        'icon' => 'seo',
        'permission' => 'admin.news.create',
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
    [
        'title' => 'Google 2FA',
        'route' => 'admin.two-factor.settings',
        'icon' => 'shield',
    ],
    [
        'title' => 'Cấu hình SEO',
        'route' => 'admin.seo.index',
        'icon' => 'seo',
        'permission' => 'admin.seo.manage',
    ],
    [
        'title' => 'Cáº¥u hÃ¬nh chung',
        'route' => 'admin.settings.index',
        'icon' => 'settings',
        'permission' => 'admin.settings.manage',
    ],
];
