<?php

namespace Database\Seeders;

use App\Models\FaqGroup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            FaqGroup::query()->delete();

            $partnerItems = [
                [
                    'question' => 'Câu 1: Làm thế nào để thuê pin sạc dự phòng từ Embera?',
                    'answer' => "Rất đơn giản! Bạn chỉ cần:\nBước 1: Mở app ngân hàng và quét mã thanh toán\nBước 2: Thanh toán cọc 240k và nhận pin\nBước 3: Sau khi sử dụng trả pin về khe trống tại trạm sạc gần nhất và nhận tiền cọc còn lại sau khi đã trừ phí thuê",
                ],
                [
                    'question' => 'Câu 2: Phí thuê pin sạc của Embera là bao nhiêu?',
                    'answer' => "Phí thuê pin sẽ được tính theo giờ và bạn chỉ cần thanh toán cho thời gian thực tế sử dụng. Thông tin chi tiết về giá sẽ được hiển thị trên ứng dụng hoặc trạm sạc tại thời điểm thuê. Cụ thể như sau:\n– Người dùng cọc 240.000 VNĐ cho mỗi lần thuê, không hạn chế số lần thuê và đặt cọc trên cùng một tài khoản.\n– Giá thuê là 10.000 VNĐ cho giờ mỗi giờ sử dụng. 52.000 VNĐ cho 24 giờ.\n– Đặc biệt, Embera không tính phí 5 phút sử dụng đầu tiên và người dùng có thể hủy dịch vụ trong vòng 5 phút đó.",
                ],
                [
                    'question' => 'Câu 3: Làm thế nào để trả pin sạc sau khi sử dụng?',
                    'answer' => 'Bạn có thể trả pin tại bất kỳ trạm sạc Embera nào gần nhất. Chỉ cần đưa pin vào khe sạc trống trên trạm, hệ thống sẽ tự động ghi nhận và kết thúc phiên thuê của bạn. Nếu bạn không trả pin đúng hạn, Embera sẽ tính phí trễ hạn dựa trên thời gian quá hạn. Nếu pin bị mất hoặc hỏng, bạn sẽ phải bồi thường theo chính sách của Embera. Thông tin về phí trễ hạn và bồi thường sẽ được thông báo chi tiết trên ứng dụng.',
                ],
                [
                    'question' => 'Câu 4: Tôi có thể trả pin ở trạm khác nơi đã thuê không?',
                    'answer' => 'Được! Bạn có thể trả pin tại bất kỳ trạm sạc Embera nào, không cần phải trả tại trạm thuê ban đầu. Hệ thống của Embera cho phép bạn trả lại pin tại tất cả các trạm trong hệ thống.',
                ],
                [
                    'question' => 'Câu 5: Embera hỗ trợ những loại cổng sạc nào?',
                    'answer' => 'Pin sạc của Embera hỗ trợ 2 cổng phổ biến nhất hiện nay là USB Type-C với công nghệ sạc 2 chiều lần đầu tiên được áp dụng tại Việt Nam (dành cho điện thoại Android, máy ảnh, GoPro, tai nghe không dây, tai nghe Bluetooth, thuốc lá điện tử,…) và Lightning (dành cho Iphone, Ipod, Ipad), phù hợp với hầu hết các thiết bị di động hiện nay.',
                ],
                [
                    'question' => 'Câu 6: Tôi có thể tự nạp lại năng lượng cho pin sạc hay không?',
                    'answer' => 'Đương nhiên rồi! Với công nghệ sạc USB Type-C 2 chiều, bạn hoàn toàn có thể nạp lại năng lượng cho pin sạc mà không cần sử dụng đến một dây sạc ngoài khác.',
                ],
                [
                    'question' => 'Câu 7: Làm thế nào để thanh toán?',
                    'answer' => 'Bạn có thể thanh toán qua các phương thức thanh toán qua các app ngân hàng, thẻ tín dụng, thẻ ghi nợ, hoặc trực tiếp qua ứng dụng Embera. Tất cả các giao dịch đều an toàn và bảo mật.',
                ],
                [
                    'question' => 'Câu 8: Liên hệ với Embera như thế nào nếu gặp sự cố?',
                    'answer' => "Nếu gặp bất kỳ vấn đề gì trong quá trình sử dụng dịch vụ, bạn có thể liên hệ với Embera qua:\nHotline: 0982 262 004\nEmail: Info@embera.vn\nĐội ngũ hỗ trợ của Embera luôn sẵn sàng giúp đỡ bạn 24/7.",
                ],
            ];

            $userItems = $partnerItems;
            $userItems[6]['answer'] = 'Bạn có thể thanh toán qua các phương thức thanh toán điện tử như thẻ tín dụng, thẻ ghi nợ, ví điện tử (Momo, ZaloPay,…) hoặc trực tiếp qua ứng dụng Embera. Tất cả các giao dịch đều an toàn và bảo mật.';

            $partnerItemsEn = [
                [
                    'question' => 'Question 1: How do customers rent a power bank from Embera?',
                    'answer' => "It’s very simple! You just need to follow these steps:\nStep 1: Open your banking app and scan the payment QR code.\nStep 2: Pay the deposit of 240,000 VND and take the power bank.\nStep 3: After use, return the power bank to any empty slot at the nearest charging station. You will receive the remaining deposit after rental fees are deducted.",
                ],
                [
                    'question' => 'Question 2: How much is the rental fee?',
                    'answer' => "The rental fee is calculated hourly, and you only pay for the actual time of use. Detailed pricing information will be displayed on the app or charging station at the time of rental. Specifically:\nUsers deposit 240,000 VND for each rental. There is no limit on the number of rentals or deposits on the same account.\nRental price is 10,000 VND per hour of usage.\n52,000 VND for 24 hours.\nEmbera does not charge for the first 5 minutes of usage, and users can cancel the rental within those 5 minutes.",
                ],
                [
                    'question' => 'Question 3: How do I return the power bank after use?',
                    'answer' => "You can return the power bank at any nearby Embera charging station. Simply insert the power bank into an empty slot, and the system will automatically record the return and end your rental session.\nIf you do not return the power bank on time, Embera will charge a late fee based on the overdue time. If the power bank is lost or damaged, compensation will be required according to Embera’s policy. Details about late fees and compensation will be displayed in the app.",
                ],
                [
                    'question' => 'Question 4: Can I return the power bank at a different station?',
                    'answer' => 'Yes! You can return the power bank at any Embera charging station. You do not need to return it to the original station where you rented it. Embera’s system allows returns at all stations in the network.',
                ],
                [
                    'question' => 'Question 5: What charging ports does Embera support?',
                    'answer' => "Embera power banks support the two most common charging ports today:\nUSB Type-C with two-way charging technology (for Android phones, cameras, GoPro, wireless earphones, Bluetooth devices, e-cigarettes, etc.)\nLightning (for iPhone, iPod, iPad)\nThese are compatible with most mobile devices today.",
                ],
                [
                    'question' => 'Question 6: Can I recharge the power bank myself?',
                    'answer' => 'Of course! With two-way USB Type-C charging technology, you can recharge the power bank without needing an additional charging cable.',
                ],
                [
                    'question' => 'Question 7: How do I make payment?',
                    'answer' => "You can pay via electronic payment methods such as:\nBank app\nCredit card\nDebit card\nOr directly via the Embera app\nAll transactions are safe and secure.",
                ],
                [
                    'question' => 'Question 8: How can I contact Embera if there is a problem?',
                    'answer' => "If you encounter any issues while using the service, you can contact Embera via:\nHotline: 0982 262 004\nEmail: Info@embera.vn\nEmbera’s support team is available 24/7 to assist you.",
                ],
            ];

            $userItemsEn = $partnerItemsEn;

            $this->createGroup('Đối với đối tác', 'vi', 1, $partnerItems);
            $this->createGroup('Đối với người dùng', 'vi', 2, $userItems);
            $this->createGroup('For Partners', 'en', 1, $partnerItemsEn);
            $this->createGroup('For Users', 'en', 2, $userItemsEn);
        });
    }

    /**
     * @param array<int, array{question: string, answer: string}> $items
     */
    private function createGroup(string $title, string $locale, int $sortOrder, array $items): void
    {
        $group = FaqGroup::query()->create([
            'locale' => $locale,
            'title' => $title,
            'sort_order' => $sortOrder,
        ]);

        foreach ($items as $index => $item) {
            $group->items()->create([
                'question' => $item['question'],
                'answer' => $item['answer'],
                'sort_order' => $index + 1,
            ]);
        }
    }
}
