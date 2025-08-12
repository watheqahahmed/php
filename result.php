<?php
// result.php
// تستقبل بيانات عن طريق GET بعد إعادة التوجيه من POST
// هذا نمط يُعرف بـ PRG (Post/Redirect/Get) الذي يمنع إعادة إرسال النموذج عند تحديث الصفحة

declare(strict_types=1);

// جلب البيانات من GET
$name = trim($_GET['name'] ?? '');
$color = trim($_GET['color'] ?? '');

// تعيين قيم افتراضية إذا كانت فارغة
if ($name === '') {
    $name = 'Guest';
}
if ($color === '') {
    $color = '#000000'; // لون أسود افتراضي
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Result</title>
</head>
<body>
    <h1>Greeting</h1>
    <p>Hello, <?= htmlspecialchars($name, ENT_QUOTES) ?>!</p>
    <p>Your favorite color is: <span style="color: <?= htmlspecialchars($color, ENT_QUOTES) ?>;">&#9632;</span></p>
</body>
</html>
