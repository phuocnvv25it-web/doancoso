<?php
namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Helpers\Session;
use App\Helpers\Url;
use App\Middleware\AdminMiddleware;

class SettingController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        AdminMiddleware::handle();
    }

    public function index(): void
    {
        $settings = $this->settingModel->getAll();

        $this->render('admin.settings.index', [
            'pageTitle' => 'Cài Đặt Hệ Thống & Chính Sách - DaNang PC Admin',
            'settings'  => $settings,
        ], 'admin');
    }

    public function update(): void
    {
        $this->validateCsrf();

        $allowedKeys = [
            'site_name',
            'site_tagline',
            'store_phone',
            'store_email',
            'store_address',
            'working_hours',
            'store_maps_embed_url',
            'bank_name',
            'bank_code',
            'bank_branch',
            'bank_account_number',
            'bank_account_name',
            'shipping_local_free_threshold',
            'shipping_local_fee',
            'shipping_other_fee',
            'policy_shipping',
            'policy_warranty',
            'policy_return',
            'policy_privacy',
        ];

        $payload = [];
        foreach ($allowedKeys as $k) {
            if (isset($_POST[$k])) {
                $payload[$k] = trim($_POST[$k]);
            }
        }

        $mapUrl = trim((string)($payload['store_maps_embed_url'] ?? ''));
        if ($mapUrl !== '') {
            $parts = parse_url($mapUrl);
            if (
                !is_array($parts)
                || strtolower((string)($parts['scheme'] ?? '')) !== 'https'
                || !in_array(strtolower((string)($parts['host'] ?? '')), ['www.google.com', 'google.com'], true)
                || !str_starts_with((string)($parts['path'] ?? ''), '/maps/embed')
            ) {
                Session::setFlash('error', 'Google Maps URL phải là liên kết HTTPS dạng https://www.google.com/maps/embed?...');
                Url::redirect('admin/settings');
                return;
            }
        }

        $bankCode = strtoupper((string)($payload['bank_code'] ?? ''));
        if ($bankCode !== '' && !preg_match('/^[A-Z0-9]{2,10}$/', $bankCode)) {
            Session::setFlash('error', 'Mã ngân hàng VietQR chỉ gồm 2–10 chữ cái hoặc chữ số (ví dụ VCB).');
            Url::redirect('admin/settings');
            return;
        }
        if ($bankCode !== '') $payload['bank_code'] = $bankCode;

        foreach (['shipping_local_free_threshold', 'shipping_local_fee', 'shipping_other_fee'] as $key) {
            if (!isset($payload[$key])) continue;
            $amount = filter_var($payload[$key], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 500000000]]);
            if ($amount === false) {
                Session::setFlash('error', 'Các mức phí vận chuyển và ngưỡng miễn phí phải là số nguyên không âm.');
                Url::redirect('admin/settings');
                return;
            }
            $payload[$key] = (string)$amount;
        }

        $this->settingModel->updateMultiple($payload);

        Session::setFlash('success', 'Đã lưu cấu hình website và nội dung chính sách thành công!');
        Url::redirect('admin/settings');
    }
}
