<?php
require '../db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Récupérer le suivi de l'étudiant
$stmt = $conn->prepare("SELECT date, progress FROM progress WHERE student_id=(SELECT id FROM students WHERE user_id=?)");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($date, $progress);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Suivi de l'évolution</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <h1>Suivi de l'évolution</h1>
    <table>
        <tr>
            <th>Date</th>
            <th>Évolution</th>
        </tr>
        <?php while ($stmt->fetch()): ?>
            <tr>
                <td><?php echo $date; ?></td>
                <td><?php echo $progress; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <?php $stmt->close(); ?>
</body>
</html>
