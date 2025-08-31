<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\FormatEnum;

class FormatSelect
{
    public function __toString(): string
    {
        $html = '<select id="format">';
        foreach (FormatEnum::cases() as $value) {
            $html .= sprintf('<option>%s</option>', $value->value);
        }

        $html .= '</select>';

        return $html;
    }
}
