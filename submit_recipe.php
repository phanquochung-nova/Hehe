<?php
$host = 'localhost';
$db = 'cookshare';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $author = $_POST['author'] ?? '';

    // Xử lý ảnh
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir);

    $fileName = basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . uniqid() . "_" . $fileName;
    move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile);

    // Lưu vào database
    $stmt = $conn->prepare("INSERT INTO recipes (title, description, image_url, author) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $description, $targetFile, $author);
    $stmt->execute();

    header("Location: HomePage.html"); // quay lại trang chính
    exit();
}
?>
