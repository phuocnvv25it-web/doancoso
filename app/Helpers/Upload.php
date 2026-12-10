<?php
namespace App\Helpers;

use RuntimeException;

class Upload
{
    public static function store(array $file, string $folder, array $mimeExtensions, int $maxBytes, string $prefix = 'file'): string
    {
        if (!preg_match('/^[a-z0-9_-]+$/i', $folder)) {
            throw new RuntimeException('Thư mục tải tệp không hợp lệ.');
        }

        $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException(self::uploadErrorMessage($error));
        }

        $tmpName = (string)($file['tmp_name'] ?? '');
        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            throw new RuntimeException('Không thể xác thực tệp vừa tải lên. Vui lòng thử lại.');
        }

        $size = (int)($file['size'] ?? 0);
        if ($size <= 0 || $size > $maxBytes) {
            throw new RuntimeException('Kích thước tệp không hợp lệ hoặc vượt quá giới hạn cho phép.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpName);
        if (!is_string($mime) || !isset($mimeExtensions[$mime])) {
            throw new RuntimeException('Định dạng tệp không được hỗ trợ.');
        }

        $extension = $mimeExtensions[$mime];
        $directory = dirname(__DIR__, 2) . '/public/uploads/' . $folder;
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('Không thể tạo thư mục lưu tệp tải lên.');
        }

        $filename = preg_replace('/[^a-z0-9_-]/i', '', $prefix) . '_' . bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = $directory . '/' . $filename;
        if (!move_uploaded_file($tmpName, $destination)) {
            throw new RuntimeException('Không thể lưu tệp tải lên. Vui lòng kiểm tra quyền ghi thư mục uploads.');
        }

        return $filename;
    }

    public static function delete(string $filename, string $folder): void
    {
        if (!preg_match('/^[a-z0-9_-]+$/i', $folder) || basename($filename) !== $filename || $filename === '') {
            return;
        }

        $directory = realpath(dirname(__DIR__, 2) . '/public/uploads/' . $folder);
        $path = realpath(dirname(__DIR__, 2) . '/public/uploads/' . $folder . '/' . $filename);
        if ($directory !== false && $path !== false && str_starts_with($path, $directory . DIRECTORY_SEPARATOR) && is_file($path)) {
            @unlink($path);
        }
    }

    public static function requestExceedsPostMaxSize(): bool
    {
        $contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
        $maxBytes = self::iniBytes((string)ini_get('post_max_size'));
        return $contentLength > 0 && $maxBytes > 0 && $contentLength > $maxBytes;
    }

    private static function uploadErrorMessage(int $error): string
    {
        return match ($error) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Tệp tải lên vượt quá giới hạn PHP cho phép. Hãy tăng upload_max_filesize và post_max_size trong php.ini rồi khởi động lại máy chủ.',
            UPLOAD_ERR_PARTIAL => 'Tệp chỉ được tải lên một phần. Vui lòng thử lại.',
            UPLOAD_ERR_NO_FILE => 'Vui lòng chọn tệp cần tải lên.',
            UPLOAD_ERR_NO_TMP_DIR => 'Máy chủ chưa cấu hình thư mục tạm để nhận tệp.',
            UPLOAD_ERR_CANT_WRITE => 'Máy chủ không thể ghi tệp tải lên.',
            UPLOAD_ERR_EXTENSION => 'Một tiện ích PHP đã từ chối tệp tải lên.',
            default => 'Đã xảy ra lỗi khi tải tệp lên. Vui lòng thử lại.',
        };
    }

    private static function iniBytes(string $value): int
    {
        $value = trim($value);
        if ($value === '') return 0;
        $unit = strtolower(substr($value, -1));
        $number = (float)$value;
        return (int)match ($unit) {
            'g' => $number * 1024 * 1024 * 1024,
            'm' => $number * 1024 * 1024,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
