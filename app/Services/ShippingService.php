<?php
namespace App\Services;

use App\Models\Setting;

class ShippingService
{
    private Setting $settings;

    public function __construct()
    {
        $this->settings = new Setting();
    }

    public function policy(): array
    {
        $settings = $this->settings->getAll();
        return [
            'local_free_threshold' => $this->amount($settings['shipping_local_free_threshold'] ?? null, 1000000),
            'local_fee' => $this->amount($settings['shipping_local_fee'] ?? null, 30000),
            'other_fee' => $this->amount($settings['shipping_other_fee'] ?? null, 50000),
        ];
    }

    public function quote(float $subtotal, ?string $address): array
    {
        $policy = $this->policy();
        $address = trim((string)$address);

        if ($address === '') {
            return [
                'zone' => 'unknown',
                'shipping_fee' => null,
                'is_free' => false,
                'message' => 'Nhập địa chỉ để tính phí giao hàng.',
                'policy' => $policy,
            ];
        }

        if ($this->isDaNangAddress($address)) {
            if ($subtotal >= $policy['local_free_threshold']) {
                return [
                    'zone' => 'da_nang',
                    'shipping_fee' => 0,
                    'is_free' => true,
                    'message' => 'Miễn phí giao hàng nội thành Đà Nẵng.',
                    'policy' => $policy,
                ];
            }

            return [
                'zone' => 'da_nang',
                'shipping_fee' => $policy['local_fee'],
                'is_free' => false,
                'message' => 'Phí giao hàng nội thành Đà Nẵng.',
                'policy' => $policy,
            ];
        }

        return [
            'zone' => 'other',
            'shipping_fee' => $policy['other_fee'],
            'is_free' => false,
            'message' => 'Phí giao hàng liên tỉnh.',
            'policy' => $policy,
        ];
    }

    public function isDaNangAddress(string $address): bool
    {
        $folded = function_exists('mb_strtolower')
            ? mb_strtolower($address, 'UTF-8')
            : strtolower($address);
        if (preg_match('/đà\s*nẵng/iu', $address) === 1 || str_contains($folded, 'đà nẵng')) return true;

        $ascii = function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $folded) : false;
        return is_string($ascii) && preg_match('/\bda\s*nang\b/i', $ascii) === 1;
    }

    private function amount(mixed $value, int $default): int
    {
        if (!is_numeric($value)) return $default;
        return max(0, min(500000000, (int)$value));
    }
}
