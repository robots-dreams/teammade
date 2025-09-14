<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\TemperatureEnum;

class TemperatureSelect
{
    public function __toString(): string
    {
        $html = '<select id="temperature">';
        foreach (TemperatureEnum::cases() as $value) {
            $html .= sprintf('<option>%s</option>', $value->value);
        }

        $html .= '</select>';

        return $html;
    }
}
