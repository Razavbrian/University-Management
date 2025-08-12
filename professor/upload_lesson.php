<?php
require '../db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['lesson'])) {
    $level = $_POST['level'];
    $file_name = $_FILES['lesson']['name'];
    $file_tmp = $_FILES['lesson']['tmp_name'];
    $file_path = "uploads/" . basename($file_name);

    if (move_uploaded_file($file_tmp, $file_path)) {
        $stmt = $conn->prepare("INSERT INTO lessons (level, file_path) VALUES (?, ?)");
        $stmt->bind_param("is", $level, $file_path);

        if ($stmt->execute()) {
            echo "Leçon importée avec succès.";
        } else {
            echo "Erreur : " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Erreur lors du téléchargement du fichier.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Importer des Leçons</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <h1>Importer des Leçons</h1>
    <form method="POST" action="upload_lesson.php" enctype="multipart/form-data">
        <label>Niveau :</label>
        <input type="number" name="level" required>
        <label>Fichier PDF :</label>
        <input type="file" name="lesson" required>
        <button type="submit">Importer</button>
    </form>
</body>
</html>
