<?php
echo "<!DOCTYPE html>
<html lang='uk'>
<head>
    <meta charset='UTF-8'>
    <title>Результат запиту</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 90%;
            max-width: 900px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px 0;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #edf2f7;
        }
        th {
            background-color: #2d3748;
            color: white;
            text-transform: uppercase;
            font-size: 14px;
        }
        tr:nth-child(even) { background-color: #f7fafc; }
        
        .btn-back {
            display: inline-block;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-back:hover { transform: translateY(-2px); }
        
        .error { color: #e53e3e; font-weight: bold; text-align: center; }
    </style>
</head>
<body>

<div class='container'>
    <div style='margin-bottom: 20px;'>
        <a href='lab5_form.php' class='btn-back'>&larr; Обрати іншу область</a>
    </div>";

if (isset($_POST['region_index']) && $_POST['region_index'] !== "") {
    $index = intval($_POST['region_index']);
    $filename = "oblinfo5.txt";

    if (file_exists($filename)) {
        $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        $line_name = $index * 3;
        $line_pop = $line_name + 1;
        $line_uni = $line_name + 2;

        if (isset($lines[$line_name])) {

            $name = trim($lines[$line_name]);
            $population = floatval($lines[$line_pop]);
            $universities = intval($lines[$line_uni]);

            $ratio = 0;
            if ($population > 0) {
                $ratio = ($universities / $population) * 100;
            }
            $ratio = round($ratio, 2);

            echo "<table>
                    <thead>
                        <tr>
                            <th>Область</th>
                            <th>Населення,<br>тис.</th>
                            <th>Число<br>ВНЗ</th>
                            <th>Число ВНЗ на<br>100 тис. населення</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style='text-align:left; font-weight:bold; color:#4a5568;'>$name</td>
                            <td>$population</td>
                            <td>$universities</td>
                            <td>$ratio</td>
                        </tr>
                    </tbody>
                  </table>";
        } else {
            echo "<p class='error'>Помилка: Дані для цієї області відсутні.</p>";
        }
    } else {
        echo "<p class='error'>Файл $filename не знайдено!</p>";
    }
} else {
    echo "<p class='error'>Будь ласка, поверніться назад і оберіть область зі списку!</p>";
}

echo "</div>
</body>
</html>";
?>