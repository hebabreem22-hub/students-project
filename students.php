<?php
$students = [
    ["name" => "Ali", "grade" => 95, "age" => 20],
    ["name" => "Sara", "grade" => 85, "age" => 21],
    ["name" => "Omar", "grade" => 75, "age" => 19],
    ["name" => "Lina", "grade" => 65, "age" => 22],
    ["name" => "Mona", "grade" => 50, "age" => 20]
];

function calculateStatus($grade) {
    if ($grade >= 90) {
        return "Excellent";
    } elseif ($grade >= 80) {
        return "Very Good";
    } elseif ($grade >= 70) {
        return "Good";
    } elseif ($grade >= 60) {
        return "Pass";
    } else {
        return "Fail";
    }
}

$grades = array_column($students, "grade");

$maxGrade = max($grades);
$minGrade = min($grades);
$average = array_sum($grades) / count($grades);

$passedCount = 0;
foreach ($students as $student) {
    if ($student["grade"] >= 60) {
        $passedCount++;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Students Table</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 40px auto;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        th {
            background: #2c3e50;
            color: white;
            padding: 15px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        td {
            padding: 14px;
            color: #555;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background-color: #f9fbfd;
            transition: 0.2s;
        }

        .excellent {
            color: #27ae60;
            font-weight: 600;
        }

        .verygood {
            color: #2980b9;
            font-weight: 600;
        }

        .good {
            color: #f39c12;
            font-weight: 600;
        }

        .pass {
            color: #8e44ad;
            font-weight: 600;
        }

        .fail {
            color: #c0392b;
            font-weight: 600;
        }

        .stats {
            margin-top: 25px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .stats h3 {
            margin-bottom: 15px;
            color: #2c3e50;
            text-align: center;
        }

        .stats p {
            margin: 8px 0;
            color: #555;
            font-size: 16px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Students Table</h2>

    <table>
        <tr>
            <th>Student_name</th>
            <th>Mark</th>
            <th>Age</th>
            <th>Status</th>
        </tr>

        <?php foreach ($students as $student): ?>
            <?php
                $status = calculateStatus($student["grade"]);

                if ($status == "Excellent") {
                    $class = "excellent";
                } elseif ($status == "Very Good") {
                    $class = "verygood";
                } elseif ($status == "Good") {
                    $class = "good";
                } elseif ($status == "Pass") {
                    $class = "pass";
                } else {
                    $class = "fail";
                }
            ?>

            <tr>
                <td><?= $student["name"] ?></td>
                <td><?= $student["grade"] ?></td>
                <td><?= $student["age"] ?></td>
                <td class="<?= $class ?>"><?= $status ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="stats">
        <h3>Statistics</h3>
        <p>Max Grade: <?= $maxGrade ?></p>
        <p>Min Grade: <?= $minGrade ?></p>
        <p>Average: <?= round($average, 2) ?></p>
        <p>Passed Students: <?= $passedCount ?></p>
    </div>

</div>

</body>
</html>