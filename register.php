<?php
session_start();

$errors = [];
$name = '';
$email = '';
$age = '';
$gender = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $age = trim($_POST['age'] ?? '');
    $gender = $_POST['gender'] ?? '';

    if ($name === '') {
        $errors['name'] = 'Full name is required.';
    }

    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must contain at least 6 characters.';
    }

    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($password !== $confirmPassword) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if ($age === '') {
        $errors['age'] = 'Age is required.';
    } elseif (!ctype_digit($age) || (int) $age < 10 || (int) $age > 100) {
        $errors['age'] = 'Age must be between 10 and 100.';
    }

    if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
        $errors['gender'] = 'Please select a gender.';
    }

    if (count($errors) === 0) {
        $_SESSION['registration'] = [
            'name' => $name,
            'email' => $email,
            'age' => (int) $age,
            'gender' => $gender,
        ];
        unset($_SESSION['survey']);

        header('Location: survey.php');
        exit;
    }
}

function escapeValue(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function fieldError(array $errors, string $field): string
{
    return isset($errors[$field]) ? escapeValue($errors[$field]) : '';
}

function invalidClass(array $errors, string $field): string
{
    return isset($errors[$field]) ? 'invalid' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | Survey Application</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="page-shell">
    <header class="topbar">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">R</div>
            <div>
                <p class="brand-name">Registration</p>
                <p class="brand-subtitle">INS3064 · Homework 3</p>
            </div>
        </div>
        <nav class="stepper" aria-label="Registration progress">
            <span class="step active" aria-current="step">1</span>
            <span class="step-line" aria-hidden="true"></span>
            <span class="step">2</span>
            <span class="step-line" aria-hidden="true"></span>
            <span class="step">3</span>
        </nav>
    </header>

    <main class="card">
        <div class="card-header">
            <p class="eyebrow">Step one of three</p>
            <h1>Create your account</h1>
            <p class="subtitle">Enter your basic information to begin the survey.</p>
        </div>

        <?php if (count($errors) > 0): ?>
            <div class="alert" role="alert">Please correct the highlighted fields below.</div>
        <?php endif; ?>

        <form class="form-body" method="post" action="register.php" novalidate>
            <div class="form-grid">
                <div class="field">
                    <label for="name">Full name</label>
                    <input class="<?= invalidClass($errors, 'name') ?>" id="name" name="name" type="text" required value="<?= escapeValue($name) ?>" autocomplete="name">
                    <span class="error" id="name-error"><?= fieldError($errors, 'name') ?></span>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input class="<?= invalidClass($errors, 'email') ?>" id="email" name="email" type="email" required value="<?= escapeValue($email) ?>" autocomplete="email">
                    <span class="error" id="email-error"><?= fieldError($errors, 'email') ?></span>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input class="<?= invalidClass($errors, 'password') ?>" id="password" name="password" type="password" minlength="6" required autocomplete="new-password">
                    <span class="error" id="password-error"><?= fieldError($errors, 'password') ?></span>
                </div>

                <div class="field">
                    <label for="confirm_password">Confirm password</label>
                    <input class="<?= invalidClass($errors, 'confirm_password') ?>" id="confirm_password" name="confirm_password" type="password" minlength="6" required autocomplete="new-password">
                    <span class="error" id="confirm-password-error"><?= fieldError($errors, 'confirm_password') ?></span>
                </div>

                <div class="field">
                    <label for="age">Age</label>
                    <input class="<?= invalidClass($errors, 'age') ?>" id="age" name="age" type="number" min="10" max="100" required value="<?= escapeValue($age) ?>" inputmode="numeric">
                    <span class="error" id="age-error"><?= fieldError($errors, 'age') ?></span>
                </div>

                <fieldset class="field" style="border: 0; padding: 0; margin: 0;">
                    <legend class="legend">Gender</legend>
                    <div class="option-row">
                        <?php foreach (['Male', 'Female', 'Other'] as $option): ?>
                            <div class="option">
                                <input id="gender-<?= strtolower($option) ?>" name="gender" type="radio" value="<?= $option ?>" <?= $gender === $option ? 'checked' : '' ?>>
                                <label for="gender-<?= strtolower($option) ?>"><?= $option ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <span class="error" id="gender-error"><?= fieldError($errors, 'gender') ?></span>
                </fieldset>
            </div>

            <div class="actions">
                <button class="button" type="submit">Continue to survey <span aria-hidden="true">→</span></button>
            </div>
        </form>
    </main>
</div>
</body>
</html>
