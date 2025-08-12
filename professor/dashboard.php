<?php
require '../db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tableau de bord Professeur</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <h1>Bienvenue, Professeur</h1>
    <a href="profile.php">Remplir Profil</a>
    <a href="upload_lesson.php">Importer des leçons</a>
    <a href="student_progress.php">Suivi des élèves</a>
</body>
</html>
