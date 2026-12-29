<?php

namespace App\Twig;

/**
 * HTML attributes returned by a Twig function, usable both ways:
 *   <div {{ fn() }}>                                  printed as escaped attributes
 *   component('X', {…}|merge(fn()))                   merged as attributes of a component (iterable name => value)
 */
final readonly class HtmlAttributes implements \IteratorAggregate, \Stringable
{
    /** @param array<string, string> $attributes */
    public function __construct(private array $attributes)
    {
    }

    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->attributes);
    }

    public function __toString(): string
    {
        $html = [];
        foreach ($this->attributes as $name => $value) {
            $html[] = sprintf('%s="%s"', $name, htmlspecialchars($value, \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8'));
        }

        return implode(' ', $html);
    }
}
