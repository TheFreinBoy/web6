<?php
error_reporting(0);
mb_internal_encoding('UTF-8');
date_default_timezone_set('Europe/Kiev');

function fetch_url($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0 Safari/537.36');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8',
            'Accept-Language: uk-UA,uk;q=0.9,ru;q=0.8,en-US;q=0.7,en;q=0.6',
            'Connection: keep-alive',
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $html = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [$html, $code];
}

function fetch_weather_html($cityId) {
    $cityId = (int)$cityId;
    if ($cityId <= 0) $cityId = 5053;

    $citySlugMap = [5053 => 'kharkiv', 4944 => 'kyiv'];
    $slug = $citySlugMap[$cityId] ?? 'weather';

    $candidates = [
            'https://meteofor.com.ua/weather-' . $slug . '-' . $cityId . '/',
            'https://www.gismeteo.ua/city/hourly/' . $cityId . '/',
            'https://meteofor.com.ua/ru/weather-' . $slug . '-' . $cityId . '/hourly/',
            'https://www.gismeteo.ru/weather-' . $slug . '-' . $cityId . '/',
    ];

    foreach ($candidates as $u) {
        list($html, $code) = fetch_url($u);
        if ($html && strpos($html, 'Error code 520') === false && $code == 200) {
            return [$html, $u, null];
        }
    }
    return [null, null, "Не вдалося отримати дані."];
}

// --- ФУНКЦІЇ ПАРСИНГУ ---
function parse_city_name($html, $cityId) {

    if (preg_match('~"city"\s*:\s*{\s*"name"\s*:\s*"([^"]+)"~su', $html, $m)) {
        return trim($m[1]);
    }

    if (preg_match('~<title>(.*?)</title>~su', $html, $m)) {
        $title = trim($m[1]);

        if (preg_match('~Погода\s+(?:в|у)\s+([A-ЯІЄЇa-яієїёA-Za-z\-\s]+)~u', $title, $mm)) {
            return trim($mm[1]);
        }

        if (preg_match('~^([A-ЯІЄЇa-яієїёA-Za-z\-\s]+),~u', $title, $mm)) {
            return trim($mm[1]);
        }
    }

    return 'Місто #' . $cityId;
}

function parse_date_text($html) {
    if (preg_match('~"cache"\s*:\s*{[^}]*"date"\s*:\s*"(\d{2}\.\d{2}\.\d{4})~su', $html, $m))
        return trim($m[1]);

    return date('d.m.Y');
}

function get_hours_word($n) {
    $n = abs($n) % 100;
    $n1 = $n % 10;
    if ($n > 10 && $n < 20) return 'годин';
    if ($n1 > 1 && $n1 < 5) return 'години';
    if ($n1 == 1) return 'година';
    return 'годин';
}

function parse_sun_info($html) {
    $res = ['day_length' => '---', 'sunrise' => '---', 'sunset' => '---'];

    if (preg_match('~Восход[^0-9]*([\d:]+)~u', $html, $m) || preg_match('~Схід[^0-9]*([\d:]+)~u', $html, $m)) {
        $res['sunrise'] = $m[1];
    }
    if (preg_match('~Заход[^0-9]*([\d:]+)~u', $html, $m) || preg_match('~Захід[^0-9]*([\d:]+)~u', $html, $m)) {
        $res['sunset'] = $m[1];
    }

    $hours = null;
    $minutes = null;

    if (preg_match('~Тривалість дня:\s*(\d+)\s*год[^\d]*(\d+)\s*хв~u', $html, $m)) {
        $hours = (int)$m[1];
        $minutes = (int)$m[2];
    } elseif (preg_match('~Долгота дня:\s*(\d+)\s*ч\s*(\d+)\s*мин~u', $html, $m)) {
        $hours = (int)$m[1];
        $minutes = (int)$m[2];
    }

    if ($hours !== null) {
        $word = get_hours_word($hours);
        if ($minutes == 0) {
            $res['day_length'] = "рівно $hours $word";
        } else {
            $res['day_length'] = "$hours $word $minutes хв";
        }
    }

    return $res;
}

function parse_hourly_temps($html, $hours) {
    $temps = [];
    if (!$html) return $temps;

    if (preg_match('~widget-row\s+widget-row-datetime-time.*?</div>\s*</div>~su', $html, $timeBlock) &&
            preg_match('~widget-row-chart\s+widget-row-chart-temperature-air.*?</div>\s*</div>\s*</div>~su', $html, $tempBlock)) {

        if (preg_match_all('~<span>(\d{1,2}:00)</span>~su', $timeBlock[0], $timeMatches) &&
                preg_match_all('~<temperature-value[^>]+value="([+\-−]?\d+)"~su', $tempBlock[0], $tempMatches)) {

            $count = min(count($timeMatches[1]), count($tempMatches[1]));
            for ($i = 0; $i < $count; $i++) {
                $val = str_replace(['−', '&minus;'], '-', $tempMatches[1][$i]);
                $temps[$timeMatches[1][$i]] = (int)$val;
            }
        }
    }

    if (empty($temps)) {
        if (preg_match_all('~(\d{1,2}):00[^<]*?(?:</span>)?[^0-9+\-−]+([+\-−]?\d+)\s*(?:°|&deg;|℃)?~su', $html, $all, PREG_SET_ORDER)) {
            foreach ($all as $m) {
                $hour = sprintf('%02d:00', $m[1]);
                $val = str_replace(['−', '&minus;'], '-', $m[2]);
                $temps[$hour] = (int)$val;
            }
        }
    }
    return $temps;
}

