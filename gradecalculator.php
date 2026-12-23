<?php
// ===== Student data =====
$students = [
    ['name' => 'Alice Nguyen', 'scores' => [85, 92, 78, 90]],
    ['name' => 'Bob Tran',     'scores' => [70, 65, 80, 72]],
    ['name' => 'Chi Le',       'scores' => [100, 100, 100, 100]], // perfect score
    ['name' => 'David Pham',   'scores' => [0, 55, 62, 48]],      // has a zero
    ['name' => 'Emma Vu',      'scores' => [75, 75, 75, 75]],     // identical scores
    ['name' => 'Frank Hoang',  'scores' => [90, 88, 92, 90]],     // exactly 90
];

// Average of the scores, rounded to 1 decimal place
function calculateAverage(array $scores): float
{
    $total = 0;
    for ($i = 0; $i < count($scores); $i++) {
        $total += $scores[$i];
    }
    return round($total / count($scores), 1);
}

// Letter grade for an average
function assignGrade(float $average): string
{
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    }
    return 'F';
}

// ===== Build the results =====
$results = [];
foreach ($students as $student) {
    $average = calculateAverage($student['scores']);
    $results[] = [
        'name'    => $student['name'],
        'scores'  => $student['scores'],
        'average' => $average,
        'highest' => max($student['scores']),
        'lowest'  => min($student['scores']),
        'grade'   => assignGrade($average),
    ];
}

// Highest average first
usort($results, fn($a, $b) => $b['average'] <=> $a['average']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator</title>
    <style>
        body { font-family: "Segoe UI", Arial, sans-serif; background: #eef4f5; padding: 24px; }
        h1 { text-align: center; color: #1f4e5f; }
        .wrap { overflow-x: auto; }
        table { margin: 0 auto; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #ccd8db; padding: 10px 14px; text-align: center; }
        th { background: #1f4e5f; color: #fff; }
        tr:nth-child(even) { background: #f4f8f9; }
        .grade-a, .grade-b, .grade-c, .grade-d, .grade-f { font-weight: bold; }
        .grade-a { background: #c8efd0; color: #14632a; }
        .grade-b { background: #d3e8fb; color: #14508a; }
        .grade-c { background: #fff3c4; color: #7a5b00; }
        .grade-d { background: #ffe0c2; color: #8a4300; }
        .grade-f { background: #ffd1d1; color: #9b1111; }
    </style>
</head>
<body>
    <h1>Student Grade Calculator</h1>
    <div class="wrap">
    <table>
        <thead>
            <tr>
                <th>Rank</th><th>Name</th><th>Scores</th><th>Average</th>
                <th>Highest</th><th>Lowest</th><th>Grade</th>
            </tr>
        </thead>
        <tbody>
        <?php for ($i = 0; $i < count($results); $i++): $row = $results[$i]; ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= implode(', ', $row['scores']) ?></td>
                <td><?= number_format($row['average'], 1) ?></td>
                <td><?= $row['highest'] ?></td>
                <td><?= $row['lowest'] ?></td>
                <td class="grade-<?= strtolower($row['grade']) ?>"><?= $row['grade'] ?></td>
            </tr>
        <?php endfor; ?>
        </tbody>
    </table>
    </div>
</body>
</html>