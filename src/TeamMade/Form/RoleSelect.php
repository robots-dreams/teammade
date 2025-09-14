<?php

namespace RobotsDreams\TeamMade\Form;

use RobotsDreams\TeamMade\Enum\RoleEnum;

class RoleSelect extends AbstractSelect
{
    public function __construct()
    {
        parent::__construct($this->getId(), $this->getCases());
    }

    public function getId(): string
    {
        return 'role';
    }

    public function getCases(): array
    {
        return RoleEnum::cases();
    }
}
