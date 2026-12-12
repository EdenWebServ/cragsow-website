<?php
// Crag Sow booking enquiry handler. Sends the enquiry to bookings@cragsow.com
// and a confirmation copy to the sender. Works on any host with PHP mail().
// Set FROM_ADDRESS to a real mailbox or alias on cragsow.com so mail passes SPF/DKIM.

const TO_ADDRESS   = 'bookings@cragsow.com';
const FROM_ADDRESS = 'noreply@cragsow.com';
const FROM_NAME    = 'Crag Sow website';
const THANKS_URL   = 'contact.html?sent=1';

$wantsJson = stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false;

function done(bool $ok, string $error = '', int $code = 200): void {
    global $wantsJson;
    if ($wantsJson) {
        http_response_code($ok ? 200 : $code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'error' => $error]);
    } elseif ($ok) {
        header('Location: ' . THANKS_URL, true, 303);
    } else {
        http_response_code($code);
        header('Content-Type: text/plain; charset=utf-8');
        echo $error . " Please email " . TO_ADDRESS . " instead.";
    }
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') done(false, 'Method not allowed.', 405);

function field(string $k, int $max = 200): string {
    $v = trim((string)($_POST[$k] ?? ''));
    $v = str_replace(["\r", "\0"], '', $v);
    return mb_substr($v, 0, $max);
}
function line(string $v): string { return str_replace("\n", ' ', $v); }

// Spam traps: hidden field must be empty, and the form must have been open for 3+ seconds.
if (field('website') !== '') done(true);
$t = (int)field('t', 20);
if ($t > 0 && (round(microtime(true) * 1000) - $t) < 3000) done(true);

$name    = line(field('name', 100));
$email   = line(field('email', 150));
$phone   = line(field('phone', 40));
$org     = line(field('org', 150));
$type    = line(field('type', 60));
$date    = line(field('date', 20));
$town    = line(field('town', 100));
$slot    = line(field('slot', 100));
$crowd   = line(field('crowd', 40));
$budget  = line(field('budget', 40));
$message = field('message', 5000);
$consent = field('consent', 5);

if ($name === '' || $org === '' || $type === '' || $message === '') done(false, 'Please fill in all the required fields.', 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) done(false, 'Please check your email address.', 422);
if ($consent !== 'yes') done(false, 'Please tick the box to agree to the privacy policy.', 422);
$types = ['Club night','Festival','Private or corporate event','Radio or guest mix','Press or interview','Other'];
if (!in_array($type, $types, true)) done(false, 'Please choose a type of enquiry.', 422);

$rows = [
    'Name' => $name, 'Email' => $email, 'Phone' => $phone, 'Promoter or venue' => $org,
    'Type of enquiry' => $type, 'Event date' => $date, 'Town or city' => $town,
    'Set time and length' => $slot, 'Expected crowd' => $crowd, 'Fee or budget' => $budget,
];
$summary = '';
foreach ($rows as $k => $v) { if ($v !== '') $summary .= str_pad($k . ':', 22) . $v . "\n"; }
$summary .= "\nMessage:\n" . $message . "\n";

function enc(string $s): string { return '=?UTF-8?B?' . base64_encode($s) . '?='; }
$baseHeaders = "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n"
             . 'From: ' . enc(FROM_NAME) . ' <' . FROM_ADDRESS . ">\r\n";

// 1. Enquiry to bookings
$subject = enc("Booking enquiry: $type, $org" . ($date !== '' ? ", $date" : ''));
$body = "New booking enquiry from cragsow.com\n\n" . $summary
      . "\nSent " . date('j M Y, H:i') . " (consent to privacy policy: yes)\n";
$sent = mail(TO_ADDRESS, $subject, $body, $baseHeaders . 'Reply-To: ' . enc($name) . " <$email>\r\n", '-f' . FROM_ADDRESS);
if (!$sent) done(false, "Sorry, that didn't send.", 500);

// 2. Confirmation to the sender
$reply = "Hi $name,\n\nThanks for your enquiry. Linsey will be in touch within 48 hours.\n\n"
       . "Here's a copy of what you sent:\n\n" . $summary
       . "\nCrag Sow\nbookings@cragsow.com · cragsow.com · @cragsow\n\n"
       . "Privacy policy: https://cragsow.com/privacy-policy\n";
@mail($email, enc('Thanks for your enquiry, Crag Sow'), $reply, $baseHeaders . 'Reply-To: ' . TO_ADDRESS . "\r\n", '-f' . FROM_ADDRESS);

done(true);
