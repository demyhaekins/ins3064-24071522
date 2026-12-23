<?php
session_start();

if (!isset($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

if (!isset($_SESSION['survey'])) {
    header('Location: survey.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['start_over'])) {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
    header('Location: register.php');
    exit;
}

$registration = $_SESSION['registration'];
$survey = $_SESSION['survey'];

function escapeValue(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Summary | Registration Application</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="page-shell">
    <header class="topbar">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">D</div>
            <div>
                <p class="brand-name">Summary</p>
                <p class="brand-subtitle">INS3064 · Homework 3</p>
            </div>
        </div>
        <nav class="stepper" aria-label="Registration progress">
            <span class="step">1</span>
            <span class="step-line" aria-hidden="true"></span>
            <span class="step">2</span>
            <span class="step-line" aria-hidden="true"></span>
            <span class="step active" aria-current="step">3</span>
        </nav>
    </header>

    <main class="card">
        <div class="card-header">
            <p class="eyebrow">Step three of three</p>
            <h1>Submission summary</h1>
        </div>

        <div class="summary-body">
            <div class="thank-you">
                <div>
                    <h2>Thank you, <?= escapeValue((string) $registration['name']) ?>.</h2>
                    <p>Your registration and survey responses have been received.</p>
                </div>
                <form method="post" action="summary.php">
                    <button class="button secondary" type="submit" name="start_over" value="1">Start over</button>
                </form>
            </div>

            <div class="summary-grid">
                <section class="summary-section">
                    <h2>Registration details</h2>
                    <dl class="detail-list">
                        <div class="detail-row">
                            <dt>Full name</dt>
                            <dd><?= escapeValue((string) $registration['name']) ?></dd>
                        </div>
                        <div class="detail-row">
                            <dt>Email</dt>
                            <dd><?= escapeValue((string) $registration['email']) ?></dd>
                        </div>
                        <div class="detail-row">
                            <dt>Age</dt>
                            <dd><?= escapeValue((string) $registration['age']) ?></dd>
                        </div>
                        <div class="detail-row">
                            <dt>Gender</dt>
                            <dd><?= escapeValue((string) $registration['gender']) ?></dd>
                        </div>
                    </dl>
                </section>

                <section class="summary-section">
                    <h2>Survey responses</h2>
                    <dl class="detail-list">
                        <div class="detail-row">
                            <dt>Language</dt>
                            <dd><?= escapeValue((string) $survey['language']) ?></dd>
                        </div>
                        <div class="detail-row">
                            <dt>Experience</dt>
                            <dd><?= escapeValue((string) $survey['experience']) ?></dd>
                        </div>
                        <div class="detail-row">
                            <dt>Interests</dt>
                            <dd><?= escapeValue(implode(', ', $survey['interests'])) ?></dd>
                        </div>
                    </dl>
                </section>
            </div>
        </div>
    </main>
</div>
</body>
</html>
