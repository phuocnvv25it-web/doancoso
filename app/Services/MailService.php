<?php
namespace App\Services;

use App\Helpers\Format;
use Throwable;

class MailService
{
    private array $config;

    public function __construct()
    {
        $this->config = require dirname(__DIR__, 2) . '/config/mail.php';
    }

    public function sendOrderConfirmation(array $order, array $items, array $settings = []): bool
    {
        if (empty($this->config['enabled'])) return false;

        $orderCode = (string)($order['order_code'] ?? 'unknown');
        try {
            $recipient = trim((string)($order['customer_email'] ?? ''));
            if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('Email người nhận không hợp lệ.');
            }

            $siteName = trim((string)($settings['site_name'] ?? 'DaNang PC')) ?: 'DaNang PC';
            $fromName = trim((string)($this->config['from_name'] ?? '')) ?: $siteName;
            $fromAddress = trim((string)($this->config['from_address'] ?? ''));
            if (!filter_var($fromAddress, FILTER_VALIDATE_EMAIL)) {
                throw new \RuntimeException('Địa chỉ gửi mail trong config/mail.php không hợp lệ.');
            }

            [$html, $plain] = $this->buildOrderMessage($order, $items, $siteName);
            $subject = 'Xác nhận đơn hàng ' . $orderCode . ' - ' . $siteName;
            if (strtolower((string)($this->config['driver'] ?? 'mail')) === 'smtp') {
                $this->sendSmtp($recipient, $subject, $html, $plain, $fromAddress, $fromName);
            } else {
                $this->sendWithMail($recipient, $subject, $html, $fromAddress, $fromName);
            }
            return true;
        } catch (Throwable $error) {
            self::logFailure($orderCode, $error);
            return false;
        }
    }

    private function buildOrderMessage(array $order, array $items, string $siteName): array
    {
        $escape = static fn(mixed $value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $rows = '';
        $plainRows = [];
        foreach ($items as $item) {
            $name = (string)($item['product_name'] ?? $item['name'] ?? 'Sản phẩm');
            $sku = (string)($item['product_sku'] ?? $item['sku'] ?? '');
            $quantity = (int)($item['quantity'] ?? 0);
            $total = (float)($item['total'] ?? $item['subtotal'] ?? 0);
            $rows .= '<tr><td style="padding:10px;border-bottom:1px solid #e2e8f0">' . $escape($name)
                . '<br><small style="color:#64748b">' . $escape($sku) . '</small></td><td style="padding:10px;text-align:center;border-bottom:1px solid #e2e8f0">'
                . $quantity . '</td><td style="padding:10px;text-align:right;border-bottom:1px solid #e2e8f0">'
                . $escape(Format::currency($total)) . '</td></tr>';
            $plainRows[] = '- ' . $name . ($sku !== '' ? ' (' . $sku . ')' : '') . ' × ' . $quantity . ': ' . Format::currency($total);
        }

        $code = $escape($order['order_code'] ?? '');
        $customer = $escape($order['customer_name'] ?? 'Quý khách');
        $address = $escape($order['shipping_address'] ?? '');
        $subtotal = (float)($order['subtotal'] ?? 0);
        $shippingFee = (float)($order['shipping_fee'] ?? 0);
        $total = (float)($order['total_amount'] ?? ($subtotal + $shippingFee));
        $payment = ($order['payment_method'] ?? '') === 'bank_transfer' ? 'Chuyển khoản ngân hàng' : 'Thanh toán khi nhận hàng (COD)';

        $html = '<!doctype html><html lang="vi"><body style="margin:0;background:#f1f5f9;font-family:Arial,sans-serif;color:#0f172a;padding:24px">'
            . '<div style="max-width:680px;margin:0 auto;background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden">'
            . '<div style="padding:24px 28px;background:#1e3a8a;color:#fff"><strong style="font-size:22px">' . $escape($siteName) . '</strong><div style="margin-top:6px;color:#bfdbfe">Đã tiếp nhận đơn hàng của bạn</div></div>'
            . '<div style="padding:24px 28px"><p>Xin chào ' . $customer . ',</p><p>Đơn hàng <strong style="color:#2563eb">' . $code . '</strong> đã được ghi nhận.</p>'
            . '<table style="width:100%;border-collapse:collapse"><thead><tr><th style="padding:10px;text-align:left;background:#f8fafc">Sản phẩm</th><th style="padding:10px;background:#f8fafc">SL</th><th style="padding:10px;text-align:right;background:#f8fafc">Thành tiền</th></tr></thead><tbody>' . $rows . '</tbody></table>'
            . '<div style="margin-top:18px;line-height:1.9">Tiền hàng: <strong>' . $escape(Format::currency($subtotal)) . '</strong><br>Phí giao hàng: <strong>' . $escape(Format::currency($shippingFee)) . '</strong><br><span style="font-size:18px">Tổng thanh toán: <strong style="color:#dc2626">' . $escape(Format::currency($total)) . '</strong></span></div>'
            . '<p>Phương thức thanh toán: ' . $escape($payment) . '<br>Địa chỉ giao hàng: ' . $address . '</p><p>Nhân viên cửa hàng sẽ liên hệ để xác nhận đơn hàng.</p></div></div></body></html>';

        $plain = "Xin chào {$order['customer_name']},\nĐơn hàng {$order['order_code']} đã được ghi nhận.\n\n"
            . implode("\n", $plainRows) . "\n\nTiền hàng: " . Format::currency($subtotal)
            . "\nPhí giao hàng: " . Format::currency($shippingFee) . "\nTổng thanh toán: " . Format::currency($total)
            . "\nPhương thức: {$payment}\nĐịa chỉ: {$order['shipping_address']}\n\n{$siteName}";

        return [$html, $plain];
    }

    private function sendWithMail(string $to, string $subject, string $html, string $fromAddress, string $fromName): void
    {
        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . $this->encodedHeader($fromName) . ' <' . $fromAddress . '>',
        ];
        $replyTo = trim((string)($this->config['reply_to'] ?? ''));
        if (filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $headers[] = 'Reply-To: ' . $replyTo;

        $sent = @mail($to, $this->encodedHeader($subject), $html, implode("\r\n", $headers));
        if (!$sent) throw new \RuntimeException('PHP mail() trả về trạng thái gửi thất bại.');
    }

    private function sendSmtp(string $to, string $subject, string $html, string $plain, string $fromAddress, string $fromName): void
    {
        $smtp = $this->config['smtp'] ?? [];
        $host = trim((string)($smtp['host'] ?? ''));
        $port = (int)($smtp['port'] ?? 587);
        $encryption = strtolower((string)($smtp['encryption'] ?? 'tls'));
        if ($host === '' || $port < 1 || $port > 65535 || !in_array($encryption, ['tls', 'ssl', 'none'], true)) {
            throw new \RuntimeException('Thiếu hoặc sai cấu hình SMTP.');
        }

        $endpoint = ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
        $socket = @stream_socket_client($endpoint, $errno, $errstr, max(1, (int)($smtp['timeout'] ?? 12)), STREAM_CLIENT_CONNECT);
        if (!$socket) throw new \RuntimeException('Không kết nối được máy chủ SMTP: ' . $errstr . ' (' . $errno . ').');

        stream_set_timeout($socket, max(1, (int)($smtp['timeout'] ?? 12)));
        try {
            $this->expectSmtp($socket, [220]);
            $this->smtpCommand($socket, 'EHLO localhost', [250]);
            if ($encryption === 'tls') {
                $this->smtpCommand($socket, 'STARTTLS', [220]);
                $crypto = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
                if ($crypto !== true) throw new \RuntimeException('Không thể thiết lập TLS cho SMTP.');
                $this->smtpCommand($socket, 'EHLO localhost', [250]);
            }

            $username = (string)($smtp['username'] ?? '');
            $password = (string)($smtp['password'] ?? '');
            if (!empty($smtp['auth'])) {
                if ($username === '') throw new \RuntimeException('SMTP bật xác thực nhưng chưa có username.');
                $this->smtpCommand($socket, 'AUTH LOGIN', [334]);
                $this->smtpCommand($socket, base64_encode($username), [334]);
                $this->smtpCommand($socket, base64_encode($password), [235]);
            }

            $this->smtpCommand($socket, 'MAIL FROM:<' . $fromAddress . '>', [250]);
            $this->smtpCommand($socket, 'RCPT TO:<' . $to . '>', [250, 251]);
            $this->smtpCommand($socket, 'DATA', [354]);

            $boundary = '=_DaNangPC_' . bin2hex(random_bytes(12));
            $message = [
                'From: ' . $this->encodedHeader($fromName) . ' <' . $fromAddress . '>',
                'To: <' . $to . '>',
                'Subject: ' . $this->encodedHeader($subject),
                'MIME-Version: 1.0',
                'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
                '',
                '--' . $boundary,
                'Content-Type: text/plain; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
                '',
                rtrim(chunk_split(base64_encode($plain), 76, "\r\n")),
                '--' . $boundary,
                'Content-Type: text/html; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
                '',
                rtrim(chunk_split(base64_encode($html), 76, "\r\n")),
                '--' . $boundary . '--',
            ];
            $data = preg_replace('/(^|\r\n)\./', '$1..', implode("\r\n", $message)) . "\r\n.\r\n";
            $this->writeSmtp($socket, $data);
            $this->expectSmtp($socket, [250]);
            // The message has already been accepted; a QUIT failure must not
            // turn a successful delivery into a reported mail failure.
            try {
                $this->smtpCommand($socket, 'QUIT', [221]);
            } catch (Throwable) {
            }
        } finally {
            fclose($socket);
        }
    }

    private function smtpCommand($socket, string $command, array $expected): string
    {
        $this->writeSmtp($socket, $command . "\r\n");
        return $this->expectSmtp($socket, $expected);
    }

    private function writeSmtp($socket, string $data): void
    {
        $length = strlen($data);
        $offset = 0;
        while ($offset < $length) {
            $written = fwrite($socket, substr($data, $offset));
            if ($written === false || $written === 0) {
                throw new \RuntimeException('Không gửi đủ nội dung email tới SMTP.');
            }
            $offset += $written;
        }
    }

    private function expectSmtp($socket, array $expected): string
    {
        $response = '';
        do {
            $line = fgets($socket, 2048);
            if ($line === false) throw new \RuntimeException('Máy chủ SMTP ngắt kết nối hoặc hết thời gian chờ.');
            $response .= $line;
            $status = (int)substr($line, 0, 3);
        } while (isset($line[3]) && $line[3] === '-');

        if (!in_array($status, $expected, true)) {
            throw new \RuntimeException('SMTP từ chối yêu cầu với mã ' . $status . '.');
        }
        return $response;
    }

    private function encodedHeader(string $value): string
    {
        return '=?UTF-8?B?' . base64_encode(str_replace(["\r", "\n"], '', $value)) . '?=';
    }

    public static function logFailure(string $orderCode, Throwable $error): void
    {
        try {
            $directory = dirname(__DIR__, 2) . '/storage/logs';
            if (!is_dir($directory)) @mkdir($directory, 0775, true);
            $path = $directory . '/mail.log';
            $message = sprintf("[%s] Order %s: %s\n", date('c'), preg_replace('/[^A-Za-z0-9-]/', '', $orderCode), $error->getMessage());
            @file_put_contents($path, $message, FILE_APPEND | LOCK_EX);
        } catch (Throwable) {
            // Logging must never interfere with the already committed order.
        }
    }
}
