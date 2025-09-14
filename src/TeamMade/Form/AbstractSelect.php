<?php

namespace RobotsDreams\TeamMade\Form;

use Stringable;

abstract class AbstractSelect implements Stringable
{
    public function __construct(
        protected readonly string $id,
        protected readonly array $cases
    ){
    }

    public function __toString(): string
    {
        $html = sprintf('<select id="%s">', $this->id);
        foreach ($this->cases as $value) {
            $html .= sprintf('<option>%s</option>', $value->value);
        }

        $html .= '</select>';

        return $html;
    }

    abstract public function getId(): string;
    abstract public function getCases(): array;
}
