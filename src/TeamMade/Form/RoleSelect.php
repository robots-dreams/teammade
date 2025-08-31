<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\RoleEnum;

class RoleSelect
{
    public function __toString(): string
    {
        $html = '<select id="role">';
        foreach (RoleEnum::cases() as $value) {
            $html .= sprintf('<option>%s</option>', $value->value);
        }

        $html .= '</select>';

        return $html;
    }
}