$defaultCityId = 5053;
$cityId = $_GET['city_id'] ?? $defaultCityId;
$cityId = (int)$cityId ?: $defaultCityId;

list($html, $sourceUrl, $loadError) = fetch_weather_html($cityId);

$cityName = '';
$dateText = '';
$sunInfo = ['day_length' => '-', 'sunrise' => '-', 'sunset' => '-'];
$hoursList = [0, 3, 6, 9, 12, 15, 18, 21];
$tableLabels = [];
$displayTemps = [];

if (!$loadError && $html) {
    $cityName = parse_city_name($html, $cityId);
    $dateText = parse_date_text($html);
    $sunInfo = parse_sun_info($html);

    $allTemps = parse_hourly_temps($html, $hoursList);

    if (!empty($allTemps)) {
        $slice = array_slice($allTemps, 0, 8, true);
        $tableLabels = array_keys($slice);
        $displayTemps = array_values($slice);
    } else {
        $tableLabels = array_fill(0, 8, "-");
        $displayTemps = array_fill(0, 8, "-");
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Погода (Lab 6)</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .weather-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 900px;
            color: #2d3748;
        }
        h1 { margin-top: 0; color: #4a5568; border-bottom: 2px solid #edf2f7; padding-bottom: 15px; margin-bottom: 20px;}

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            justify-content: center;
            background: #f7fafc;
            padding: 15px;
            border-radius: 10px;
        }
        .search-form input {
            padding: 10px;
            border: 2px solid #cbd5e0;
            border-radius: 8px;
            width: 200px;
            font-size: 16px;
            outline: none;
        }
        .search-form input:focus { border-color: #667eea; }
        .search-form button {
            padding: 10px 20px;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: opacity 0.2s;
        }
        .search-form button:hover { opacity: 0.9; }

        .date { font-size: 1.2em; color: #a0aec0; margin-bottom: 20px; font-weight: 500;}
        .info-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 1.1em; border-bottom: 1px solid #f0f0f0; padding-bottom: 5px;}
        .label { font-weight: bold; color: #718096; }
        .value { font-weight: bold; color: #2d3748; }
        .highlight { color: #667eea; }

        .temp-table { width: 100%; margin-top: 30px; border-collapse: collapse; }
        .temp-table th { font-size: 0.9em; color: #a0aec0; padding: 10px; border-bottom: 2px solid #edf2f7; }
        .temp-table td { text-align: center; font-weight: bold; font-size: 1.3em; padding: 15px 5px; color: #2d3748; }
        .temp-table td.empty { color: #cbd5e0; font-size: 1em; font-weight: normal; }

        .back-link { display: block; text-align: center; margin-top: 30px; color: #a0aec0; text-decoration: none; transition: color 0.2s; }
        .back-link:hover { color: #667eea; }
        .error { color: red; text-align: center; font-weight: bold; margin-bottom: 15px; }
        .hint { font-size: 0.8em; color: #a0aec0; text-align: center; margin-top: 5px; }
    </style>
</head>
<body>

<div class="weather-card">
    <form class="search-form" method="GET">
        <input type="number" name="city_id" placeholder="ID міста" value="<?php echo $cityId; ?>" required>
        <button type="submit">Показати погоду</button>
    </form>
    <div class="hint">5053 - Харків, 4944 - Київ</div>

    <?php if ($loadError): ?>
        <p class="error"><?php echo $loadError; ?></p>
    <?php else: ?>
        <h1><?php echo $cityName; ?></h1>
        <div class="date"><?php echo $dateText; ?></div>

        <div class="info-row">
            <span class="label">Схід сонця:</span>
            <span class="value"><?php echo $sunInfo['sunrise']; ?></span>
        </div>
        <div class="info-row">
            <span class="label">Захід сонця:</span>
            <span class="value"><?php echo $sunInfo['sunset']; ?></span>
        </div>
        <div class="info-row">
            <span class="label">Тривалість дня:</span>
            <span class="value highlight"><?php echo $sunInfo['day_length']; ?></span>
        </div>

        <h3>Температура (прогноз):</h3>
        <table class="temp-table">
            <thead>
            <tr>
                <?php foreach ($tableLabels as $label): ?>
                    <th><?php echo $label; ?></th>
                <?php endforeach; ?>
            </tr>
            </thead>
            <tbody>
            <tr>
                <?php foreach ($displayTemps as $t): ?>
                    <td>
                        <?php
                        if ($t !== "-") echo ($t > 0 ? "+$t" : $t) . "&deg;";
                        else echo "-";
                        ?>
                    </td>
                <?php endforeach; ?>
            </tr>
            </tbody>
        </table>
    <?php endif; ?>

    <a href="index.html" class="back-link">&larr; На головну</a>
</div>

</body>
</html>
