<?php
require '../db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

// Récupérer le niveau de l'étudiant
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT level FROM students WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($level);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tableau de bord Étudiant</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <h1>Bienvenue, Étudiant</h1>
    <p>Niveau : <?php echo $level; ?></p>
    <a href="test.php">Passer un test</a>
    <a href="lessons.php">Voir les leçons</a>
    <a href="progress.php">Suivi de l'évolution</a>
</body>
</html>
