<?php

$students = [
    [
        "name" => "Ahmed",
        "grade" => 95,
        "age" => 20
    ],
    [
        "name" => "Sara",
        "grade" => 82,
        "age" => 21
    ],
    [
        "name" => "Omar",
        "grade" => 74,
        "age" => 19
    ],
    [
        "name" => "Lina",
        "grade" => 66,
        "age" => 22
    ],
    [
        "name" => "Yousef",
        "grade" => 50,
        "age" => 18
    ]
];


function calculateStatus($grade) {
    if ($grade >= 90) {
        return "ممتاز";
    } elseif ($grade >= 80) {
        return "جيد جداً";
    } elseif ($grade >= 70) {
        return "جيد";
    } elseif ($grade >= 60) {
        return "مقبول";
    } else {
        return "راسب";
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
    <title>Students</title>
    <style>
        body {
            font-family: Arial;
            direction: rtl;
        }
        table {
            border-collapse: collapse;
            width: 70%;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>جدول الطلاب</h2>

<table>
    <tr>
        <th>اسم الطالب</th>
        <th>العمر</th>
        <th>الدرجة</th>
        <th>الحالة</th>
    </tr>

    <?php foreach ($students as $student): ?>
        <tr>
            <td><?php echo $student["name"]; ?></td>
            <td><?php echo $student["age"]; ?></td>
            <td><?php echo $student["grade"]; ?></td>
            <td><?php echo calculateStatus($student["grade"]); ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>الإحصائيات</h2>
<ul>
    <li>أعلى درجة: <?php echo $maxGrade; ?></li>
    <li>أقل درجة: <?php echo $minGrade; ?></li>
    <li>معدل الدرجات: <?php echo number_format($average, 2); ?></li>
    <li>عدد الطلاب الناجحين: <?php echo $passedCount; ?></li>
</ul>

</body>
</html>
