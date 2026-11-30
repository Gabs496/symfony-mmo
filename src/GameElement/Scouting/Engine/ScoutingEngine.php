<?php

namespace App\GameElement\Scouting\Engine;

use App\GameElement\Activity\Engine\ActivityEngine;
use App\GameElement\Map\Component\InMapComponent;
use App\GameElement\Map\Component\MapComponent;
use App\GameElement\Map\Component\Spawn\ObjectSpawn;
use App\GameElement\Map\Engine\MapSpawnEngine;
use App\GameElement\Map\Event\PreSpawnEvent;
use App\GameElement\Scouting\Activity\ScoutingActivity;
use App\GameElement\Scouting\Component\ScoutedByComponent;
use App\GameElement\Scouting\Event\ScoutingCompletedEvent;
use App\GameElement\Scouting\Event\ScoutingDurationEvent;
use App\GameElement\Scouting\Exception\NothingToScoutException;
use Doctrine\ORM\EntityManagerInterface;
use PennyPHP\Core\Engine\GameObjectEngine;
use PennyPHP\Core\GameObjectInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

/**
 * Objects of a map (mobs, resources, ...) are not spawned periodically: a player scouts the place where it is
 * (a ScoutingActivity). When scouting ends, every spawn of the map is rolled independently against its spawnRate
 * (0.3 = found in 30% of the scoutings): the objects found are spawned there, bound to the scout by a
 * ScoutedByComponent. A scouting can therefore find nothing, one or several objects.
 */
readonly class ScoutingEngine
{
    /** Duration of a scouting before the ScoutingDurationEvent modifiers (seconds) */
    public const float BASE_DURATION = 5.0;
    /** Lower bound of a scouting duration, whatever the modifiers (seconds) */
    public const float MIN_DURATION = 1.0;

    private const int ROLL_PRECISION = 1_000_000;

    public function __construct(
        private ActivityEngine           $activityEngine,
        private GameObjectEngine         $gameObjectEngine,
        private MapSpawnEngine           $mapSpawnEngine,
        private EventDispatcherInterface $eventDispatcher,
        private EntityManagerInterface   $entityManager,
    )
    {
    }

    /** @throws NothingToScoutException */
    public function startScouting(GameObjectInterface $scout): void
    {
        $inMap = $scout->getComponent(InMapComponent::class);
        if (!$inMap instanceof InMapComponent) {
            throw new NothingToScoutException('The scout is not in a map');
        }

        $map = $this->getMap($inMap->getMapId());
        if ($map->getSpawns()->isEmpty()) {
            throw new NothingToScoutException('Nothing can be found in map ' . $inMap->getMapId());
        }

        $this->activityEngine->run(new ScoutingActivity($scout, $inMap->getMapId(), $inMap->getPlace()));
    }

    /** In seconds */
    public function getScoutingDuration(ScoutingActivity $activity): float
    {
        $event = $this->eventDispatcher->dispatch(new ScoutingDurationEvent($activity, self::BASE_DURATION));
        return max(self::MIN_DURATION, $event->getDuration());
    }

    /**
     * Called when scouting completes: the subject of the activity must be hydrated
     * @return GameObjectInterface[] the objects found
     */
    public function completeScouting(ScoutingActivity $activity): array
    {
        $scout = $activity->getSubject();
        $map = $this->getMap($activity->getMapId());

        $found = [];
        foreach ($map->getSpawns() as $objectSpawn) {
            if (!$this->isFound($objectSpawn)) {
                continue;
            }

            $object = $this->mapSpawnEngine->spawnNewObject($map, $objectSpawn, $activity->getPlace());
            $object->setComponent(new ScoutedByComponent($scout));
            $this->eventDispatcher->dispatch(new PreSpawnEvent($map, $objectSpawn, $object));
            $this->entityManager->persist($object);
            $found[] = $object;
        }

        if (!empty($found)) {
            $this->entityManager->flush();
        }

        $this->eventDispatcher->dispatch(new ScoutingCompletedEvent($scout, $found));

        return $found;
    }

    private function isFound(ObjectSpawn $objectSpawn): bool
    {
        return random_int(1, self::ROLL_PRECISION) <= $objectSpawn->getSpawnRate() * self::ROLL_PRECISION;
    }

    private function getMap(string $mapId): MapComponent
    {
        $map = $this->gameObjectEngine->get($mapId)->getComponent(MapComponent::class);
        if (!$map instanceof MapComponent) {
            throw new NothingToScoutException("$mapId is not a map");
        }

        return $map;
    }
}
