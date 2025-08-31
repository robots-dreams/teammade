<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\TargetAudienceEnum;

class TargetAudienceSelect
{
    public function __toString(): string
    {
        $html = '<select id="target_audience">';
        foreach (TargetAudienceEnum::cases() as $value) {
            $html .= sprintf('<option>%s</option>', $value->value);
        }

        $html .= '</select>';

        return $html;
    }
}
