<?php
$assessmentCount = 4;
$submitted = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$students = [];
$results = [];
$errors = [];

if ($submitted) {
    $postedStudents = $_POST['students'] ?? [];
    if (is_array($postedStudents)) {
        foreach ($postedStudents as $student) {
            if (!is_array($student)) {
                continue;
            }

            $name = trim(is_scalar($student['name'] ?? null) ? (string) $student['name'] : '');
            $postedScores = is_array($student['scores'] ?? null) ? $student['scores'] : [];
            $scores = [];
            for ($index = 0; $index < $assessmentCount; $index++) {
                $value = $postedScores[$index] ?? '';
                $scores[] = is_scalar($value) ? trim((string) $value) : '';
            }

            if ($name === '' && count(array_filter($scores, static fn($score) => $score !== '')) === 0) {
                continue;
            }

            $students[] = ['name' => $name, 'scores' => $scores];
            if ($name === '') {
                $errors[] = 'Add a name for every row that contains scores.';
                continue;
            }

            $numericScores = [];
            foreach ($scores as $score) {
                if ($score === '' || !is_numeric($score) || (float) $score < 0 || (float) $score > 100) {
                    $errors[] = 'Enter a score from 0 to 100 for each assessment.';
                    break;
                }
                $numericScores[] = (float) $score;
            }

            if (count($numericScores) === $assessmentCount) {
                $average = round(array_sum($numericScores) / $assessmentCount, 1);
                $grade = $average >= 90 ? 'A' : ($average >= 80 ? 'B' : ($average >= 70 ? 'C' : ($average >= 60 ? 'D' : 'F')));
                $results[] = [
                    'name' => $name,
                    'scores' => $numericScores,
                    'average' => $average,
                    'highest' => max($numericScores),
                    'lowest' => min($numericScores),
                    'grade' => $grade,
                ];
            }
        }
    }

    if (count($students) === 0) {
        $errors[] = 'Enter at least one student before calculating grades.';
    }
    if (count($errors) > 0) {
        $results = [];
    } else {
        usort($results, static fn($left, $right) => ($right['average'] <=> $left['average']) ?: ($left['name'] <=> $right['name']));
    }
}

