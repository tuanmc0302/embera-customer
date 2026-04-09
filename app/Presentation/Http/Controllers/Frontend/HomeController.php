<?php

namespace App\Presentation\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('frontend.home', [
            'rentalSteps' => [
                [
                    'image' => asset('frontend/embera/assets/images/Mockup-Web/Mock2.jpg'),
                    'title' => 'Download app and sign up',
                    'description' => "Step 1: Scan the QR code with Camera/ Zalo app\nStep 2: Log in to continue\nStep 3: Enter the OTP\nStep 4: Choose a payment method",
                ],
                [
                    'image' => asset('frontend/embera/assets/images/Mockup-Web/Mock3.jpg'),
                    'title' => 'Scan the QR code to pay and take the power bank',
                    'description' => "Step 5: Get the QR code for payment\nStep 6: Scan the QR code on machine\nStep 7: Take the power bank",
                ],
                [
                    'image' => asset('frontend/embera/assets/images/Mockup-Web/Mock1.jpg'),
                    'title' => 'Return the power bank',
                    'description' => "Step 8: Open the app\nStep 9: Choose the station to return\nStep 10: Put the power bank into an empty slot",
                ],
            ],
            'stationDesigns' => [
                [
                    'image' => asset('frontend/embera/assets/images/8-PIN.png'),
                    'title' => 'Trạm để bàn dạng liền',
                    'subtitle' => '8 cổng sạc',
                    'specs' => [
                        'Kích thước' => '210 x 210 x 255 mm',
                        'Số lượng ngăn' => '8 - 12 - 16 ngăn',
                        'Công suất tiêu thụ' => '6.3 Kwh/tháng',
                    ],
                ],
                [
                    'image' => asset('frontend/embera/assets/images/16-PIN.png'),
                    'title' => 'Trạm để bàn dạng xếp chồng',
                    'subtitle' => '16 cổng sạc',
                    'specs' => [
                        'Kích thước' => '210 x 210 x 451 mm',
                        'Số lượng ngăn' => '8 - 12 - 16 ngăn',
                        'Công suất tiêu thụ' => '7.1 Kwh/tháng',
                    ],
                ],
                [
                    'image' => asset('frontend/embera/assets/images/32-PIN.png'),
                    'title' => 'Trạm quảng cáo dạng đứng',
                    'subtitle' => '32 cổng sạc',
                    'specs' => [
                        'Kích thước' => '1844 x 579 x 370 mm',
                        'Số lượng ngăn' => '32 ngăn',
                        'Công suất tiêu thụ' => '39.6 Kwh/tháng',
                    ],
                ],
            ],
        ]);
    }
}
