<?php

namespace App\GameElement\Scouting\Exception;

use RuntimeException;

/** The scout is not in a map, or the map declares no spawn */
class NothingToScoutException extends RuntimeException
{
}
