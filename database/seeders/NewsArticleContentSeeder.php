<?php

namespace Database\Seeders;

use App\Models\NewsArticle;
use App\Models\NewsCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NewsArticleContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            NewsArticle::query()->delete();
            NewsCategory::query()->delete();

            $categories = [
                'gioi-thieu' => NewsCategory::query()->create([
                    'locale' => 'vi',
                    'name' => 'Về chúng tôi',
                    'slug' => 'gioi-thieu',
                    'description' => 'Tin tức, sự kiện và thông tin giới thiệu về Embera.',
                    'sort_order' => 1,
                    'status' => true,
                ]),
                'huong-dan' => NewsCategory::query()->create([
                    'locale' => 'vi',
                    'name' => 'Hướng dẫn',
                    'slug' => 'huong-dan',
                    'description' => 'Hướng dẫn sử dụng dịch vụ, chính sách và giải đáp câu hỏi thường gặp.',
                    'sort_order' => 2,
                    'status' => true,
                ]),
            ];

            $titles = [
                'Sạc dự phòng – Nặng tay, nhẹ pin? Embera giải quyết mọi nỗi lo cho bạn',
                'EMBERA MANG TRẠM NĂNG LƯỢNG “TIẾP SỨC” HỘI CHỢ MÙA THU 2025',
                'Hướng dẫn sử dụng tính năng “Thuê pin một bước” của Embera – Nhanh nhất thị trường',
                'Embera công bố chương trình sạc pin dự phòng miễn phí tại bệnh viện & đại học công lập',
                'Chính sách Cộng Tác Viên Embera 2025',
                'QUÁN CAFÉ TĂNG TRẢI NGHIỆM KHÁCH HÀNG NHỜ ĐẶT TRẠM SẠC EMBERA',
                'Giải đáp toàn bộ câu hỏi về tính năng “Thuê pin một bước” của Embera',
            ];

            foreach ($titles as $index => $title) {
                $categoryKey = $this->detectCategoryKey($title);
                $slug = $this->uniqueSlug($title);

                NewsArticle::query()->create([
                    'locale' => 'vi',
                    'title' => $title,
                    'author_name' => 'Embera',
                    'category_id' => $categories[$categoryKey]->id,
                    'slug' => $slug,
                    'excerpt' => $this->makeExcerpt($title),
                    'content' => $this->makeContent($title),
                    'status' => true,
                    'display_status' => true,
                    'sort_order' => $index + 1,
                    'meta_title' => $title.' - Embera',
                    'meta_description' => $this->makeExcerpt($title),
                    'meta_keywords' => $categories[$categoryKey]->name.', Embera, pin sạc dự phòng, trạm sạc',
                    'og_title' => $title,
                    'og_description' => $this->makeExcerpt($title),
                    'canonical_url' => null,
                    'robots' => 'index,follow',
                ]);
            }
        });
    }

    private function detectCategoryKey(string $title): string
    {
        $normalized = Str::lower(Str::ascii($title));

        if (
            str_contains($normalized, 'huong dan')
            || str_contains($normalized, 'giai dap')
            || str_contains($normalized, 'chinh sach')
        ) {
            return 'huong-dan';
        }

        return 'gioi-thieu';
    }

    private function uniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'bai-viet';
        $slug = $baseSlug;
        $suffix = 1;

        while (NewsArticle::query()->where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    private function makeExcerpt(string $title): string
    {
        return 'Cập nhật thông tin mới nhất từ Embera: '.$title.'.';
    }

    private function makeContent(string $title): string
    {
        return '<p>Nội dung bài viết đang được Embera cập nhật.</p>'
            .'<p>Tiêu đề bài viết: <strong>'.e($title).'</strong></p>';
    }
}
