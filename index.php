<?php

use RobotsDreams\TeamMade\Form\FormatSelect;
use RobotsDreams\TeamMade\Form\RoleSelect;
use RobotsDreams\TeamMade\Form\TargetAudienceSelect;
use RobotsDreams\TeamMade\Form\WriteStyleSelect;

require __DIR__ . '/vendor/autoload.php';
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>TeamMade</title>
    <meta name="author" content="">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="public/css/styles.css" rel="stylesheet">
</head>
<body>
<h3>Contact Form</h3>
<div class="container">
    <form action="">
        <label for="role">Du bist nun ein:</label>
        <?= new RoleSelect() ?>
        <label for="target_audience">Deine Zielgruppe ist:</label>
        <?= new TargetAudienceSelect() ?>
        <label for="write_style">Schreibe deine Antwort in folgendem Schreibstil:</label>
        <?= new WriteStyleSelect() ?>
        <label for="text">Hier ist deine Aufgabe:</label>
        <textarea id="text" name="text" placeholder="Hier ist deine Aufgabe:" rows="15"></textarea>
        <label for="format">Gib die Antwort aus als:</label>
        <?= new FormatSelect() ?>

        <input type="submit" value="Submit">
    </form>
</div>
<div class="container">
    <label for="result">Ergebnis:</label>
    <textarea id="result" name="result" rows="40"></textarea>
</div>
<script src="public/js/scripts.js"></script>
</body>
</html>
