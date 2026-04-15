<?php

namespace Database\Seeders;

use App\Models\AboutPageSetting;
use Illuminate\Database\Seeder;

class AboutPageContentSeeder extends Seeder
{
    public function run(): void
    {
        AboutPageSetting::query()->updateOrCreate(
            ['locale' => 'vi'],
            [
                'hero_title' => 'Về Embera',
                'hero_excerpt' => 'Embera phát triển hệ sinh thái pin thuê và trạm sạc để phục vụ nhịp sống di động, nhanh và linh hoạt hơn cho người dùng đô thị.',
                'sections_json' => [
                    [
                        'name' => 'Về Embera',
                        'content' => <<<'HTML'
<p>Trong những năm qua, khi đi qua các quốc gia có nền kinh tế phát triển, từ những con phố nhộn nhịp ở Thượng Hải đến các trung tâm công nghệ tại Tokyo, chúng tôi nhận ra một nhu cầu thiết yếu đang thay đổi hoàn toàn hành vi của người tiêu dùng: Nhu cầu về năng lượng di động. Những chiếc pin sạc dự phòng cho thuê đã xuất hiện khắp nơi, từ sân bay, nhà ga đến các trung tâm thương mại, trở thành một phần không thể thiếu trong đời sống hiện đại.</p>
<p>Câu chuyện bắt đầu từ sự ngạc nhiên về cách các quốc gia khác đã biến một nhu cầu nhỏ bé trở thành một ngành công nghiệp lớn, phục vụ hàng triệu người mỗi ngày này đã giúp chúng tôi nhận thấy tiềm năng lớn để phát triển một dịch vụ tương tự khi trở về Việt Nam. Cùng với xu hướng toàn cầu, Việt Nam cũng đang chứng kiến sự gia tăng nhanh chóng trong mức độ sử dụng thiết bị công nghệ. Tại các thành phố lớn, từ Bắc chí Nam, nhu cầu về các giải pháp tiện lợi như sạc dự phòng cho thuê đang trở nên cấp thiết hơn bao giờ hết. Việt Nam không chỉ theo kịp mà còn đang phát triển mạnh mẽ trong việc đáp ứng nhu cầu này, hòa nhập vào dòng chảy chung của công nghệ di động toàn cầu.</p>
<p>Và đó là lý do Embera – thương hiệu cung cấp dịch vụ cho thuê sạc pin dự phòng đã chính thức “hạ cánh” tại Mảnh đất hình chữ S. Với quy mô lớn, mô hình dịch vụ hiện đại và tiện lợi, Embera không chỉ giúp người dùng duy trì kết nối và sự tiện nghi trong mọi hoạt động khi ra ngoài, mà hơn hết, Embera còn chính là bước đà vững chãi cho khách hàng để tiếp tục hành trình khám phá và chinh phục những giá trị tốt hơn trong cuộc sống. Với Embera, mỗi khách hàng không chỉ đơn giản là tìm kiếm một nguồn năng lượng di động, mà còn là trải nghiệm một phong cách sống hiện đại, cấp tiến nhưng vẫn gắn kết với văn hóa và bản sắc Việt Nam.</p>
<p>Chúng tôi tin rằng, với Embera, người dùng sẽ không chỉ tìm thấy sự tiện ích trong những lúc cần kíp, mà còn luôn được sống trong những xúc cảm mạnh mẽ về tinh yêu đất nước, niềm kiêu hãnh dân tộc mãnh liệt. Đó chính là tinh thần hội nhập nhưng không đánh mất bản sắc mà Embera muốn truyền tải – một thương hiệu Việt Nam nhưng luôn sẵn sàng để hòa mình vào dòng chảy toàn cầu.</p>
<p><strong>Hãy cùng Embera lan tỏa nguồn năng lượng và câu chuyện của chúng tôi đến mọi miền đất nước!</strong></p>
HTML,
                    ],
                    [
                        'name' => 'Sứ mệnh',
                        'content' => '<p>Embera cam kết mang đến nguồn năng lượng di động vượt trội, giúp thế hệ “Phono Sapiens” kết nối không ngừng nghỉ trong hành trình khám phá thế giới hiện đại. Embera không chỉ đơn thuần cung cấp giải pháp sạc pin dự phòng, mà còn thổi bùng niềm tự hào Việt Nam, lan tỏa giá trị bản sắc văn hóa trong dòng chảy hội nhập toàn cầu, đồng hành cùng bạn trên mỗi bước đường chinh phục những đỉnh cao mới.</p>',
                    ],
                    [
                        'name' => 'Tầm nhìn',
                        'content' => '<p>Vươn lên trở thành thương hiệu dẫn đầu trong lĩnh vực cung cấp giải pháp năng lượng di động tại Việt Nam và bắt kịp xu hướng năng lượng của dòng chảy quốc tế.</p>',
                    ],
                    [
                        'name' => 'Giá trị cốt lõi',
                        'values' => [
                            ['title' => 'Giá trị kết nối tới cộng đồng', 'description' => 'Không chỉ cung cấp dịch vụ cho thuê sạc pin, Embera còn là chính là câu nối giữa bạn và gia đình, cộng đồng. Bởi lẽ, trên chặng đường phát triển, chúng tôi luôn muốn tạo ra một trải nghiệm mà người dùng không chỉ đơn thuần là sử dụng dịch vụ mà còn được sống trong một cộng đồng chung, nơi cùng nhau kết nối và chia sẻ những giá trị, khoảnh khắc theo cách trọn vẹn nhất.'],
                            ['title' => 'Bền vững và trách nhiệm', 'description' => 'Embera cam kết hướng tới mục tiêu phát triển bền vững, bảo vệ môi trường và đóng góp tích cực vào cộng đồng thông qua việc áp dụng các công nghệ thân thiên thiện với môi trường, có khả năng tái chế.'],
                            ['title' => 'Tự hào văn hóa và thương hiệu Việt', 'description' => 'Embera tích hợp các yếu tố văn hóa truyền thống Việt Nam trong ấn phẩm thiết kế sản phẩm đến thông điệp thắp sáng niềm tự tôn dân tộc kiêu hãnh, sẵn sàng trở thành điểm tựa để bạn vững bước trở thành công dân toàn cầu thành công, tinh tú.'],
                        ],
                    ],
                    [
                        'name' => 'Điều khoản sử dụng',
                        'content' => <<<'HTML'
<p>Chào mừng bạn đến với Embera! Trước khi sử dụng dịch vụ và truy cập vào trang web của chúng tôi, vui lòng đọc kỹ các Điều khoản sử dụng dưới đây. Khi sử dụng trang web và dịch vụ của Embera, bạn đồng ý tuân theo những điều khoản này. Nếu bạn không đồng ý với bất kỳ điều khoản nào, vui lòng không sử dụng dịch vụ của chúng tôi.</p>
<p><strong>1. Định nghĩa</strong><br>“Chúng tôi” hoặc “Embera”: Là thương hiệu cung cấp dịch vụ cho thuê pin sạc dự phòng và các dịch vụ liên quan trên nền tảng trực tuyến và tại các địa điểm vật lý.<br>“Người dùng” hoặc “Bạn”: Là cá nhân hoặc tổ chức sử dụng dịch vụ của Embera, bao gồm việc truy cập trang web, đăng ký tài khoản, thuê pin sạc dự phòng và sử dụng các sản phẩm, dịch vụ khác của Embera.</p>
<p><strong>2. Điều kiện sử dụng dịch vụ</strong><br>Để sử dụng dịch vụ của Embera, bạn cần đáp ứng các điều kiện sau:</p>
<ul><li>Bạn phải từ 18 tuổi trở lên, hoặc có sự đồng ý của người đại diện hợp pháp nếu dưới 18 tuổi.</li><li>Bạn phải có quyền truy cập hợp pháp vào dịch vụ, tuân thủ đầy đủ các quy định của pháp luật Việt Nam.</li></ul>
<p><strong>3. Tài khoản người dùng</strong><br>Tạo Tài Khoản: Để sử dụng một số dịch vụ của Embera, bạn cần tạo tài khoản cá nhân. Bạn cam kết cung cấp thông tin chính xác, đầy đủ và cập nhật. Mọi sai sót trong quá trình đăng ký tài khoản có thể ảnh hưởng đến trải nghiệm và quyền lợi của bạn khi sử dụng dịch vụ.<br>Bảo Mật Tài Khoản: Bạn có trách nhiệm bảo mật thông tin tài khoản của mình, bao gồm tên đăng nhập, mật khẩu và bất kỳ thông tin đăng nhập nào khác. Nếu phát hiện bất kỳ hoạt động không hợp lệ hoặc vi phạm bảo mật, bạn cần thông báo ngay cho Embera để được hỗ trợ.<br>Chấm Dứt Tài Khoản: Embera có quyền tạm ngừng hoặc chấm dứt tài khoản của bạn nếu phát hiện bất kỳ hành vi vi phạm điều khoản sử dụng hoặc pháp luật.</p>
<p><strong>4. Quyền và trách nhiệm của người dùng</strong><br>Sử Dụng Dịch Vụ: Bạn có quyền truy cập và sử dụng dịch vụ Embera theo đúng chức năng mà chúng tôi cung cấp. Bạn cam kết không sử dụng dịch vụ của Embera vào các mục đích phi pháp, gây hại, hoặc vi phạm quyền lợi của bên thứ ba.<br>Trách Nhiệm Sử Dụng Thiết Bị: Khi sử dụng dịch vụ cho thuê pin sạc dự phòng, bạn có trách nhiệm bảo quản thiết bị trong suốt thời gian sử dụng và trả lại theo đúng quy định. Bạn sẽ chịu trách nhiệm về bất kỳ thiệt hại nào xảy ra đối với thiết bị trong thời gian thuê.<br>Hạn Mức Sử Dụng: Embera có quyền đặt ra các hạn mức sử dụng dịch vụ, bao gồm giới hạn về thời gian thuê, phí sử dụng, hoặc giới hạn số lượng thiết bị cho thuê, nhằm đảm bảo sự cân bằng và chất lượng dịch vụ cho mọi khách hàng.</p>
<p><strong>5. Phí và thanh toán</strong><br>Cơ Cấu Phí: Khi sử dụng dịch vụ của Embera, bạn đồng ý thanh toán các khoản phí tương ứng với dịch vụ thuê pin sạc dự phòng hoặc các dịch vụ khác mà chúng tôi cung cấp. Chi tiết về phí và cách tính toán sẽ được thông báo rõ ràng trên trang web hoặc ứng dụng của Embera.<br>Thanh Toán: Bạn có thể thanh toán qua các phương thức thanh toán trực tuyến hoặc tiền mặt tại các điểm hỗ trợ của Embera. Mọi thông tin thanh toán của bạn sẽ được bảo mật theo các tiêu chuẩn an toàn cao nhất.<br>Phí Trễ Hạn: Nếu bạn không trả lại thiết bị đúng hạn, Embera có quyền áp dụng các khoản phí trễ hạn, hoặc thu hồi thiết bị.</p>
<p><strong>6. Sử dụng dịch vụ một cách hợp pháp</strong><br>Bạn cam kết không sử dụng dịch vụ Embera để thực hiện các hành vi vi phạm pháp luật, bao gồm nhưng không giới hạn: gian lận, phá hoại hệ thống, trộm cắp thiết bị, hoặc sử dụng dịch vụ để thực hiện các hành vi trái pháp luật khác.</p>
<p><strong>7. Quyền của Embera</strong><br>Thay Đổi Dịch Vụ: Embera có quyền thay đổi, cải tiến, hoặc ngừng cung cấp một phần hoặc toàn bộ dịch vụ bất kỳ lúc nào mà không cần thông báo trước.<br>Bảo Vệ Quyền Lợi: Embera có quyền thực hiện các biện pháp cần thiết để bảo vệ quyền lợi của mình, bao gồm việc thu hồi thiết bị, yêu cầu bồi thường thiệt hại, hoặc áp dụng các biện pháp pháp lý khác nếu phát hiện hành vi vi phạm điều khoản sử dụng.</p>
<p><strong>8. Chính sách bảo mật</strong><br>Chúng tôi cam kết bảo vệ thông tin cá nhân của người dùng theo Chính Sách Bảo Mật của Embera. Vui lòng tham khảo thêm tại mục “Chính Sách Bảo Mật” để hiểu rõ cách chúng tôi thu thập và sử dụng thông tin cá nhân của bạn.</p>
<p><strong>9. Giới hạn trách nhiệm</strong><br>Chất Lượng Dịch Vụ: Embera cam kết cung cấp dịch vụ với chất lượng tốt nhất có thể. Tuy nhiên, chúng tôi không chịu trách nhiệm về các sự cố ngoài ý muốn như mất kết nối mạng, hỏng thiết bị do lỗi bên thứ ba hoặc do điều kiện bất khả kháng.<br>Thiệt Hại: Embera sẽ không chịu trách nhiệm đối với bất kỳ thiệt hại trực tiếp, gián tiếp, ngẫu nhiên, đặc biệt, hoặc mang tính hệ quả nào phát sinh từ việc sử dụng dịch vụ của chúng tôi.</p>
<p><strong>10. Luật áp dụng</strong><br>Điều khoản sử dụng này được điều chỉnh và giải thích theo pháp luật Việt Nam. Mọi tranh chấp phát sinh từ việc sử dụng dịch vụ của Embera sẽ được giải quyết thông qua thương lượng giữa các bên, nếu không đạt được thỏa thuận, vụ việc sẽ được giải quyết tại tòa án có thẩm quyền tại Việt Nam.</p>
<p><strong>11. Thay đổi điều khoản</strong><br>Chúng tôi có quyền cập nhật và thay đổi các điều khoản sử dụng này bất kỳ lúc nào. Khi có thay đổi, chúng tôi sẽ thông báo trên trang web hoặc qua email cho người dùng. Việc bạn tiếp tục sử dụng dịch vụ sau khi các thay đổi được đăng tải đồng nghĩa với việc bạn chấp nhận các điều khoản đã được cập nhật.</p>
<p><strong>12. Liên hệ</strong><br>Nếu bạn có bất kỳ câu hỏi hoặc yêu cầu nào liên quan đến Điều khoản sử dụng, vui lòng liên hệ với chúng tôi qua:</p>
<p>Email: <strong>embera@gmail.com</strong><br>Hotline: <strong>094591289</strong><br>Địa chỉ: <strong>89/14 Hữu Vũ, Thanh Xuân, Hà Nội</strong></p>
<p>Cảm ơn bạn đã sử dụng dịch vụ của Embera!</p>
HTML,
                    ],
                    [
                        'name' => 'Chính sách bảo mật',
                        'content' => <<<'HTML'
<p><strong>Tại Embera, chúng tôi cam kết bảo vệ quyền riêng tư và thông tin cá nhân của khách hàng. Chính sách bảo mật này giải thích cách chúng tôi thu thập, sử dụng và bảo vệ thông tin của bạn khi bạn truy cập vào trang web và sử dụng dịch vụ của Embera. Bằng việc sử dụng website và dịch vụ của chúng tôi, bạn đồng ý với các điều khoản của chính sách bảo mật này.</strong></p>
<p><strong>1. Thông tin chúng tôi thu thập</strong><br>Chúng tôi có thể thu thập các loại thông tin sau từ bạn:</p>
<p><strong>1.1. Thông tin cá nhân</strong><br>Thông tin bạn cung cấp trực tiếp: Khi bạn đăng ký tài khoản, đặt dịch vụ hoặc liên hệ với chúng tôi, chúng tôi có thể thu thập các thông tin như: tên, địa chỉ email, số điện thoại, địa chỉ giao hàng và các thông tin liên quan khác.<br>Thông tin thanh toán: Để xử lý các giao dịch, chúng tôi có thể thu thập thông tin thẻ tín dụng, tài khoản ngân hàng, hoặc các thông tin thanh toán khác. Những thông tin này sẽ được xử lý an toàn qua các nền tảng thanh toán bảo mật.<br><strong>1.2. Thông tin tự động thu thập</strong><br>Cookies và các công nghệ theo dõi: Chúng tôi có thể sử dụng cookies và các công nghệ theo dõi để thu thập thông tin về hành vi duyệt web của bạn, như trang web bạn đã truy cập, thời gian bạn dành cho từng trang, và các hoạt động khác trên trang web của chúng tôi.<br>Thông tin thiết bị: Khi bạn truy cập trang web của chúng tôi, chúng tôi có thể thu thập thông tin về thiết bị của bạn, bao gồm địa chỉ IP, hệ điều hành, loại trình duyệt, và cài đặt ngôn ngữ.</p>
<p><strong>2. Cách chúng tôi sử dụng thông tin</strong><br>Chúng tôi sử dụng thông tin cá nhân của bạn cho các mục đích sau:</p>
<p>Cung cấp và cải thiện dịch vụ: Thông tin của bạn giúp chúng tôi cung cấp dịch vụ thuê pin sạc dự phòng, hỗ trợ khách hàng, và tối ưu trải nghiệm người dùng.<br>Xử lý thanh toán: Thông tin thanh toán được sử dụng để hoàn thành giao dịch và bảo đảm an ninh cho việc thanh toán.<br>Gửi thông tin khuyến mãi và tiếp thị: Nếu bạn đồng ý, chúng tôi có thể sử dụng thông tin của bạn để gửi email, tin nhắn về các khuyến mãi, sản phẩm mới, và thông tin cập nhật từ Embera.<br>Phân tích và nghiên cứu: Chúng tôi sử dụng thông tin thu thập tự động để phân tích xu hướng, theo dõi hành vi người dùng, và cải tiến website của chúng tôi.</p>
<p><strong>3. Chia sẻ thông tin với bên thứ ba</strong><br>Chúng tôi chỉ chia sẻ thông tin của bạn với các bên thứ ba trong những trường hợp sau:</p>
<p>Các đối tác dịch vụ: Chúng tôi có thể chia sẻ thông tin với các bên cung cấp dịch vụ liên quan đến việc thanh toán, vận chuyển, hoặc lưu trữ dữ liệu. Các đối tác này chỉ sử dụng thông tin của bạn theo hợp đồng với Embera để cung cấp dịch vụ cần thiết.<br>Tuân thủ pháp luật: Chúng tôi có thể tiết lộ thông tin cá nhân của bạn nếu được yêu cầu bởi cơ quan chức năng hoặc để bảo vệ quyền lợi của chúng tôi trong các trường hợp tranh chấp pháp lý.</p>
<p><strong>4. Bảo mật thông tin</strong><br>Chúng tôi cam kết bảo vệ thông tin cá nhân của bạn bằng cách sử dụng các biện pháp bảo mật thích hợp. Thông tin thanh toán của bạn sẽ được mã hóa và bảo vệ qua các giao thức an toàn. Tuy nhiên, không có phương thức truyền tải nào trên Internet hoặc phương thức lưu trữ điện tử nào đảm bảo an toàn tuyệt đối. Chúng tôi không thể đảm bảo thông tin của bạn sẽ an toàn 100%.</p>
<p><strong>5. Quyền của người dùng</strong><br>Bạn có các quyền sau đối với thông tin cá nhân của mình:</p>
<p>Quyền truy cập: Bạn có thể yêu cầu truy cập thông tin cá nhân của mình mà chúng tôi lưu trữ.<br>Quyền sửa đổi: Bạn có thể yêu cầu chỉnh sửa hoặc cập nhật thông tin nếu nó không chính xác.<br>Quyền xóa bỏ: Bạn có quyền yêu cầu chúng tôi xóa thông tin cá nhân của mình, trừ khi chúng tôi cần giữ lại thông tin đó theo yêu cầu pháp lý hoặc cho mục đích kinh doanh hợp lý.<br>Quyền từ chối tiếp thị: Bạn có thể từ chối nhận các email quảng cáo hoặc thông tin tiếp thị từ chúng tôi bất kỳ lúc nào.</p>
<p><strong>6. Chính sách Cookies</strong><br>Chúng tôi sử dụng cookies để cung cấp các tính năng tốt hơn và cá nhân hóa trải nghiệm của bạn. Bạn có thể kiểm soát và quản lý việc sử dụng cookies thông qua cài đặt trình duyệt của mình.</p>
<p><strong>7. Liên kết đến trang web khác</strong><br>Trang web của chúng tôi có thể chứa liên kết đến các trang web bên thứ ba. Chính sách bảo mật của chúng tôi không áp dụng cho các trang web này, và chúng tôi không chịu trách nhiệm về các hoạt động bảo mật của họ. Bạn nên đọc kỹ chính sách bảo mật của các trang web đó khi truy cập.</p>
<p><strong>8. Cập nhật chính sách bảo mật</strong><br>Chúng tôi có thể thay đổi chính sách bảo mật này theo thời gian. Mọi thay đổi sẽ được cập nhật trên trang web của chúng tôi và sẽ có hiệu lực ngay khi được đăng tải. Chúng tôi khuyến khích bạn kiểm tra lại chính sách bảo mật này thường xuyên để nắm bắt các thay đổi.</p>
<p><strong>9. Liên hệ với chúng tôi</strong><br>Nếu bạn có bất kỳ câu hỏi hoặc yêu cầu nào liên quan đến chính sách bảo mật này, vui lòng liên hệ với chúng tôi qua:</p>
<p>Email: <strong>embera@gmail.com</strong><br>Hotline: <strong>094591289</strong><br>Địa chỉ: <strong>89/14 Hữu Vũ, Thanh Xuân, Hà Nội</strong></p>
<p>Cảm ơn bạn đã tin tưởng và sử dụng dịch vụ của Embera!</p>
HTML,
                    ],
                ],
            ]
        );

        AboutPageSetting::query()->updateOrCreate(
            ['locale' => 'en'],
            [
                'hero_title' => 'About Embera',
                'hero_excerpt' => 'Embera develops a battery rental and charging station ecosystem to support a faster, more flexible urban mobile lifestyle.',
                'sections_json' => [
                    [
                        'name' => 'About Embera',
                        'content' => <<<'HTML'
<p>In recent years, as we traveled through countries with developed economies, from the bustling streets of Shanghai to the technology hubs in Tokyo, we realized an essential need that is completely changing consumer behavior: the demand for mobile energy. Rental power banks have appeared everywhere, from airports and train stations to shopping centers, becoming an indispensable part of modern life.</p>
<p>The story began with astonishment at how other countries have turned a small need into a large industry that serves millions of people every day, which made us recognize the great potential to develop a similar service upon returning to Vietnam. Along with global trends, Vietnam is also witnessing a rapid increase in the level of technology device usage. In major cities from North to South, the demand for convenient solutions like rental power banks is becoming more urgent than ever. Vietnam is not only keeping pace but is also thriving in meeting this demand, integrating into the global mobile technology flow.</p>
<p>That is why Embera – a brand providing portable charger rental services has officially “landed” in the S-shaped land. With a large scale, a modern and convenient service model, Embera not only helps users maintain connectivity and convenience in all activities when going out, but above all, Embera is also a solid stepping stone for customers to continue their journey of exploration and conquering better values in life. With Embera, each customer is not just looking for a source of mobile energy, but also experiencing a modern, progressive lifestyle that is still connected to Vietnamese culture and identity.</p>
<p>We believe that with Embera, users will not only find convenience in urgent times but will also always live in strong emotions of love for the country and intense national pride. That is the spirit of integration without losing identity that Embera wants to convey – a Vietnamese brand that is always ready to immerse itself in the global flow.</p>
<p><strong>Let’s spread the energy and our story with Embera to every corner of the country!</strong></p>
HTML,
                    ],
                    [
                        'name' => 'Mission',
                        'content' => '<p>Embera is committed to providing exceptional mobile energy, helping the “Phono Sapiens” generation stay continuously connected in their journey to explore the modern world. Embera not only offers backup charging solutions but also ignites pride in Vietnam, spreading the values of cultural identity amidst the currents of global integration, accompanying you on every step of conquering new heights.</p>',
                    ],
                    [
                        'name' => 'Vision',
                        'content' => '<p>Striving to become the leading brand in providing mobile energy solutions in Vietnam and keeping up with international energy trends.</p>',
                    ],
                    [
                        'name' => 'Core values',
                        'values' => [
                            ['title' => 'Connecting values to the community', 'description' => 'Not only providing battery rental services, Embera is also a bridge between you and your family, community. Because, on the journey of development, we always want to create an experience where users not only simply use the service but also live in a common community, where we connect and share values and moments in the most complete way.'],
                            ['title' => 'Sustainability and responsibility', 'description' => 'Embera is committed to the goal of sustainable development, protecting the environment, and positively contributing to the community by applying environmentally friendly technologies that are recyclable.'],
                            ['title' => 'Proud of Vietnamese culture and brand', 'description' => 'Embera integrates elements of traditional Vietnamese culture in product design publications to convey a message that ignites national pride, ready to be a support for you to confidently become a successful global citizen.'],
                        ],
                    ],
                    [
                        'name' => 'Terms of use',
                        'content' => <<<'HTML'
<p>Welcome to Embera! Before using our services and accessing our website, please read the Terms of Use below carefully. By using Embera’s website and services, you agree to comply with these terms. If you do not agree with any of the terms, please do not use our services.</p>
<p><strong>1. Definitions</strong><br>“We” or “Embera”: Refers to the brand providing portable charger rental services and related services on an online platform and at physical locations.<br>“User” or “You”: Refers to individuals or organizations using Embera’s services, including accessing the website, registering an account, renting portable chargers, and using other products and services offered by Embera.</p>
<p><strong>2. Conditions for Using Services</strong><br>To use Embera’s services, you need to meet the following conditions:</p>
<ul><li>You must be 18 years old or older, or have the consent of a legal representative if under 18 years old.</li><li>You must have legal access to the services and fully comply with the regulations of Vietnamese law.</li></ul>
<p><strong>3. User Account</strong><br><strong>Account Creation</strong>: To use certain Embera services, you need to create a personal account. You commit to providing accurate, complete, and updated information. Any errors during registration may affect your experience and rights when using the service.<br><strong>Account Security</strong>: You are responsible for securing your account information, including your username, password, and any login details. If any unauthorized activities or security breaches occur, you must notify Embera immediately for assistance.<br><strong>Account Termination</strong>: Embera reserves the right to suspend or terminate your account if any violations of the terms or laws are detected.</p>
<p><strong>4. Rights and Responsibilities of Users</strong><br><strong>Service Use</strong>: You have the right to access and use Embera’s services within the scope provided. You agree not to use Embera’s services for illegal purposes, harmful actions, or to infringe upon third-party rights.<br><strong>Device Responsibility</strong>: While renting a power bank, you are responsible for maintaining the device during the rental period and returning it according to regulations. You will be liable for any damage caused to the device during usage.<br><strong>Usage Limits</strong>: Embera reserves the right to impose usage limits, including rental time, usage fees, or the number of devices rented, to ensure service quality and fairness for all users.</p>
<p><strong>5. Fees and Payments</strong><br><strong>Fee Structure</strong>: By using Embera’s services, you agree to pay the corresponding fees for renting power banks or other services we provide. Details on fees and calculations will be clearly shown on the Embera website or app.<br><strong>Payment</strong>: You may pay via online methods or in cash at Embera support points. All your payment information will be secured to the highest safety standards.<br><strong>Late Fees</strong>: If you do not return the device on time, Embera has the right to apply late fees or reclaim the device.</p>
<p><strong>6. Lawful Use of Services</strong><br>You agree not to use Embera’s services to commit illegal acts, including but not limited to: fraud, system sabotage, theft of devices, or using the service to carry out other unlawful activities.</p>
<p><strong>7. Embera’s Rights</strong><br><strong>Service Modification</strong>: Embera reserves the right to change, improve, or discontinue any part or all of the services at any time without prior notice.<br><strong>Rights Protection</strong>: Embera has the right to take necessary measures to protect its interests, including reclaiming devices, seeking compensation for damages, or applying other legal actions if a breach of the terms is discovered.</p>
<p><strong>8. Privacy Policy</strong><br>We are committed to protecting your personal information in accordance with Embera’s Privacy Policy. Please refer to the “Privacy Policy” section for full details on how your data is collected and used.</p>
<p><strong>9. Limitation of Liability</strong><br><strong>Service Quality</strong>: Embera commits to providing services with the best possible quality. However, we are not responsible for unforeseen issues such as network loss, third-party hardware failures, or force majeure events.<br><strong>Damages</strong>: Embera will not be liable for any direct, indirect, incidental, special, or consequential damages arising from the use of our services.</p>
<p><strong>10. Governing Law</strong><br>These Terms of Use are governed by and interpreted according to the laws of Vietnam. Any disputes arising from the use of Embera’s services shall be resolved through negotiation between the parties. If no agreement is reached, the case shall be brought before a competent court in Vietnam.</p>
<p><strong>11. Changes to the Terms</strong><br>We reserve the right to update or change these Terms of Use at any time. Changes will be posted on our website or sent via email to users. Your continued use of the services after the changes are published means you accept the updated terms.</p>
<p><strong>12. Contact</strong><br>If you have any questions or requests regarding the Terms of Use, please contact us at:</p>
<p>Email: <strong>embera@gmail.com</strong><br>Hotline: <strong>094591289</strong><br>Address: <strong>89/14 Hữu Vũ, Thanh Xuân, Hanoi</strong></p>
<p>Thank you for using Embera’s services!</p>
HTML,
                    ],
                    [
                        'name' => 'Privacy policy',
                        'content' => <<<'HTML'
<p>At Embera, we are committed to protecting the privacy and personal information of our customers. This privacy policy explains how we collect, use, and protect your information when you access the Embera website and use our services. By using our website and services, you agree to the terms of this privacy policy.</p>
<p><strong>1. Information We Collect</strong><br>We may collect the following types of information from you:</p>
<p><strong>1.1. Personal Information</strong><br>Information you provide directly: When you register an account, place a service order, or contact us, we may collect information such as: name, email address, phone number, delivery address, and other related details.<br>Payment information: To process transactions, we may collect credit card, bank account, or other payment information. This data will be processed securely through encrypted payment platforms.</p>
<p><strong>1.2. Automatically Collected Information</strong><br>Cookies and tracking technologies: We may use cookies and other tracking technologies to collect information about your browsing behavior, such as pages visited, time spent on each page, and other activities on our website.<br>Device information: When you access our website, we may collect information about your device, including IP address, operating system, browser type, and language settings.</p>
<p><strong>2. How We Use Information</strong><br>We use your personal information for the following purposes:</p>
<p>Providing and improving services: Your information helps us provide portable power bank rental services, customer support, and optimize user experience.<br>Payment processing: Payment information is used to complete transactions and ensure secure payments.<br>Sending promotional and marketing content: If you agree, we may use your information to send emails or messages about promotions, new products, and updates from Embera.<br>Analytics and research: We use automatically collected information to analyze trends, monitor user behavior, and improve our website.</p>
<p><strong>3. Sharing Information with Third Parties</strong><br>We only share your information with third parties in the following cases:</p>
<p>Service partners: We may share information with third-party service providers related to payment, delivery, or data storage. These partners will only use your information under agreements with Embera to provide the necessary services.<br>Legal compliance: We may disclose your personal information if required by authorities or to protect our rights in legal disputes.</p>
<p><strong>4. Information Security</strong><br>We are committed to protecting your personal information using appropriate security measures. Your payment information will be encrypted and protected via secure protocols. However, no method of transmission over the Internet or electronic storage is 100% secure. We cannot guarantee your information will be completely safe.</p>
<p><strong>5. User Rights</strong><br>You have the following rights regarding your personal information:</p>
<p>Right to access: You may request access to the personal information we store.<br>Right to correction: You may request correction or update of inaccurate information.<br>Right to deletion: You have the right to ask us to delete your personal data unless we are legally required to retain it or need it for legitimate business purposes.<br>Right to opt out of marketing: You can opt out of receiving marketing emails or messages from us at any time.</p>
<p><strong>6. Cookies Policy</strong><br>We use cookies to provide better features and personalize your experience. You can control and manage the use of cookies through your browser settings.</p>
<p><strong>7. Links to Other Websites</strong><br>Our website may contain links to third-party websites. Our privacy policy does not apply to these sites, and we are not responsible for their privacy practices. You should read their privacy policies carefully when visiting.</p>
<p><strong>8. Privacy Policy Updates</strong><br>We may change this privacy policy from time to time. All changes will be updated on our website and take effect immediately upon posting. We encourage you to review this policy regularly to stay informed.</p>
<p><strong>9. Contact Us</strong><br>If you have any questions or requests regarding this privacy policy, please contact us via:</p>
<p>Email: embera@gmail.com<br>Hotline: 094591289<br>Address: 89/14 Hữu Vũ, Thanh Xuân, Hà Nội</p>
<p><strong>Thank you for trusting and using Embera’s services!</strong></p>
HTML,
                    ],
                ],
            ]
        );
    }
}
