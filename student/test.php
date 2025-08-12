<?php
require '../db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $score = 0;
    foreach ($_POST['answers'] as $question_id => $answer) {
        $stmt = $conn->prepare("SELECT correct_answer FROM questions WHERE id=?");
        $stmt->bind_param("i", $question_id);
        $stmt->execute();
        $stmt->bind_result($correct_answer);
        $stmt->fetch();
        if ($answer == $correct_answer) {
            $score++;
        }
        $stmt->close();
    }

    $user_id = $_SESSION['user_id'];

    // Insérer le score du test
    $stmt = $conn->prepare("INSERT INTO tests (student_id, score) VALUES ((SELECT id FROM students WHERE user_id=?), ?)");
    $stmt->bind_param("ii", $user_id, $score);

    if ($stmt->execute()) {
        // Mettre à jour le niveau de l'étudiant en fonction du score
        $stmt = $conn->prepare("UPDATE students SET level = ? WHERE user_id = ?");
        $stmt->bind_param("ii", $score, $user_id);
        $stmt->execute();
        header("Location: dashboard.php");
    } else {
        echo "Erreur : " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    // Récupérer les questions
    $stmt = $conn->prepare("SELECT id, question FROM questions");
    $stmt->execute();
    $stmt->bind_result($id, $question);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Passer un Test</title>
    <link rel="stylesheet" type="text/css" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>Passer un Test</h1>
        <form method="POST" action="test.php">
            <?php while ($stmt->fetch()): ?>
                <div class="question">
                    <label><?php echo $question; ?></label>
                    <input type="text" name="answers[<?php echo $id; ?>]" required>
                </div>
            <?php endwhile; ?>
            <button type="submit">Soumettre</button>
        </form>
        <?php $stmt->close(); ?>
    </div>
</body>
</html>
