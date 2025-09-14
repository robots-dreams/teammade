<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\WriteStyleEnum;

class WriteStyleSelect extends AbstractSelect
{
    public function __construct()
    {
        parent::__construct($this->getId(), $this->getCases());
    }

    public function getId(): string
    {
        return 'write_style';
    }

    public function getCases(): array
    {
        return WriteStyleEnum::cases();
    }
}
