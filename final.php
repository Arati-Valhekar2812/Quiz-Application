<?php

session_start();

?>

<html>
    <head>
        <title>PHP Quizer</title>
        <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <p>PHP Quizer</p>
</div>
</header>

<main>
    <div class="container">
        <h2>Your Result</h2>
        <p>Congratulation you have completed this test Successfully.</p>
        <p>Your<strong>Score</strong>is<?php echo $SESSION['score']; ?></p>
        <?php unset($_SESSION['score']); ?>
    
</main>
</body>
</html>
