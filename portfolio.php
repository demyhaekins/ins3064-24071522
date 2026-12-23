<?php
// ===== Personal data (edit this part) =====
date_default_timezone_set('Asia/Ho_Chi_Minh'); // show Hanoi time

$firstName = 'Demilade';
$lastName  = 'Akinyooye';
$fullName  = $firstName . ' ' . $lastName;      // concatenation
$studentId = '24071522';
$major     = 'Computer Science';
$school    = 'VNU International School, Hanoi';

$bio = "I'm a $major student at $school. "      // interpolation
     . "I also teach English to young learners and create content on TikTok.";

$education = [
    ['place' => $school,              'detail' => "BSc $major", 'years' => '2024 – present'],
    ['place' => 'isasi senior high school', 'detail' => 'High school', 'years' => '[Start – end]'],
];

// Skill => level (change these to match how you rate yourself)
$skills = [
    'HTML & CSS' => 'Intermediate',
    'JavaScript' => 'Beginner',
    'Python'     => 'Intermediate',
    'PHP'        => 'Beginner',
];

$hobbies = [
    '🎬' => 'Making TikTok videos',
    '🧑‍🏫' => 'Teaching young learners',
    '🎉' => 'Organising student events',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= "$fullName | Portfolio" ?></title>
    <style>
        :root {
            --main: #1f4e5f;
            --accent: #e0a100;
            --bg: #eef4f5;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 24px 16px;
            font-family: "Segoe UI", Arial, sans-serif;
            line-height: 1.6;
            background: var(--bg);
            color: #222;
        }
        .page { max-width: 720px; margin: 0 auto; }
        header {
            background: var(--main);
            color: #fff;
            text-align: center;
            padding: 32px 20px;
            border-radius: 12px;
        }
        .photo {
            width: 120px;
            height: 120px;
            margin: 0 auto 12px;
            border: 4px solid var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 56px;
        }
        h1 { margin: 0; }
        h2 {
            margin-top: 0;
            color: var(--main);
            border-bottom: 3px solid var(--accent);
            padding-bottom: 4px;
        }
        section {
            background: #fff;
            margin-top: 20px;
            padding: 20px 24px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }
        ul { list-style: none; padding: 0; margin: 0; }
        li { padding: 6px 0; }
        .skill { display: flex; justify-content: space-between; }
        .level { color: var(--main); font-weight: bold; }
        footer { text-align: center; margin-top: 20px; font-size: 14px; color: #555; }
    </style>
</head>
<body>
<div class="page">

    <!-- Personal information -->
    <header>
        <div class="photo" role="img" aria-label="Profile photo placeholder">👤</div>
        <h1><?= $fullName ?></h1>
        <p><?= "Student ID: $studentId" ?></p>
    </header>

    <main>
        <section>
            <h2>About me</h2>
            <p><?= $bio ?></p>
        </section>

        <!-- Education -->
        <section>
            <h2>🎓 Education</h2>
            <ul>
                <?php foreach ($education as $item): ?>
                    <li>
                        <strong><?= $item['place'] ?></strong><br>
                        <?= $item['detail'] . ' (' . $item['years'] . ')' ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- Technical skills -->
        <section>
            <h2>💻 Technical skills</h2>
            <ul>
                <?php foreach ($skills as $skill => $level): ?>
                    <li class="skill">
                        <span><?= htmlspecialchars($skill) ?></span>
                        <span class="level"><?= $level ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <!-- Hobbies -->
        <section>
            <h2>Hobbies and interests</h2>
            <ul>
                <?php foreach ($hobbies as $icon => $hobby): ?>
                    <li><?= "$icon $hobby" ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

    <!-- Dynamic timestamp -->
    <footer>
        Last updated: <?= date('d M Y, H:i') ?>
    </footer>

</div>
</body>
</html>