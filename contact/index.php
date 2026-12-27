<?php
require_once __DIR__ . '/../includes/config.php';
$old = $errors = [];
$failed = false;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach (['name' => 150, 'email' => 150, 'company' => 150, 'message' => 5000] as $k => $max) {
        $v = is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
        $v = mb_substr(mb_scrub($v, 'UTF-8'), 0, $max, 'UTF-8');
        // Single-line fields must never carry line breaks into the email.
        $old[$k] = $k === 'message' ? $v : trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $v));
    }
    if ($old['name'] === '') $errors['name'] = 'Enter your name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter an email address we can reply to, like name@company.com.';
    if (mb_strlen($old['message'], 'UTF-8') < 10) $errors['message'] = 'Tell us a little more about what you need.';

    if (!$errors) {
        $ok = true;
        if (($_POST['website'] ?? '') === '') { // Hidden field: only bots fill it in.
            $body = "Name: {$old['name']}\nEmail: {$old['email']}\nCompany: {$old['company']}\n\n{$old['message']}\n";
            $ok = mail(CONTACT_EMAIL, 'New enquiry from grozex.com', $body, [
                'From' => SITE_NAME . ' website <' . MAIL_FROM . '>',
                'Reply-To' => $old['email'],
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }
        if ($ok) {
            header('Location: /contact/?sent=1', true, 303);
            exit;
        }
        $failed = true;
        http_response_code(500);
    } else {
        http_response_code(422);
    }
}
$sent = isset($_GET['sent']) && !$old;
$title = $sent ? 'Enquiry sent' : 'Contact';
$description = 'Tell Grozex about the software, SaaS, API or SEO work you need.';
$path = '/contact/';
$noindex = $sent;
require __DIR__ . '/../includes/header.php';
?>
<?php if ($sent): ?>
<div class="wrap page-head">
  <h1>Enquiry sent</h1>
  <p>Thank you. We’ll reply to the email address you gave us.</p>
  <p><a href="/work/">See our work</a></p>
</div>
<?php else: ?>
<div class="wrap split contact-page">
  <div class="page-head">
    <h1>Tell us what you need</h1>
    <p>A few sentences are enough. We’ll reply by email with questions or a proposed scope.</p>
    <p>You can also write to <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a>.</p>
    <p><strong>Office</strong><br><?= e(ADDRESS) ?></p>
  </div>
  <div>
<?php if ($failed): ?>
    <p class="alert" role="alert">Your enquiry wasn’t sent. Your text is still below. Try again, or email it to <a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a>.</p>
<?php elseif ($errors): ?>
    <p class="alert" role="alert">Your enquiry wasn’t sent yet. Check the marked fields below.</p>
<?php endif ?>
    <?php require __DIR__ . '/../includes/contact-form.php' ?>
  </div>
</div>
<?php endif ?>
<?php require __DIR__ . '/../includes/footer.php';
