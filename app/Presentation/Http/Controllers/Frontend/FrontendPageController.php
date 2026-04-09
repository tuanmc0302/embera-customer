<?php

namespace App\Presentation\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class FrontendPageController extends Controller
{
    public function about(): View
    {
        return view('frontend.pages.about', [
            'hero' => [
                'title' => 'Về Embera',
                'image' => asset('frontend/embera/assets/images/Rectangle11.png'),
                'excerpt' => 'Embera phát triển hệ sinh thái pin thuê và trạm sạc để phục vụ nhịp sống di động, nhanh và linh hoạt hơn cho người dùng đô thị.',
            ],
            'aboutSections' => [
                [
                    'name' => 'Tầm nhìn',
                    'content' => 'Xây dựng mạng lưới năng lượng di động phủ rộng, dễ tiếp cận và đủ tin cậy để người dùng có thể di chuyển cả ngày mà không bị gián đoạn.',
                ],
                [
                    'name' => 'Sứ mệnh',
                    'content' => 'Mang đến giải pháp pin thuê thông minh, thao tác nhanh, chi phí hợp lý và thân thiện hơn với thói quen sử dụng thiết bị di động hiện đại.',
                ],
                [
                    'name' => 'Giá trị cốt lõi',
                    'values' => [
                        [
                            'title' => 'Tiện lợi',
                            'description' => 'Nhận pin nhanh, đổi pin linh hoạt và truy cập hệ thống trạm sạc ở nhiều điểm chạm khác nhau.',
                        ],
                        [
                            'title' => 'Ổn định',
                            'description' => 'Thiết bị và trạm sạc được thiết kế nhất quán để đảm bảo trải nghiệm sử dụng xuyên suốt.',
                        ],
                        [
                            'title' => 'Mở rộng',
                            'description' => 'Hệ thống dễ dàng nhân rộng cho cửa hàng, đối tác và nhiều nhóm nhu cầu vận hành khác nhau.',
                        ],
                    ],
                ],
            ],
        ]);
    }

    public function faqs(): View
    {
        return view('frontend.pages.faqs', [
            'hero' => [
                'title' => 'Câu hỏi thường gặp',
                'image' => asset('frontend/embera/assets/images/Banner-Web-background.png'),
            ],
            'faqGroups' => [
                [
                    'title' => 'Sử dụng dịch vụ',
                    'items' => [
                        ['question' => 'Làm sao để bắt đầu thuê pin?', 'answer' => 'Tải ứng dụng Embera, đăng ký tài khoản, chọn gói phù hợp và đến trạm gần nhất để nhận pin.'],
                        ['question' => 'Tôi có thể đổi pin ở đâu?', 'answer' => 'Bạn có thể đổi pin tại bất kỳ trạm nào thuộc hệ thống Embera đang hoạt động.'],
                    ],
                ],
                [
                    'title' => 'Thanh toán và hoàn trả',
                    'items' => [
                        ['question' => 'Có cần đặt cọc không?', 'answer' => 'Tùy từng gói dịch vụ và chính sách tại thời điểm đăng ký, hệ thống có thể yêu cầu đặt cọc hoặc xác thực thanh toán.'],
                        ['question' => 'Nếu trả pin muộn thì sao?', 'answer' => 'Hệ thống sẽ ghi nhận theo chính sách gói thuê và tính phí phát sinh nếu có.'],
                    ],
                ],
            ],
        ]);
    }

    public function network(): View
    {
        return view('frontend.pages.network', [
            'hero' => [
                'title' => 'Mạng lưới trạm sạc',
                'image' => asset('frontend/embera/assets/images/Banner-Web.png'),
            ],
        ]);
    }

    public function news(): View
    {
        return view('frontend.pages.news', [
            'hero' => [
                'title' => 'Tin tức',
                'image' => asset('frontend/embera/assets/images/photo.jpg'),
            ],
            'articles' => [
                ['title' => 'Embera mở rộng hệ thống trạm sạc tại khu vực trung tâm', 'image' => asset('frontend/embera/assets/images/slider1.jpeg'), 'href' => '#'],
                ['title' => 'Pin thuê thông minh và hành vi tiêu dùng mới của người dùng đô thị', 'image' => asset('frontend/embera/assets/images/slider2.jpeg'), 'href' => '#'],
                ['title' => 'Cách Embera xây dựng trải nghiệm đổi pin nhanh trong vài phút', 'image' => asset('frontend/embera/assets/images/slider3.jpeg'), 'href' => '#'],
                ['title' => 'Đối tác bán lẻ và cơ hội khai thác lưu lượng khách từ trạm sạc', 'image' => asset('frontend/embera/assets/images/slider4.jpeg'), 'href' => '#'],
                ['title' => 'Mô hình pin thuê giúp tối ưu vận hành tại các điểm dịch vụ', 'image' => asset('frontend/embera/assets/images/slider5.jpeg'), 'href' => '#'],
                ['title' => 'Giải pháp năng lượng di động cho hệ sinh thái bán lẻ hiện đại', 'image' => asset('frontend/embera/assets/images/dark.jpg'), 'href' => '#'],
            ],
        ]);
    }

