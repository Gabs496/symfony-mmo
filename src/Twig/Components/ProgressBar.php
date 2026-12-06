<?php

namespace App\Twig\Components;

use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/**
 * Progress bar, in two variants:
 * - static: filled at $percentage, e.g. <twig:ProgressBar :percentage="0.4" bg="bg-danger"/>
 * - timed: fills up in $duration seconds (e.g. the time left to finish an activity), e.g. <twig:ProgressBar :duration="5"/>
 */
#[AsTwigComponent]
final class ProgressBar
{
    /** Static variant: filled fraction, from 0 to 1 (values outside are clamped) */
    public float $percentage = 0.0;

    /** Timed variant: seconds the bar takes to fill up; when set, $percentage is ignored */
    public ?float $duration = null;

    /** Bootstrap background class of the bar */
    public string $bg = 'bg-primary';

    public function isTimed(): bool
    {
        return $this->duration !== null;
    }

    /** Width of the static bar in percent (0-100) */
    public function getWidth(): float
    {
        return max(0.0, min(1.0, $this->percentage)) * 100;
    }

    /** Duration of the timed animation in seconds (never negative) */
    public function getAnimationDuration(): float
    {
        return max(0.0, (float) $this->duration);
    }
}
