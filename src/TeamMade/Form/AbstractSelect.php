<?php

namespace RobotsDreams\TeamMade\Form;

use Stringable;

abstract class AbstractSelect implements Stringable
{
    private const OMIT_FIELD_STRING = '[EGAL]';

    public function __construct(
        protected readonly string $id,
        protected readonly array $cases
    ){
    }

    public function __toString(): string
    {
        $html = sprintf('<select id="%s">', $this->id);
        $html .= sprintf('<option selected="selected">%s</option>', self::OMIT_FIELD_STRING);
        foreach ($this->cases as $value) {
            $html .= sprintf('<option>%s</option>', $value->value);
        }

        $html .= '</select>';

        return $html;
    }

    abstract public function getId(): string;
    abstract public function getCases(): array;
}
