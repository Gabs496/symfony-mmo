<?php

namespace App\GameElement\Map\Handler;

use App\GameElement\Map\Component\InMapComponent;
use App\GameElement\Map\Component\MapComponent;
use App\GameElement\Map\Component\Spawn\ObjectSpawn;
use App\GameElement\Map\Engine\MapSpawnEngine;
use App\GameElement\Map\Event\PreSpawnEvent;
use App\GameElement\Map\Message\ObjectSpawnAction;
use App\GameElement\Map\Repository\InMapRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/** Handles the periodic spawn of the optional (currently disabled) ObjectSpawnScheduleProvider */
#[AsMessageHandler]
readonly class ObjectSpawnHandler
{
    private const string FIELD_PLACE = 'field';

    public function __construct(
        private InMapRepository $inMapRepository,
        private MapSpawnEngine  $mapSpawnEngine,
        private EventDispatcherInterface $eventDispatcher,
        private EntityManagerInterface $entityManager,
    )
    {

    }

    public function __invoke(ObjectSpawnAction $event): void
    {
        $map = $event->getMap();
        $objectSpawn = $event->getObjectSpawn();

        if (!$this->hasFreeSpace($map, $objectSpawn)) {
            return;
        }

        if ($this->isTimeToSpawn($objectSpawn->getSpawnRate())) {
            $gameObject = $this->mapSpawnEngine->spawnNewObject($map, $objectSpawn, self::FIELD_PLACE);
            $this->eventDispatcher->dispatch(new PreSpawnEvent($map, $objectSpawn, $gameObject));
            $this->entityManager->persist($gameObject);
            $this->entityManager->flush();
        }
    }

    private function isTimeToSpawn(float $spawnRate): bool
    {
        $randomNumber = bcdiv(random_int(0, 1000000000), 1000000000, 9);
        return bccomp($randomNumber, $spawnRate, 9) !== 1;
    }

    /** Whether the map field holds fewer objects of this prototype than its maxAvailability (whoever spawned them) */
    private function hasFreeSpace(MapComponent $map, ObjectSpawn $objectSpawn): bool
    {
        $taken = array_filter(
            $this->inMapRepository->findInMap($map, self::FIELD_PLACE),
            fn(InMapComponent $inMap) => $inMap->getGameObject()->isInstanceOf($objectSpawn->getPrototypeId()),
        );

        return count($taken) < $objectSpawn->getMaxAvailability();
    }
}
