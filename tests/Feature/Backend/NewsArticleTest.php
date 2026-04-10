<?php

namespace Tests\Feature\Backend;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsArticleTest extends TestCase
{
    use RefreshDatabase;

    public function test_authorized_editor_can_create_news_article_with_seo(): void
    {
        $admin = User::factory()->create(['username' => 'newseditor']);
        $role = $this->createRoleWithPermissions('news_editor', 'News Editor', [
            'admin.news.view' => 'View news articles',
            'admin.news.create' => 'Create news articles',
            'admin.news.edit' => 'Edit news articles',
        ]);

        $admin->roles()->attach($role);

        $this->actingAs($admin)
            ->withSession(['admin_two_factor_passed' => true])
            ->post('/admin/news', [
                'locale' => 'vi',
                'title' => 'Bai viet moi',
                'slug' => 'bai-viet-moi',
                'excerpt' => 'Mo ta ngan',
                'thumbnail' => 'https://example.com/thumb.jpg',
                'content' => '<p>Noi dung bai viet</p>',
                'is_published' => '1',
                'published_at' => now()->format('Y-m-d\TH:i'),
                'meta_title' => 'SEO title',
                'meta_description' => 'SEO description',
                'meta_keywords' => 'pin sac, embera',
                'og_title' => 'OG title',
                'og_description' => 'OG description',
                'og_image' => 'https://example.com/og.jpg',
                'canonical_url' => 'https://example.com/bai-viet-moi',
                'robots' => 'index,follow',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('news_articles', [
            'locale' => 'vi',
            'title' => 'Bai viet moi',
            'slug' => 'bai-viet-moi',
            'meta_title' => 'SEO title',
            'canonical_url' => 'https://example.com/bai-viet-moi',
        ]);
    }

    public function test_published_article_is_visible_on_frontend_listing_and_detail(): void
    {
        \App\Models\NewsArticle::query()->create([
            'locale' => 'vi',
            'title' => 'Tin tuc su kien',
            'slug' => 'tin-tuc-su-kien',
            'excerpt' => 'Tom tat bai viet',
            'content' => '<p>Noi dung chi tiet</p>',
            'is_published' => true,
            'published_at' => now()->subHour(),
            'meta_title' => 'Meta title article',
            'meta_description' => 'Meta description article',
            'robots' => 'index,follow',
        ]);

        $this->get('/tin-tuc')
            ->assertOk()
            ->assertSee('Tin tuc su kien');

        $this->get('/tin-tuc/tin-tuc-su-kien')
            ->assertOk()
            ->assertSee('Tin tuc su kien')
            ->assertSee('Tom tat bai viet')
            ->assertSee('Noi dung chi tiet', false);
    }

    private function createRoleWithPermissions(string $name, string $title, array $permissions): Role
    {
        $role = Role::query()->create([
            'name' => $name,
            'title' => $title,
        ]);

        foreach ($permissions as $permissionName => $permissionTitle) {
            $permission = Permission::query()->create([
                'name' => $permissionName,
                'title' => $permissionTitle,
            ]);

            $role->permissions()->attach($permission);
        }

        return $role;
    }
}
