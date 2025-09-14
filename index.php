<?php

use RobotsDreams\TeamMade\Form\FormatSelect;
use RobotsDreams\TeamMade\Form\RoleSelect;
use RobotsDreams\TeamMade\Form\TargetAudienceSelect;
use RobotsDreams\TeamMade\Form\TemperatureSelect;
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
<div class="logoDiv">
    <h1>
        <img src="public/img/logo.png" class="logo" alt="Awesome Logo of the TeamMade">
    </h1>
</div>

<form>
    <div class="container">
        <label for="role">Du bist nun ein:</label>
        <?= new RoleSelect() ?>
        <label for="target_audience">Deine Zielgruppe ist:</label>
        <?= new TargetAudienceSelect() ?>
        <label for="write_style">Schreibe deine Antwort in folgendem Schreibstil:</label>
        <?= new WriteStyleSelect() ?>
        <label for="text">Hier ist deine Aufgabe:</label>
        <textarea id="text" name="text" rows="5"></textarea>
        <label for="format">Gib die Antwort aus als:</label>
        <?= new FormatSelect() ?>
        <label for="temperature">Temperatur: (Niedriger Wert=Faktisch; Hoher Wert=kreativ)</label>
        <?= new TemperatureSelect() ?>

        <input type="reset">

        <button value="Submit">
            <span class="button-outer">
                <span class="button-inner">
                    <span>Los!</span>
                </span>
            </span>
        </button>
    </div>
</form>
<div class="container">
    <label for="result">Ergebnis:</label>
    <textarea id="result" name="result" rows="18"></textarea>
</div>
<script src="public/js/scripts.js"></script>
</body>
</html>
