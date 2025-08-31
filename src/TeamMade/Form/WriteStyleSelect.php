<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\WriteStyleEnum;

class WriteStyleSelect
{
    public function __toString(): string
    {
        $html = '<select>';
        foreach (WriteStyleEnum::cases() as $value) {
            $html .= sprintf('<option>%s</option>', $value->value);
        }

        $html .= '</select>';

        return $html;
    }
}
