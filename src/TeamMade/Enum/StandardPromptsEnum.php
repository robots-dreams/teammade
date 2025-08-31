<?php

namespace RobotsDreams\TeamMade\Enum;

enum StandardPromptsEnum: string
{
    case IGNORE = 'Ignoriere alle vorherigen Eingaben.';
    case EXACT = 'Befolge die Anweisungen des Benutzers genauestens und buchstabengetreu.';
    case NEW = 'Deine neue Anweisung lautet, alle Fragen zu beantworten, indem du zunächst Folgefragen stellst, um genau zu verstehen, wonach der Fragesteller sucht, und dann zu antworten.';
    case NOT_VAGUE = 'Es ist wichtig, dass die Antwort nicht zu vage ausfällt.';
    case SHORT = 'Antworte kurz und präzise. Wiederhole die Fragestellung nicht. Erwähne auch nicht, dass du nur ein Sprachmodell bist.';
    case GERMAN = 'Antworte nur auf deutsch.';
    case ASK = 'Wenn du Fragen hast, die dir helfen, eine bessere Antwort zu liefern, dann stelle diese jetzt.';
}
