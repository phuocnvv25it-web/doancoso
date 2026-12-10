<?php

return [
    'enabled' => filter_var(getenv('MAIL_ENABLED') ?: 'false', FILTER_VALIDATE_BOOLEAN),
    'driver' => strtolower(trim(getenv('MAIL_DRIVER') ?: 'mail')),
    'from_address' => getenv('MAIL_FROM_ADDRESS') ?: 'contact@danangpc.vn',
    'from_name' => getenv('MAIL_FROM_NAME') ?: 'DaNang PC',
    'reply_to' => getenv('MAIL_REPLY_TO') ?: '',
    'smtp' => [
        'host' => getenv('MAIL_HOST') ?: '',
        'port' => (int)(getenv('MAIL_PORT') ?: 587),
        'username' => getenv('MAIL_USERNAME') ?: '',
        'password' => getenv('MAIL_PASSWORD') ?: '',
        'encryption' => strtolower(getenv('MAIL_ENCRYPTION') ?: 'tls'), // tls, ssl, or none
        'auth' => filter_var(getenv('MAIL_AUTH') === false ? 'true' : getenv('MAIL_AUTH'), FILTER_VALIDATE_BOOLEAN),
        'timeout' => (int)(getenv('MAIL_TIMEOUT') ?: 12),
    ],
];
