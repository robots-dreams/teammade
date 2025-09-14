<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\TargetAudienceEnum;

class TargetAudienceSelect extends AbstractSelect
{
    public function __construct()
    {
        parent::__construct($this->getId(), $this->getCases());
    }

    public function getId(): string
    {
        return 'target_audience';
    }

    public function getCases(): array
    {
        return TargetAudienceEnum::cases();
    }
}
