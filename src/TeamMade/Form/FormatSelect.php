<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\FormatEnum;

class FormatSelect extends AbstractSelect
{
    public function __construct()
    {
        parent::__construct($this->getId(), $this->getCases());
    }

    public function getId(): string
    {
        return 'format';
    }

    public function getCases(): array
    {
        return FormatEnum::cases();
    }
}
