<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

$name = '';
$email = '';
$message = '';
$errors = [];

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    
    if (!validate_required($name)) {
    $errors['name'] = 'Name is required.';
} elseif (!validate_length($name, 2, 60)) {
    $errors['name'] = 'Invalid name: must be between 2 and 60 characters.';
}

if (!validate_email($email)) {
    $errors['email'] = 'Invalid email address.';
}

if (!validate_required($message)) {
    $errors['message'] = 'Message is required.';
} elseif (!validate_length($message, 10, 1000)) {
    $errors['message'] = 'Message is too short or too long.';
}

    if (empty($errors)) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
}

$success = $method === 'GET' && ($_GET['success'] ?? '') === '1';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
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

    <?php if ($success): ?>
        <p>Thank you! Your message was submitted successfully.</p>
    <?php endif; ?>

    <form method="post" action="index.php">

        <label for="name">Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="<?= e($name) ?>"
        >
        <?php if (isset($errors['name'])): ?>
            <p><?= e($errors['name']) ?></p>
        <?php endif; ?>

        <br>

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= e($email) ?>"
        >
        <?php if (isset($errors['email'])): ?>
            <p><?= e($errors['email']) ?></p>
        <?php endif; ?>

        <br>

        <label for="message">Message</label>
        <textarea
            id="message"
            name="message"
        ><?= e($message) ?></textarea>
        <?php if (isset($errors['message'])): ?>
            <p><?= e($errors['message']) ?></p>
        <?php endif; ?>

        <br>

        <button type="submit">Send</button>

    </form>

</body>
</html>
