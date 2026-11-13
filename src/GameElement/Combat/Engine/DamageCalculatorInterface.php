<?php

namespace App\GameElement\Combat\Engine;

use App\GameElement\Combat\Phase\Attack;
use App\GameElement\Combat\Phase\Damage;
use App\GameElement\Combat\Phase\Defense;

interface DamageCalculatorInterface
{
    public function calculateDamage(Attack $attack, Defense $defense): Damage;
}
