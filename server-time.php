<?php
// server-time.php
// يعرض الوقت الحالي للسيرفر

declare(strict_types=1);

date_default_timezone_set('UTC');
$currentTime = date('Y-m-d H:i:s');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Server Time</title>
</head>
<body>
    <h1>Current Server Time</h1>
    <p><?= htmlspecialchars($currentTime, ENT_QUOTES) ?></p>
</body>
</html>
