<?php
include 'db.php';
session_start();

// For first question score initialize
if (!isset($_SESSION['score'])) {
    $_SESSION['score'] = 0;
}

if ($_POST) {

    // Total questions
    $query = "SELECT * FROM questions";
    $total_questions = mysqli_num_rows(mysqli_query($connection, $query));

    // Current question number
    $number = $_POST['number'];

    // Check if option selected
    if (!isset($_POST['choice'])) {
        header("Location: question.php?n=" . $number);
        exit();
    }

    $selected_choice = $_POST['choice'];

    // Next question
    $next = $number + 1;

    // Correct answer
    $query = "SELECT * FROM options 
              WHERE question_number = $number 
              AND is_correct = 1";
    $result = mysqli_query($connection, $query);
    $row = mysqli_fetch_assoc($result);

    $correct_choice = $row['id'];

    // Check answer
    if ($selected_choice == $correct_choice) {
        $_SESSION['score']++;
    }

    // Redirect
    if ($number == $total_questions) {
        header("Location: final.php");
    } else {
        header("Location: question.php?n=" . $next);
    }
}
?>
