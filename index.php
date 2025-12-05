<?php
echo "<!DOCTYPE html>
<html lang='uk'>
<head>
    <meta charset='UTF-8'>
    <title>Статистика областей</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 40px 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
        }

        .container {
            background-color: white;
            width: 90%;
            max-width: 1000px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h2 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px 0;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border-radius: 10px;
        }

        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #2d3748; 
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 0.85em;
        }

        td:nth-child(2) {
            text-align: left;
            font-weight: bold;
            color: #4a5568;
        }

        tr:hover {
            background-color: #f7fafc;
            transition: background-color 0.2s;
        }

        .back-link {
            text-align: center;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(0,0,0,0.2);
        }

        .error {
            color: #e53e3e;
            background-color: #fff5f5;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #feb2b2;
            text-align: center;
        }
    </style>
</head>
<body>

<div class='container'> <h2>📊 Статистика ВНЗ по областях</h2>";

$filename = "oblinfo.txt";

if (file_exists($filename)) {
    $f = fopen($filename, "r");

    if ($f) {
        $first_line = fgets($f);
        $clean_number = preg_replace('/[^0-9]/', '', $first_line);
        $count = intval($clean_number);

        if ($count > 0) {
            echo "<table>";
            echo "<thead>
                        <tr>
                            <th>N</th>
                            <th>Область</th>
                            <th>Населення<br><small>(тис.)</small></th>
                            <th>Число ВНЗ</th>
                            <th>ВНЗ на 100 тис.</th>
                        </tr>
                      </thead>
                      <tbody>";

            for ($i = 1; $i <= $count; $i++) {
                if (feof($f)) break;

                $name = trim(fgets($f));
                $population = trim(fgets($f));
                $universities = trim(fgets($f));

                if ($name == "") continue;

                $pop_val = floatval($population);
                $uni_val = intval($universities);

                $ratio = 0;
                if ($pop_val > 0) {
                    $ratio = ($uni_val / $pop_val) * 100;
                }
                $ratio = round($ratio, 2);

                echo "<tr>
                            <td>$i</td>
                            <td>$name</td>
                            <td>$population</td>
                            <td>$universities</td>
                            <td>$ratio</td>
                          </tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p class='error'>Помилка: Не вдалося прочитати кількість областей ($first_line).</p>";
        }
        fclose($f);
    }
} else {
    echo "<p class='error'>Файл $filename не знайдено!</p>";
}

echo "<div class='back-link'>
            <a href='index.html' class='btn'>&larr; Повернутися на головну</a>
          </div>";

echo "</div> </body>
</html>";
?>