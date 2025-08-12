<?php
require '../db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject = $_POST['subject'];
    $user_id = $_SESSION['user_id'];

    // Insérer ou mettre à jour le profil du professeur
    $stmt = $conn->prepare("INSERT INTO professors (user_id, subject) VALUES (?, ?) ON DUPLICATE KEY UPDATE subject=?");
    $stmt->bind_param("iss", $user_id, $subject, $subject);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
    } else {
        echo "Erreur : " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Remplir Profil</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <h1>Remplir Profil</h1>
    <form method="POST" action="profile.php">
        <label>Matière :</label>
        <input type="text" name="subject" required>
        <button type="submit">Soumettre</button>
    </form>
</body>
</html>
