<?php
echo "<!DOCTYPE html>
<html lang='uk'>
<head>
    <meta charset='UTF-8'>
    <title>Результати пошуку</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            margin: 0;
        }

        .container {
            background: white;
            width: 90%;
            max-width: 1100px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            color: #2d3748;
            margin-bottom: 30px;
            font-size: 24px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin: 20px auto;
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
            font-size: 13px;
            letter-spacing: 0.5px;
        }

        td:nth-child(6) {
            text-align: left;
            font-weight: 500;
            color: #4a5568;
        }

        tr:nth-child(even) {
            background-color: #f7fafc;
        }

        tr:hover {
            background-color: #ebf4ff;
            transition: background 0.2s;
        }

        .btn-back {
            display: inline-block;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: transform 0.2s;
        }

        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
        }

        .error {
            color: #e53e3e;
            background: #fff5f5;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #feb2b2;
            text-align: center;
        }
    </style>
</head>
<body>

<div class='container'>
    <a href='lab4_form.php' class='btn-back'>&larr; Інший напрямок</a>";

if (isset($_POST['napr'])) {
    $search_napr = trim($_POST['napr']);

    echo "<h1>Статистика за напрямом: <br><span style='color:#667eea'>$search_napr</span></h1>";

    $filename = "data.txt";
    $found = false;

    if (file_exists($filename)) {
        $f = fopen($filename, "r");

        while (!feof($f)) {
            $line = trim(fgets($f));

            if ($line == $search_napr) {
                $found = true;
                $count_uni = intval(fgets($f));

                echo "<table>";
                echo "<thead>
                        <tr>
                            <th width='5%'>N</th>
                            <th width='15%'>Середній бал</th>
                            <th width='10%'>Бюджет</th>
                            <th width='10%'>Недобір</th>
                            <th width='10%'>Контракт</th>
                            <th>Назва ВНЗ</th>
                        </tr>
                      </thead>
                      <tbody>";

                for ($i = 1; $i <= $count_uni; $i++) {
                    $score = trim(fgets($f));
                    $budget_count = trim(fgets($f));
                    $contract_raw = trim(fgets($f));
                    $uni_name = trim(fgets($f));

                    $contract_val = intval($contract_raw);
                    $nedobor = "-";
                    $contract = "-";

                    if ($contract_val < 0) {
                        $nedobor = "<span style='color:red; font-weight:bold'>" . abs($contract_val) . "</span>";
                    } else {
                        $contract = $contract_val;
                    }

                    echo "<tr>
                            <td>$i</td>
                            <td><strong>$score</strong></td>
                            <td>$budget_count</td>
                            <td>$nedobor</td>
                            <td>$contract</td>
                            <td>$uni_name</td>
                          </tr>";
                }
                echo "</tbody></table>";
                break;
            }
        }
        fclose($f);

        if (!$found) {
            echo "<p class='error'>На жаль, інформацію про цей напрямок не знайдено.</p>";
        }

    } else {
        echo "<p class='error'>Файл $filename не знайдено!</p>";
    }
} else {
    echo "<p class='error'>Ви не обрали напрямок!</p>";
}

echo "</div>
</body>
</html>";
?>