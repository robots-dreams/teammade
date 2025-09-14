<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\TemperatureEnum;

class TemperatureSelect extends AbstractSelect
{
    public function __construct()
    {
        parent::__construct($this->getId(), $this->getCases());
    }

    public function getId(): string
    {
        return 'temperature';
    }

    public function getCases(): array
    {
        return TemperatureEnum::cases();
    }
}
