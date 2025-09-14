<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\TargetAudienceEnum;

interface SelectInterface
{
    public function getId(): string;
    public function getCases(): array;
}
