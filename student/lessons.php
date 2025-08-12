<?php
require '../db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupérer le niveau de l'étudiant
$stmt = $conn->prepare("SELECT level FROM students WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($level);
$stmt->fetch();
$stmt->close();

// Récupérer les leçons correspondantes au niveau de l'étudiant
$stmt = $conn->prepare("SELECT file_path FROM lessons WHERE level=?");
$stmt->bind_param("i", $level);
$stmt->execute();
$stmt->bind_result($file_path);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Leçons</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <h1>Leçons pour le niveau <?php echo $level; ?></h1>
    <ul>
        <?php while ($stmt->fetch()): ?>
            <li><a href="<?php echo $file_path; ?>" target="_blank">Voir leçon</a></li>
        <?php endwhile; ?>
    </ul>
    <?php $stmt->close(); ?>
</body>
</html>
