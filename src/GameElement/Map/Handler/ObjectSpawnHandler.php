<?php

namespace App\GameElement\Map\Handler;

use App\GameElement\Map\Engine\MapSpawnEngine;
use App\GameElement\Map\Event\PreSpawnEvent;
use App\GameElement\Map\Message\ObjectSpawnAction;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/** @deprecated Unused: see ObjectSpawnScheduleProvider */
#[AsMessageHandler]
readonly class ObjectSpawnHandler
{
    public function __construct(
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

        if ($this->isTimeToSpawn($objectSpawn->getSpawnRate())) {
            $gameObject = $this->mapSpawnEngine->spawnNewObject($map, $objectSpawn);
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
}