    public function partner(): View
    {
        return view('frontend.pages.partner', [
            'hero' => [
                'title' => 'Đối tác',
                'image' => asset('frontend/embera/assets/images/Group_23.webp'),
            ],
            'intro' => 'Embera tạo ra mô hình hợp tác linh hoạt cho cửa hàng, điểm bán lẻ, địa điểm dịch vụ và các đơn vị muốn gia tăng giá trị trải nghiệm cho khách hàng cuối.',
            'benefitsTitle' => 'Lợi ích hợp tác cùng Embera',
            'benefits' => [
                ['title' => 'Tăng lưu lượng khách', 'description' => 'Trạm sạc giúp tạo thêm điểm dừng chân và tăng khả năng khách quay lại.'],
                ['title' => 'Nâng cấp trải nghiệm', 'description' => 'Khách hàng có thêm tiện ích thực tế ngay tại điểm bán hoặc địa điểm dịch vụ.'],
                ['title' => 'Dễ triển khai', 'description' => 'Mô hình trạm sạc gọn, đa kích thước và phù hợp với nhiều không gian khác nhau.'],
            ],
            'openLetterImage' => asset('frontend/embera/assets/images/photo.jpg'),
        ]);
    }

    public function product(): View
    {
        return view('frontend.pages.product', [
            'hero' => [
                'background' => asset('frontend/embera/assets/images/banner-bg.png'),
                'pinImage' => asset('frontend/embera/assets/images/Pin3DFinal.png'),
                'catImage' => asset('frontend/embera/assets/images/Clippathgroup.png'),
            ],
            'stationDesigns' => $this->stationDesigns(),
        ]);
    }

    public function service(): View
    {
        return view('frontend.pages.service', [
            'hero' => [
                'title' => 'Embera mang tới giải pháp năng lượng di động cho cuộc sống hiện đại của thế hệ Phono Sapiens',
                'background' => asset('frontend/embera/assets/images/banner-bg.png'),
                'pinImage' => asset('frontend/embera/assets/images/pin.png'),
            ],
            'cards' => [
                asset('frontend/embera/assets/images/meo-1.png'),
                asset('frontend/embera/assets/images/meo-2.png'),
            ],
        ]);
    }

    public function support(): View
    {
        return view('frontend.pages.support', [
            'hero' => [
                'title' => 'Support (Hỗ trợ khách hàng)',
                'image' => asset('frontend/embera/assets/images/light.jpg'),
            ],
            'supports' => [
                [
                    'title' => 'Zalo Support',
                    'href' => 'https://zalo.me/1248035524093079044',
                    'image' => asset('frontend/embera/assets/images/social/icons8-zalo-480.png'),
                ],
                [
                    'title' => 'WhatsApp Support',
                    'href' => 'https://wa.me/84982262004',
                    'image' => asset('frontend/embera/assets/images/social/icons8-whatsapp-100.png'),
                ],
            ],
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function stationDesigns(): array
    {
        return [
            [
                'image' => asset('frontend/embera/assets/images/8-PIN.png'),
                'title' => 'Trạm để bàn dạng liền',
                'subtitle' => '(8 cổng sạc)',
                'specs' => [
                    'Kích thước' => '210 x 210 x 255 mm',
                    'Số lượng ngăn' => '8 - 12 - 16 ngăn',
                    'Công suất tiêu thụ' => '6.3 Kwh/tháng',
                ],
            ],
            [
                'image' => asset('frontend/embera/assets/images/16-PIN.png'),
                'title' => 'Trạm để bàn dạng xếp chồng',
                'subtitle' => '(16 cổng sạc)',
                'specs' => [
                    'Kích thước' => '210 x 210 x 451 mm',
                    'Số lượng ngăn' => '8 - 12 - 16 ngăn',
                    'Công suất tiêu thụ' => '7.1 Kwh/tháng',
                ],
            ],
            [
                'image' => asset('frontend/embera/assets/images/32-PIN.png'),
                'title' => 'Trạm quảng cáo dạng đứng',
                'subtitle' => '(32 cổng sạc)',
                'specs' => [
                    'Kích thước' => '1844 x 579 x 370 mm',
                    'Số lượng ngăn' => '32 ngăn',
                    'Công suất tiêu thụ' => '39.6 Kwh/tháng',
                ],
            ],
        ];
    }
}
