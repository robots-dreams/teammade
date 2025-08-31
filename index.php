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
<table>
    <tr>
        <th>
            Du bist nun ein
        </th>
        <td>
            <?= new RoleSelect() ?>
        </td>
    </tr>
    <tr>
        <th>
            Deine Zielgruppe sind
        </th>
        <td>
            <?= new TargetAudienceSelect() ?>
        </td>
    </tr>
    <tr>
        <th>
            Schreibe deine Antwort in folgendem Schreibstil:
        </th>
        <td>
            <?= new WriteStyleSelect() ?>
        </td>
    </tr>
    <tr>
        <th>
            Hier ist der Textinput:
        </th>
        <td>
            Finde Keywords für ein Test
        </td>
    </tr>
    <tr>
        <th>
            Hier ist deine Aufgabe:
        </th>
        <td>
            Dies ist noch ein Test
        </td>
    </tr>
    <tr>
        <th>
            Gib die Antwort aus als
        </th>
        <td>
            <?= new FormatSelect() ?>
        </td>
    </tr>
</table>

<script src="public/js/scripts.js"></script>
</body>

</html>
