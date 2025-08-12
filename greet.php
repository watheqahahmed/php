<?php
// greet.php
// صفحة تقبل متغير GET 'name' وتعرض ترحيباً ديناميكياً
// GET يستخدم لجلب البيانات بدون تغييرات على السيرفر، مثالي للروابط والقوائم

declare(strict_types=1);

$name = trim($_GET['name'] ?? '');
if ($name === '') {
    $name = 'Guest';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Greeting Page</title>
</head>
<body>
    <h1>Hello, <?= htmlspecialchars($name, ENT_QUOTES) ?>!</h1>
</body>
</html>
