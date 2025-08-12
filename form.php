<?php
// form.php
// نموذج يستخدم طريقة POST لأخذ اسم المستخدم ولونه المفضل
// POST مفضلة لأنها ترسل البيانات بأمان ولا تظهر في عنوان URL
// وبعد الاستلام يتم إعادة توجيه لتجنب إعادة الإرسال (PRG Pattern)

declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // معالجة البيانات القادمة من POST
    $name = trim($_POST['name'] ?? '');
    $color = trim($_POST['color'] ?? '');

    // ترميز البيانات للعنوان URL للسلامة
    $nameEncoded = urlencode($name);
    $colorEncoded = urlencode($color);

    // إعادة التوجيه باستخدام هيدر 303 See Other لتجنب إعادة إرسال النموذج
    header("Location: result.php?name=$nameEncoded&color=$colorEncoded", true, 303);
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>User Form</title>
</head>
<body>
    <h1>Enter Your Name and Favorite Color</h1>
    <form method="POST" action="">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required />
        <br />
        <label for="color">Favorite Color:</label>
        <input type="color" id="color" name="color" required />
        <br />
        <button type="submit">Submit</button>
    </form>
</body>
</html>