if (count($students) === 0) {
    $students = array_fill(0, 3, ['name' => '', 'scores' => array_fill(0, $assessmentCount, '')]);
}
$classAverage = count($results) > 0
    ? round(array_sum(array_column($results, 'average')) / count($results), 1)
    : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f3f6f1">
    <title>Gradebook | Student Grade Calculator</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --paper: #f3f6f1;
            --surface: #fff;
            --ink: #1b2826;
            --muted: #687773;
            --line: #dce5de;
            --green: #176b57;
            --green-dark: #104d40;
            --lime: #d8ee77;
            --coral: #bd5038;
            --soft-green: #e8f4ed;
            --danger-bg: #fff0ec;
            --danger-line: #efc2b6;
            --shadow: 0 16px 44px rgba(24, 53, 43, .07);
        }
        * { box-sizing: border-box; }
        body {
            min-width: 320px;
            margin: 0;
            padding: 28px 24px 48px;
            color: var(--ink);
            font-family: "DM Sans", "Segoe UI", sans-serif;
            background-color: var(--paper);
            background-image: linear-gradient(rgba(23, 107, 87, .035) 1px, transparent 1px), linear-gradient(90deg, rgba(23, 107, 87, .035) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        button, input { font: inherit; }
        button { cursor: pointer; }
        .page { width: min(1120px, 100%); margin: 0 auto; }
        .masthead { display: flex; align-items: center; gap: 13px; margin-bottom: 36px; padding-bottom: 20px; border-bottom: 1px solid var(--line); }
        .brand-mark { display: grid; width: 40px; height: 40px; place-items: center; border-radius: 8px; background: var(--green-dark); color: var(--lime); font-family: "Manrope", sans-serif; font-size: 20px; font-weight: 800; }
        .brand-name { margin: 0; font-size: 14px; font-weight: 700; }
        .brand-subtitle { margin: 2px 0 0; color: var(--muted); font-size: 12px; }
        .intro { margin-bottom: 28px; animation: enter .45s ease-out both; }
        .eyebrow { margin: 0 0 8px; color: var(--green); font-size: 11px; font-weight: 700; text-transform: uppercase; }
        h1, h2, h3, p { margin-top: 0; }
        h1 { margin-bottom: 0; font-family: "Manrope", sans-serif; font-size: 32px; line-height: 1.2; font-weight: 800; }
        .workspace { overflow: hidden; border: 1px solid rgba(220, 229, 222, .9); border-radius: 10px; background: var(--surface); box-shadow: var(--shadow); animation: enter .55s .06s ease-out both; }
        .entry-section { padding: 26px 28px 24px; }
        .section-heading { display: flex; align-items: center; justify-content: space-between; gap: 18px; margin-bottom: 18px; }
        .section-heading h2 { margin: 0; font-family: "Manrope", sans-serif; font-size: 19px; font-weight: 800; }
        .count-label { margin: 4px 0 0; color: var(--muted); font-size: 12px; }
        .button { display: inline-flex; min-height: 42px; align-items: center; justify-content: center; gap: 8px; padding: 0 15px; border: 1px solid transparent; border-radius: 6px; font-size: 13px; font-weight: 700; transition: background-color .16s ease, border-color .16s ease, transform .16s ease; }
        .button:hover { transform: translateY(-1px); }
        .button:focus-visible, input:focus-visible, .remove-button:focus-visible { outline: 3px solid rgba(23, 107, 87, .25); outline-offset: 2px; }
        .button-secondary { border-color: var(--line); background: #fff; color: var(--green-dark); }
        .button-secondary:hover { border-color: var(--green); background: #f6faf7; }
        .button-primary { min-width: 164px; background: var(--green-dark); color: #fff; }
        .button-primary:hover { background: var(--green); }
        .plus { color: var(--green); font-size: 20px; font-weight: 500; line-height: 1; }
        .rows { display: grid; gap: 10px; }
        .student-row { position: relative; display: grid; grid-template-columns: minmax(180px, 1.5fr) repeat(4, minmax(88px, .72fr)) 36px; align-items: end; gap: 12px; min-width: 0; margin: 0; padding: 14px 12px; border: 1px solid var(--line); border-radius: 6px; background: #fff; animation: enter .24s ease-out both; }
        .field { display: grid; min-width: 0; gap: 6px; }
        .field label { color: #596963; font-size: 11px; font-weight: 700; }
        .field input { width: 100%; height: 40px; padding: 0 10px; border: 1px solid #d7e1da; border-radius: 5px; background: #fbfcfa; color: var(--ink); font-size: 14px; transition: border-color .15s ease, box-shadow .15s ease, background .15s ease; }
        .field input:hover { border-color: #aebfb4; }
        .field input:focus { border-color: var(--green); background: #fff; box-shadow: 0 0 0 3px rgba(23, 107, 87, .1); outline: 0; }
        .field input::placeholder { color: #a2aea7; }
        .remove-button { display: grid; width: 34px; height: 34px; place-items: center; margin-bottom: 3px; border: 0; border-radius: 5px; background: transparent; color: #7a8982; font-size: 22px; line-height: 1; }
        .remove-button:hover { background: var(--danger-bg); color: var(--coral); }
        .form-footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-top: 16px; }
        .range-note { margin: 0; color: var(--muted); font-size: 12px; }
        .error-box { margin: 0 28px 20px; padding: 12px 15px; border: 1px solid var(--danger-line); border-radius: 6px; background: var(--danger-bg); color: #873a2a; font-size: 13px; }
        .error-box p { margin: 0; font-weight: 700; }
        .error-box ul { margin: 6px 0 0; padding-left: 18px; }
        .results-section { padding: 24px 28px 28px; border-top: 1px solid var(--line); background: #fbfcfa; }
        .results-heading { align-items: end; margin-bottom: 18px; }
        .results-heading h2 { margin-bottom: 0; }
        .summary { display: flex; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
        .summary-item { display: flex; align-items: baseline; gap: 7px; padding: 7px 10px; border: 1px solid var(--line); border-radius: 5px; background: #fff; }
        .summary-item span { color: var(--muted); font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .summary-item strong { font-family: "Manrope", sans-serif; font-size: 15px; }
        .result-list { display: grid; gap: 8px; }
        .result-row { display: grid; grid-template-columns: 38px minmax(145px, 1fr) minmax(100px, .65fr) minmax(180px, 1.1fr) minmax(92px, .55fr); align-items: center; gap: 15px; min-height: 76px; padding: 12px 15px; border: 1px solid var(--line); border-radius: 6px; background: #fff; animation: enter .3s ease-out both; }
        .rank { display: grid; width: 30px; height: 30px; place-items: center; border-radius: 50%; background: #edf2ee; color: #52625b; font-size: 12px; font-weight: 700; }
        .student-name { overflow-wrap: anywhere; margin: 0; font-size: 14px; font-weight: 700; }
        .metric-label { display: block; margin-bottom: 3px; color: var(--muted); font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .average-value { font-family: "Manrope", sans-serif; font-size: 20px; font-weight: 800; }
        .score-list { display: grid; grid-template-columns: repeat(4, minmax(32px, 1fr)); gap: 5px; }
        .score-chip { padding: 6px 4px; border-radius: 4px; background: #f0f4f0; color: #475750; font-size: 11px; font-weight: 700; text-align: center; }
        .range-values { display: flex; gap: 9px; color: #43544c; font-size: 12px; font-weight: 600; }
        .grade-badge { display: grid; width: 40px; height: 40px; place-items: center; justify-self: end; border-radius: 8px; background: var(--soft-green); color: var(--green-dark); font-family: "Manrope", sans-serif; font-size: 18px; font-weight: 800; }
        .grade-badge.grade-b { background: #eef2d3; color: #55641c; }
        .grade-badge.grade-c { background: #fff2d9; color: #8a5b12; }
        .grade-badge.grade-d { background: #fbe8dc; color: #91482c; }
        .grade-badge.grade-f { background: #f9e2df; color: #9e3529; }
        .empty-state { display: grid; min-height: 92px; place-items: center; border: 1px dashed #cbd7cf; border-radius: 6px; color: var(--muted); font-size: 13px; }
        .footer-note { margin: 16px 0 0; color: var(--muted); font-size: 11px; text-align: right; }
        .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; clip-path: inset(50%); }
        @keyframes enter { from { opacity: 0; transform: translateY(7px); } to { opacity: 1; transform: translateY(0); } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; } }
        @media (max-width: 900px) {
            body { padding-right: 18px; padding-left: 18px; }
            .student-row { grid-template-columns: minmax(150px, 1.2fr) repeat(4, minmax(68px, .7fr)) 34px; gap: 8px; padding: 12px 9px; }
            .result-row { grid-template-columns: 34px minmax(110px, 1fr) minmax(82px, .6fr) minmax(150px, 1fr) 42px; gap: 10px; padding-right: 11px; padding-left: 11px; }
        }
        @media (max-width: 680px) {
            body { padding: 18px 12px 32px; background-size: 22px 22px; }
            .masthead { margin-bottom: 27px; }
            .intro { margin-bottom: 20px; }
            h1 { font-size: 27px; }
            .entry-section { padding: 20px 15px; }
            .section-heading { align-items: flex-start; }
            .student-row { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 10px; padding: 14px 12px; }
            .student-field { grid-column: 1 / -1; padding-right: 39px; }
            .remove-button { position: absolute; top: 13px; right: 12px; margin: 0; }
            .field input { height: 42px; }
            .form-footer { align-items: stretch; flex-direction: column; }
            .form-footer .button { width: 100%; }
            .range-note { order: 1; text-align: center; }
            .error-box { margin-right: 15px; margin-left: 15px; }
            .results-section { padding: 20px 15px; }
            .results-heading { align-items: flex-start; flex-direction: column; }
            .summary { justify-content: flex-start; }
            .result-row { grid-template-columns: 34px minmax(0, 1fr) auto; gap: 10px; padding: 12px; }
            .average-block { grid-column: 2; }
            .score-block { grid-column: 1 / -1; }
            .range-block { grid-column: 1 / 3; }
            .grade-badge { grid-column: 3; grid-row: 1 / 3; }
        }
        @media (max-width: 380px) {
            .section-heading { flex-direction: column; }
            .summary-item { gap: 4px; padding: 7px; }
            .summary-item span { font-size: 9px; }
        }
    </style>
</head>
<body>
<div class="page">
    <header class="masthead">
        <div class="brand-mark" aria-hidden="true">G</div>
        <div><p class="brand-name">Gradebook</p><p class="brand-subtitle">INS3064 · STUDENT TOOLS</p></div>
    </header>
    <main>
        <div class="intro"><p class="eyebrow">Classroom workspace</p><h1>Student grade calculator</h1></div>
        <div class="workspace">
            <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF'] ?? '', ENT_QUOTES, 'UTF-8') ?>" id="grade-form">
                <section class="entry-section" aria-labelledby="roster-title">
                    <div class="section-heading">
                        <div><h2 id="roster-title">Class roster</h2><p class="count-label"><span id="student-count"><?= count($students) ?></span> student rows</p></div>
                        <button class="button button-secondary" type="button" id="add-student"><span class="plus" aria-hidden="true">+</span> Add student</button>
                    </div>
                    <div class="rows" id="student-rows">
                        <?php foreach ($students as $rowIndex => $student): ?>
                            <fieldset class="student-row">
                                <legend class="sr-only">Student row <?= $rowIndex + 1 ?></legend>
                                <div class="field student-field">
                                    <label for="student-<?= $rowIndex ?>-name">Student name</label>
                                    <input id="student-<?= $rowIndex ?>-name" name="students[<?= $rowIndex ?>][name]" type="text" maxlength="80" autocomplete="off" placeholder="e.g. Alex Nguyen" value="<?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?>">
                                </div>
                                <?php foreach ($student['scores'] as $scoreIndex => $score): ?>
                                    <div class="field">
                                        <label for="student-<?= $rowIndex ?>-score-<?= $scoreIndex ?>">Assessment <?= $scoreIndex + 1 ?></label>
                                        <input id="student-<?= $rowIndex ?>-score-<?= $scoreIndex ?>" name="students[<?= $rowIndex ?>][scores][<?= $scoreIndex ?>]" type="number" min="0" max="100" step="any" inputmode="decimal" placeholder="0-100" value="<?= htmlspecialchars((string) $score, ENT_QUOTES, 'UTF-8') ?>">
                                    </div>
                                <?php endforeach; ?>
                                <button class="remove-button" type="button" aria-label="Remove student row <?= $rowIndex + 1 ?>" title="Remove student">&times;</button>
                            </fieldset>
                        <?php endforeach; ?>
                    </div>
                    <div class="form-footer"><p class="range-note">Scores must be between 0 and 100.</p><button class="button button-primary" type="submit">Calculate grades <span aria-hidden="true">&#8594;</span></button></div>
                </section>
                <?php if (count($errors) > 0): ?>
                    <div class="error-box" role="alert"><p>Check the roster and try again.</p><ul>
                        <?php foreach (array_unique($errors) as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
                    </ul></div>
                <?php endif; ?>
            </form>
            <section class="results-section" aria-labelledby="results-title" aria-live="polite">
                <div class="section-heading results-heading">
                    <div><p class="eyebrow">Class summary</p><h2 id="results-title">Results</h2></div>
                    <?php if (count($results) > 0): ?>
                        <div class="summary" aria-label="Class statistics">
                            <div class="summary-item"><span>Students</span><strong><?= count($results) ?></strong></div>
                            <div class="summary-item"><span>Class average</span><strong><?= number_format($classAverage, 1) ?></strong></div>
                            <div class="summary-item"><span>Top average</span><strong><?= number_format($results[0]['average'], 1) ?></strong></div>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (count($results) > 0): ?>
                    <div class="result-list">
                        <?php foreach ($results as $index => $result): ?>
                            <article class="result-row">
                                <span class="rank" aria-label="Rank <?= $index + 1 ?>"><?= $index + 1 ?></span>
                                <h3 class="student-name"><?= htmlspecialchars($result['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <div class="average-block"><span class="metric-label">Average</span><strong class="average-value"><?= number_format($result['average'], 1) ?></strong></div>
                                <div class="score-block"><span class="metric-label">Assessments</span><div class="score-list">
                                    <?php foreach ($result['scores'] as $score): ?><span class="score-chip"><?= rtrim(rtrim(number_format($score, 2, '.', ''), '0'), '.') ?></span><?php endforeach; ?>
                                </div></div>
                                <div class="range-block"><span class="metric-label">High / low</span><div class="range-values"><span><?= rtrim(rtrim(number_format($result['highest'], 2, '.', ''), '0'), '.') ?> high</span><span><?= rtrim(rtrim(number_format($result['lowest'], 2, '.', ''), '0'), '.') ?> low</span></div></div>
                                <span class="grade-badge grade-<?= strtolower($result['grade']) ?>" aria-label="Grade <?= $result['grade'] ?>"><?= $result['grade'] ?></span>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <p class="footer-note">Ranked by average, highest first. Letter grades use a standard 10-point scale.</p>
                <?php else: ?>
                    <div class="empty-state">Results will appear here after calculation.</div>
                <?php endif; ?>
            </section>
        </div>
    </main>
</div>
<template id="student-template">
    <fieldset class="student-row">
        <legend class="sr-only">Student row __ROW__</legend>
        <div class="field student-field"><label for="student-__INDEX__-name">Student name</label><input id="student-__INDEX__-name" name="students[__INDEX__][name]" type="text" maxlength="80" autocomplete="off" placeholder="e.g. Alex Nguyen"></div>
        <?php for ($scoreIndex = 0; $scoreIndex < $assessmentCount; $scoreIndex++): ?>
            <div class="field"><label for="student-__INDEX__-score-<?= $scoreIndex ?>">Assessment <?= $scoreIndex + 1 ?></label><input id="student-__INDEX__-score-<?= $scoreIndex ?>" name="students[__INDEX__][scores][<?= $scoreIndex ?>]" type="number" min="0" max="100" step="any" inputmode="decimal" placeholder="0-100"></div>
        <?php endfor; ?>
        <button class="remove-button" type="button" aria-label="Remove student row __ROW__" title="Remove student">&times;</button>
    </fieldset>
</template>
<script>
    const rows = document.querySelector('#student-rows');
    const template = document.querySelector('#student-template');
    const countLabel = document.querySelector('#student-count');
    let nextIndex = <?= count($students) ?>;

    function updateRows() {
        const rowElements = [...rows.querySelectorAll('.student-row')];
        countLabel.textContent = rowElements.length;
        rowElements.forEach((row, index) => {
            const removeButton = row.querySelector('.remove-button');
            removeButton.disabled = rowElements.length === 1;
            removeButton.setAttribute('aria-label', `Remove student row ${index + 1}`);
            row.querySelector('legend').textContent = `Student row ${index + 1}`;
        });
    }
    document.querySelector('#add-student').addEventListener('click', () => {
        const rowNumber = rows.querySelectorAll('.student-row').length + 1;
        const markup = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++)).replaceAll('__ROW__', String(rowNumber));
        rows.insertAdjacentHTML('beforeend', markup);
        updateRows();
        rows.lastElementChild.querySelector('input').focus();
    });
    rows.addEventListener('click', (event) => {
        const removeButton = event.target.closest('.remove-button');
        if (removeButton && rows.querySelectorAll('.student-row').length > 1) {
            removeButton.closest('.student-row').remove();
            updateRows();
        }
    });
    updateRows();
</script>
</body>
</html>