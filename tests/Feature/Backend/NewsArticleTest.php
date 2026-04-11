<?php

namespace Tests\Feature\Backend;

use App\Models\Permission;
use App\Models\NewsCategory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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
                'slug' => '',
                'excerpt' => 'Mo ta ngan',
                'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 1200, 630),
                'content' => '<p>Noi dung bai viet</p>',
                'status' => '1',
                'display_status' => '1',
                'sort_order' => '5',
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
            'author_name' => $admin->full_name,
            'slug' => 'bai-viet-moi',
            'status' => 1,
            'display_status' => 1,
            'sort_order' => 5,
            'meta_title' => 'SEO title',
            'canonical_url' => 'https://example.com/bai-viet-moi',
        ]);

        $article = \App\Models\NewsArticle::query()->where('slug', 'bai-viet-moi')->first();

        $this->assertNotNull($article);
        $this->assertNotNull($article->thumbnail);
        $this->assertStringContainsString('/storage/news/thumbnails/', $article->thumbnail);
        $this->assertStringContainsString('bai-viet-moi', $article->thumbnail);
    }

    public function test_published_article_is_visible_on_frontend_listing_and_detail(): void
    {
        \App\Models\NewsArticle::query()->create([
            'locale' => 'vi',
            'title' => 'Tin tuc su kien',
            'author_name' => 'Embera',
            'slug' => 'tin-tuc-su-kien',
            'excerpt' => 'Tom tat bai viet',
            'content' => '<p>Noi dung chi tiet</p>',
            'status' => true,
            'display_status' => true,
            'sort_order' => 1,
            'meta_title' => 'Meta title article',
            'meta_description' => 'Meta description article',
            'robots' => 'index,follow',
        ]);

        $this->get('/tin-tuc')
            ->assertOk()
            ->assertSee('Tin tuc su kien')
            ->assertSee('Embera');

        $this->get('/tin-tuc/tin-tuc-su-kien')
            ->assertOk()
            ->assertSee('Tin tuc su kien')
            ->assertSee('Tom tat bai viet')
            ->assertSee('Noi dung chi tiet', false);
    }

    public function test_detail_page_shows_related_articles_from_same_category(): void
    {
        $category = NewsCategory::query()->create([
            'locale' => 'vi',
            'name' => 'Su kien',
            'slug' => 'su-kien',
            'status' => true,
        ]);

        \App\Models\NewsArticle::query()->create([
            'locale' => 'vi',
            'title' => 'Bai viet chinh',
            'author_name' => 'Embera',
            'category_id' => $category->id,
            'slug' => 'bai-viet-chinh',
            'content' => '<h2>Phan 1</h2><p>Noi dung</p>',
            'status' => true,
            'display_status' => true,
            'sort_order' => 1,
        ]);

        \App\Models\NewsArticle::query()->create([
            'locale' => 'vi',
            'title' => 'Bai viet lien quan',
            'author_name' => 'Embera',
            'category_id' => $category->id,
            'slug' => 'bai-viet-lien-quan',
            'content' => '<p>Noi dung lien quan</p>',
            'status' => true,
            'display_status' => true,
            'sort_order' => 2,
        ]);

        \App\Models\NewsArticle::query()->create([
            'locale' => 'vi',
            'title' => 'Bai viet khac danh muc',
            'author_name' => 'Embera',
            'slug' => 'bai-viet-khac-danh-muc',
            'content' => '<p>Noi dung khac</p>',
            'status' => true,
            'display_status' => true,
            'sort_order' => 3,
        ]);

        $this->get('/tin-tuc/bai-viet-chinh')
            ->assertOk()
            ->assertSee('Bai viet lien quan')
            ->assertDontSee('Bai viet khac danh muc');

        while (ob_get_level() > 0) {
            ob_end_clean();
        }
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
