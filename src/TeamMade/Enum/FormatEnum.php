<?php

namespace RobotsDreams\TeamMade\Enum;

enum FormatEnum: string
{
    case TEXT = 'Text';
    case TABLE = 'Tabelle';
    case LIST = 'Liste';
    case CSV = 'CSV';
    case JSON = 'JSON';
    case STEP_BY_STEP = 'Schritt-für-Schritt-Anleitung';
    case UNORDERED_LIST = 'Spiegelstrichliste';
    case ORDERED_LIST = 'Nummerierte Liste';
    case ALIGNED_TEXT = 'gegliederte Absätze';
}
