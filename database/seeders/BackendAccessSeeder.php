<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class BackendAccessSeeder extends Seeder
{
    public function run(): void
    {
        $permissionMap = [
            'admin.dashboard.view' => 'Xem bảng điều khiển',
            'admin.users.view' => 'Xem danh sách người dùng',
            'admin.users.create' => 'Tạo mới người dùng',
            'admin.users.edit' => 'Cập nhật người dùng',
            'admin.users.delete' => 'Xóa người dùng',
            'admin.shops.view' => 'Xem danh sách điểm đặt máy',
            'admin.shops.create' => 'Tạo mới điểm đặt máy',
            'admin.shops.edit' => 'Cập nhật điểm đặt máy',
            'admin.shops.delete' => 'Xóa điểm đặt máy',
            'admin.news.view' => 'Xem danh sách bài viết',
            'admin.news.create' => 'Tạo mới bài viết',
            'admin.news.edit' => 'Cập nhật bài viết',
            'admin.news.delete' => 'Xóa bài viết',
            'admin.news-categories.view' => 'Xem danh mục bài viết',
            'admin.news-categories.create' => 'Tạo mới danh mục bài viết',
            'admin.news-categories.edit' => 'Cập nhật danh mục bài viết',
            'admin.news-categories.delete' => 'Xóa danh mục bài viết',
            'admin.about.manage' => 'Quản lý trang giới thiệu',
            'admin.home-widgets.manage' => 'Quản lý widget trang chủ',
            'admin.faq.manage' => 'Quản lý FAQ',
            'admin.roles.view' => 'Xem vai trò và quyền',
            'admin.roles.create' => 'Tạo mới vai trò và gán quyền',
            'admin.roles.delete' => 'Xóa vai trò',
            'admin.security.manage' => 'Quản lý Google 2FA',
            'admin.seo.manage' => 'Quản lý cấu hình SEO',
            'admin.settings.manage' => 'Quản lý cấu hình chung',
            'admin.traffic.view' => 'Xem lưu lượng truy cập',
            'admin.guides.view' => 'Xem danh sách guide thuê trả pin',
            'admin.guides.create' => 'Tạo mới guide thuê trả pin',
            'admin.guides.edit' => 'Cập nhật guide thuê trả pin',
            'admin.guides.delete' => 'Xóa guide thuê trả pin',
            'admin.products.view' => 'Xem danh sách mẫu trạm sạc',
            'admin.products.create' => 'Tạo mới mẫu trạm sạc',
            'admin.products.edit' => 'Cập nhật mẫu trạm sạc',
            'admin.products.delete' => 'Xóa mẫu trạm sạc',
        ];

        $permissions = collect($permissionMap)->map(function (string $title, string $name) {
            return Permission::query()->updateOrCreate(
                ['name' => $name],
                ['title' => $title],
            );
        });

        $superAdmin = Role::query()->updateOrCreate(
            ['name' => 'super_admin'],
            ['title' => 'Quản trị hệ thống'],
        );

        $adminRole = Role::query()->updateOrCreate(
            ['name' => 'admin'],
            ['title' => 'Admin'],
        );

        $seoRole = Role::query()->updateOrCreate(
            ['name' => 'seo'],
            ['title' => 'SEO'],
        );

        $superAdmin->permissions()->sync($permissions->pluck('id')->all());
        $adminRole->permissions()->sync($permissions->pluck('id')->all());

        $seoPermissions = $permissions
            ->whereIn('name', [
                'admin.dashboard.view',
                'admin.traffic.view',
                'admin.seo.manage',
                'admin.settings.manage',
                'admin.faq.manage',
                'admin.about.manage',
                'admin.home-widgets.manage',
                'admin.news.view',
                'admin.news.create',
                'admin.news.edit',
                'admin.news-categories.view',
                'admin.news-categories.create',
                'admin.news-categories.edit',
                'admin.guides.view',
                'admin.guides.create',
                'admin.guides.edit',
                'admin.products.view',
                'admin.products.create',
                'admin.products.edit',
            ])
            ->pluck('id')
            ->all();

        $seoRole->permissions()->sync($seoPermissions);

        $user = User::query()->where('username', 'sondev03')->first();

        if ($user) {
            $user->roles()->syncWithoutDetaching([$superAdmin->id]);
        }
    }
}
