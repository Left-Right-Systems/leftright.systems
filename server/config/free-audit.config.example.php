<?php
// Copy outside the public web root, set FREE_AUDIT_PRIVATE_CONFIG to this path,
// and replace placeholders locally. Never commit the populated file.
return array(
    'private_dir' => '/absolute/path/outside/public-web-root/leftright-free-audit',
    'allowed_origins' => array(
        'https://leftright.systems',
        'https://www.leftright.systems',
        'http://localhost:8000'
    ),
    'smtp' => array(
        'host' => 'smtp.example.invalid',
        'port' => 587,
        'encryption' => 'starttls',
        'username' => 'SMTP_USERNAME_PLACEHOLDER',
        'password' => 'SMTP_PASSWORD_PLACEHOLDER'
    ),
    'mock_smtp' => false,
    'mock_result' => 'accepted'
);
