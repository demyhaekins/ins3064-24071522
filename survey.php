<?php
session_start();

if (!isset($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$experienceLevels = ['Beginner', 'Intermediate', 'Advanced'];
$interestOptions = ['Web Development', 'Mobile Apps', 'Data Science', 'Cybersecurity', 'AI/ML', 'Game Development'];

$language = $_SESSION['survey']['language'] ?? '';
$experience = $_SESSION['survey']['experience'] ?? '';
$interests = $_SESSION['survey']['interests'] ?? [];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language = $_POST['language'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $interests = is_array($_POST['interests'] ?? null) ? $_POST['interests'] : [];

    $interests = array_values(array_filter($interests, static fn($interest) => in_array($interest, $GLOBALS['interestOptions'], true)));

    if (!in_array($language, $languages, true)) {
        $errors['language'] = 'Please select a programming language.';
    }

    if (!in_array($experience, $experienceLevels, true)) {
        $errors['experience'] = 'Please select an experience level.';
    }

    if (count($interests) === 0) {
        $errors['interests'] = 'Select at least one interest.';
    }

    if (count($errors) === 0) {
        $_SESSION['survey'] = [
            'language' => $language,
            'experience' => $experience,
            'interests' => $interests,
        ];

        header('Location: summary.php');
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Survey | Registration Application</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="page-shell">
    <header class="topbar">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">S</div>
            <div>
                <p class="brand-name">Survey</p>
                <p class="brand-subtitle">INS3064 · Homework 3</p>
            </div>
        </div>
        <nav class="stepper" aria-label="Registration progress">
            <span class="step">1</span>
            <span class="step-line" aria-hidden="true"></span>
            <span class="step active" aria-current="step">2</span>
            <span class="step-line" aria-hidden="true"></span>
            <span class="step">3</span>
        </nav>
    </header>

    <main class="card">
        <div class="card-header">
            <p class="eyebrow">Step two of three</p>
            <h1>Tell us about your interests</h1>
            <p class="subtitle">Choose the language and areas you are most curious about.</p>
        </div>

        <?php if (count($errors) > 0): ?>
            <div class="alert" role="alert">Please complete the highlighted survey fields.</div>
        <?php endif; ?>

        <form class="form-body" method="post" action="survey.php" novalidate>
            <div class="form-grid">
                <div class="field full">
                    <label for="language">Favorite programming language</label>
                    <select id="language" name="language" class="<?= isset($errors['language']) ? 'invalid' : '' ?>" required>
                        <option value="">Select a language</option>
                        <?php foreach ($languages as $option): ?>
                            <option value="<?= escapeValue($option) ?>" <?= $language === $option ? 'selected' : '' ?>><?= escapeValue($option) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span class="error"><?= fieldError($errors, 'language') ?></span>
                </div>

                <fieldset class="field full" style="border: 0; padding: 0; margin: 0;">
                    <legend class="legend">Experience level</legend>
                    <div class="option-row">
                        <?php foreach ($experienceLevels as $option): ?>
                            <div class="option">
                                <input id="experience-<?= strtolower($option) ?>" name="experience" type="radio" value="<?= escapeValue($option) ?>" <?= $experience === $option ? 'checked' : '' ?>>
                                <label for="experience-<?= strtolower($option) ?>"><?= escapeValue($option) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <span class="error"><?= fieldError($errors, 'experience') ?></span>
                </fieldset>

                <fieldset class="field full" style="border: 0; padding: 0; margin: 0;">
                    <legend class="legend">Interests — select at least one</legend>
                    <div class="checkbox-grid">
                        <?php foreach ($interestOptions as $option): ?>
                            <div class="option">
                                <input id="interest-<?= md5($option) ?>" name="interests[]" type="checkbox" value="<?= escapeValue($option) ?>" <?= in_array($option, $interests, true) ? 'checked' : '' ?>>
                                <label for="interest-<?= md5($option) ?>"><?= escapeValue($option) ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <span class="error"><?= fieldError($errors, 'interests') ?></span>
                </fieldset>
            </div>

            <div class="actions">
                <a class="button secondary" href="register.php">Back</a>
                <button class="button" type="submit">Review my answers <span aria-hidden="true">→</span></button>
            </div>
        </form>
    </main>
</div>
</body>
</html>
