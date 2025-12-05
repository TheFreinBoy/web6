<?php
echo "<!DOCTYPE html>
<html lang='uk'>
<head>
    <meta charset='UTF-8'>
    <title>Лабораторна робота №5</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh; 
            
            display: flex;
            justify-content: center; 
            
            align-items: flex-start; 
            padding-top: 15vh;       
            
            margin: 0;
            box-sizing: border-box;
        }
        
        .card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
            text-align: center;        
            margin-bottom: 200px; 
        }
        
        h2 { color: #2d3748; margin-bottom: 25px; }
        
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #cbd5e0;
            border-radius: 8px;
            background-color: #fff;
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 25px;
            cursor: pointer;
            outline: none;
            transition: border-color 0.2s;
            appearance: none; 
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23667eea%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E');
            background-repeat: no-repeat;
            background-position: right 15px top 50%;
            background-size: 12px auto;
        }
        
        select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        button {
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
        button:hover { transform: translateY(-2px); box-shadow: 0 7px 14px rgba(0,0,0,0.2); }
        
        .back-link { margin-top: 20px; display: block; color: #a0aec0; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class='card'>
    <h2>Оберіть область:</h2>
    
    <form action='lab5_result.php' method='POST'>
        <select name='region_index' required>";

$filename = "oblinfo5.txt";

if (file_exists($filename)) {
    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    echo "<option value='' selected disabled>👇 Натисніть, щоб обрати область...</option>";

    for ($i = 0; $i < count($lines); $i += 3) {
        $name = $lines[$i];
        $value = $i / 3;
        echo "<option value='$value'>$name</option>";
    }
} else {
    echo "<option>Файл не знайдено!</option>";
}

echo "  </select>
        <button type='submit'>Відправити запит</button>
    </form>
    
    <a href='index.html' class='back-link'>&larr; На головну</a>
</div>

</body>
</html>";
?>