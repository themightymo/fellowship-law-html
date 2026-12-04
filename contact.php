<?php
// Handles the form on contact.html: validates it and emails it to the firm.

const TO_EMAIL   = 'molszewska@fellowship.law';
const FROM_EMAIL = 'noreply@fellowshiplaw.notstaging.dev';

function back($ok) {
    header('Location: contact.html?' . ($ok ? 'sent=1' : 'error=1'), true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.html', true, 303);
    exit;
}

// Honeypot: real visitors never see or fill this field. Pretend success for bots.
if (!empty($_POST['website'])) {
    back(true);
}

function field($key, $max) {
    $v = isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
    return mb_substr($v, 0, $max);
}
// Strip line breaks so a value can never add mail headers.
function one_line($v) {
    return trim(preg_replace('/[\r\n\t]+/', ' ', $v));
}

$name    = one_line(field('name', 100));
$email   = one_line(field('email', 200));
$phone   = one_line(field('phone', 40));
$message = field('message', 5000);
$ack     = !empty($_POST['ack']);

if ($name === '' || $message === '' || !$ack || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    back(false);
}

$subject = 'Website inquiry from ' . $name;
$body = "New message from the Fellowship Law website contact form.\n\n"
      . "Name:  $name\n"
      . "Email: $email\n"
      . 'Phone: ' . ($phone !== '' ? $phone : '(not given)') . "\n\n"
      . "How can we help?\n"
      . "----------------\n"
      . $message . "\n\n"
      . "The sender confirmed they read the disclaimer (no attorney-client relationship).\n"
      . 'Sent ' . date('Y-m-d H:i T') . ' from ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown IP') . "\n";

$headers = [
    'From: Fellowship Law Website <' . FROM_EMAIL . '>',
    'Reply-To: =?UTF-8?B?' . base64_encode($name) . '?= <' . $email . '>',
    'Content-Type: text/plain; charset=UTF-8',
];

$encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
$sent = mail(TO_EMAIL, $encodedSubject, $body, implode("\r\n", $headers), '-f' . FROM_EMAIL);

back($sent);
