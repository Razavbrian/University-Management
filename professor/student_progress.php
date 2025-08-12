<?php
require '../db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'professor') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupérer les étudiants suivis par le professeur
$stmt = $conn->prepare("SELECT s.id, u.username, p.date, p.progress 
                        FROM students s 
                        JOIN users u ON s.user_id = u.id 
                        JOIN progress p ON s.id = p.student_id 
                        WHERE s.level = (SELECT subject FROM professors WHERE user_id = ?)");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($student_id, $username, $date, $progress);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Suivi des Étudiants</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <h1>Suivi des Étudiants</h1>
    <table>
        <tr>
            <th>Nom d'utilisateur</th>
            <th>Date</th>
            <th>Évolution</th>
        </tr>
        <?php while ($stmt->fetch()): ?>
            <tr>
                <td><?php echo $username; ?></td>
                <td><?php echo $date; ?></td>
                <td><?php echo $progress; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <?php $stmt->close(); ?>
</body>
</html>
