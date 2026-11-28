<?php
declare(strict_types=1);

/**
* ITCS333 A4 starter — contact form.
* Requirements (see README rubric):
*   - GET: render the form
*   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
*   - invalid POST: re-render with inline errors + repopulated fields (200)
*   - valid POST: redirect (302/303) to a success page (PRG)
*   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$errors = [];
$values = [
    'name' => '',
    'email' => '',
    'message' => '',
];

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    $values['name'] = isset($_POST['name']) && is_string($_POST['name']) ? $_POST['name'] : '';
    $values['email'] = isset($_POST['email']) && is_string($_POST['email']) ? $_POST['email'] : '';
    $values['message'] = isset($_POST['message']) && is_string($_POST['message']) ? $_POST['message'] : '';

    if (!validate_required($values['name']) || !validate_length($values['name'], 2, 60)) {
        $errors['name'] = 'Name is required and must be between 2 and 60 characters.';
    }

    if (!validate_required($values['email']) || !validate_email($values['email'])) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!validate_required($values['message']) || !validate_length($values['message'], 10, 1000)) {
        $errors['message'] = 'Message is required and must be between 10 and 1000 characters.';
    }

    if (empty($errors)) {
        $_SESSION['flash_success'] = 'Thank you! Your message has been sent.';
        header('Location: index.php?submitted=1', true, 303);
        exit;
    }

    http_response_code(200);
}

$flashSuccess = '';
if (isset($_GET['submitted']) && $_GET['submitted'] === '1' && isset($_SESSION['flash_success']) && is_string($_SESSION['flash_success'])) {
    $flashSuccess = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <?php if ($flashSuccess !== ''): ?>
    <p><?= h($flashSuccess) ?></p>
  <?php endif; ?>
  <form method="post" action="index.php">
    <label>Name <input type="text" name="name" value="<?= h($values['name']) ?>"></label>
    <?php if (isset($errors['name'])): ?>
      <span><?= h($errors['name']) ?></span>
    <?php endif; ?>
    <br>
    <label>Email <input type="email" name="email" value="<?= h($values['email']) ?>"></label>
    <?php if (isset($errors['email'])): ?>
      <span><?= h($errors['email']) ?></span>
    <?php endif; ?>
    <br>
    <label>Message <textarea name="message"><?= h($values['message']) ?></textarea></label>
    <?php if (isset($errors['message'])): ?>
      <span><?= h($errors['message']) ?></span>
    <?php endif; ?>
    <br>
    <button type="submit">Send</button>
  </form>
</body>
</html>