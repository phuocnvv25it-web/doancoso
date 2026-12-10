<?php
namespace App\Controllers;

use App\Helpers\Session;
use App\Helpers\Url;
use App\Helpers\Validator;
use App\Models\ContactMessage;

class PageController extends Controller
{
    private ContactMessage $contactModel;

    public function __construct()
    {
        parent::__construct();
        $this->contactModel = new ContactMessage();
    }

    public function contact(): void
    {
        $settings = $this->settingModel->getAll();

        $this->render('pages.contact', [
            'pageTitle' => 'Liên Hệ & Địa Chỉ Cửa Hàng - DaNang PC',
            'settings'  => $settings,
        ]);
    }

    public function stores(): void
    {
        $settings = $this->settingModel->getAll();
        $address = trim((string)($settings['store_address'] ?? '123 Nguyễn Văn Linh, Đà Nẵng'));
        $configuredMap = trim((string)($settings['store_maps_embed_url'] ?? ''));
        $mapUrl = $this->isGoogleMapsEmbedUrl($configuredMap)
            ? $configuredMap
            : 'https://maps.google.com/maps?q=' . rawurlencode($address) . '&output=embed&z=16';

        $phone = trim((string)($settings['store_phone'] ?? ''));
        $firstPhone = preg_split('/\s+(?:-|–|,|\|)\s*/u', $phone)[0] ?? $phone;
        $phoneLink = preg_replace('/[^0-9+]/', '', $firstPhone);

        $this->render('pages.stores', [
            'pageTitle' => 'Hệ Thống Cửa Hàng - DaNang PC',
            'storeAddress' => $address,
            'storePhone' => $phone,
            'storePhoneLink' => $phoneLink,
            'workingHours' => $settings['working_hours'] ?? '08:00 - 21:00 hàng ngày',
            'storeEmail' => $settings['store_email'] ?? '',
            'mapUrl' => $mapUrl,
        ]);
    }

    private function isGoogleMapsEmbedUrl(string $url): bool
    {
        if ($url === '') return false;
        $parts = parse_url($url);
        if (!is_array($parts) || strtolower($parts['scheme'] ?? '') !== 'https') return false;
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        return in_array($host, ['www.google.com', 'google.com'], true)
            && str_starts_with($path, '/maps/embed');
    }

    public function submitContact(): void
    {
        $this->validateCsrf();

        $validator = Validator::make($_POST);
        $validator->required('name', 'Họ tên là bắt buộc.')
                  ->required('email', 'Email là bắt buộc.')
                  ->email('email', 'Email không hợp lệ.')
                  ->required('subject', 'Tiêu đề là bắt buộc.')
                  ->required('message', 'Nội dung tin nhắn không được để trống.');

        if ($validator->fails()) {
            Session::setFlash('error', implode('<br>', $validator->errors()));
            Url::redirect('contact');
            return;
        }

        $this->contactModel->create([
            'name'    => trim($_POST['name']),
            'email'   => trim($_POST['email']),
            'phone'   => !empty($_POST['phone']) ? trim($_POST['phone']) : null,
            'subject' => trim($_POST['subject']),
            'message' => trim($_POST['message']),
        ]);

        Session::setFlash('success', 'Cảm ơn bạn đã gửi tin nhắn liên hệ! Đội ngũ tư vấn DaNang PC sẽ phản hồi sớm nhất qua email hoặc điện thoại.');
        Url::redirect('contact');
    }

    public function policy(string $type): void
    {
        $validTypes = [
            'shipping' => ['title' => 'Chính Sách Vận Chuyển & Giao Hàng', 'key' => 'policy_shipping'],
            'warranty' => ['title' => 'Chính Sách Bảo Hành Chính Hãng',     'key' => 'policy_warranty'],
            'return'   => ['title' => 'Chính Sách Đổi Trả & Hoàn Tiền',    'key' => 'policy_return'],
            'privacy'  => ['title' => 'Chính Sách Bảo Mật Thông Tin',      'key' => 'policy_privacy'],
        ];

        if (!isset($validTypes[$type])) {
            http_response_code(404);
            $this->render('pages.404', ['pageTitle' => 'Trang không tồn tại']);
            return;
        }

        $info = $validTypes[$type];
        $content = $this->settingModel->get($info['key'], '<p>Nội dung đang được cập nhật.</p>');

        $data = [
            'pageTitle'   => $info['title'] . ' - DaNang PC',
            'policyTitle' => $info['title'],
            'content'     => $content,
            'activeType'  => $type,
        ];
        if ($type === 'shipping') {
            $data['shippingPolicy'] = $this->cartService->getShippingPolicy();
        }

        $this->render('pages.policy', $data);
    }
}
