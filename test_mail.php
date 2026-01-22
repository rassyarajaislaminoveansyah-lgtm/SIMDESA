<?php

require __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;

// Load .env manually to be safe
$env = file_get_contents(__DIR__ . '/.env');
preg_match('/MAIL_HOST=(.*)/', $env, $host);
preg_match('/MAIL_PORT=(.*)/', $env, $port);
preg_match('/MAIL_USERNAME=(.*)/', $env, $user);
preg_match('/MAIL_PASSWORD=(.*)/', $env, $pass);

$transport = Transport::fromDsn(sprintf(
    'smtp://%s:%s@%s:%s',
    urlencode(trim($user[1] ?? '')),
    urlencode(trim($pass[1] ?? '')),
    trim($host[1] ?? ''),
    trim($port[1] ?? '')
));

$mailer = new Mailer($transport);

$email = (new Email())
    ->from('test@simdesa.test')
    ->to(trim($user[1] ?? ''))
    ->subject('SMTP Test')
    ->text('Koneksi SMTP Berhasil!');

try {
    $mailer->send($email);
    echo "SUCCESS: Email terkirim!\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
