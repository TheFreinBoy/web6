<?php
echo "<!DOCTYPE html>
<html lang='uk'>
<head>
    <meta charset='UTF-8'>
    <title>Вибір спеціальності</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            width: 100%;
            max-width: 600px;
        }

        h2 {
            text-align: center;
            color: #2d3748;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 22px;
        }

        .list-container {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            margin-bottom: 25px;
            background: #fcfcfc;
        }

        label {
            display: block;
            padding: 12px 20px;
            cursor: pointer;
            border-bottom: 1px solid #edf2f7;
            color: #4a5568;
            transition: background 0.2s, color 0.2s;
            font-size: 15px;
        }

        label:last-child {
            border-bottom: none;
        }

        label:hover {
            background-color: #ebf4ff;
            color: #2b6cb0;
        }

        input[type='radio'] {
            margin-right: 12px;
            transform: scale(1.2);
            cursor: pointer;
        }

        button {
            display: block;
            width: 100%;
            padding: 15px;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(0,0,0,0.2);
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
            display: block;
            color: #a0aec0;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover { text-decoration: underline; color: #4a5568; }
    </style>
</head>
<body>

<div class='container'>
    <h2>🎓 Оберіть напрямок</h2>
    
    <form action='lab4_result.php' method='POST'>";

$filename = "napr.txt";

if (file_exists($filename)) {
    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    sort($lines, SORT_STRING);

    echo "<div class='list-container'>";

    foreach ($lines as $index => $line) {
        $napr = trim($line);

        $checked = ($index == 0) ? "checked" : "";

        echo "<label>
                <input type='radio' name='napr' value='$napr' $checked> 
                $napr
              </label>";
    }
    echo "</div>";

    echo "<button type='submit'>Показати статистику</button>";

} else {
    echo "<p style='color:red; text-align:center'>Файл $filename не знайдено!</p>";
}

echo "</form>
      <a href='index.html' class='back-link'>&larr; Повернутися на головну</a>
</div>

</body>
</html>";
?>