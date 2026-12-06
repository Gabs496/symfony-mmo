<?php

namespace App\GameElement\Map\Scheduler;

use App\GameElement\Map\Component\MapComponent;
use App\GameElement\Map\Message\ObjectSpawnAction;
use Doctrine\ORM\EntityManagerInterface;
use Error;
use PennyPHP\Core\InMemoryGameObjectInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\Scheduler\Event\FailureEvent;
use Symfony\Component\Scheduler\RecurringMessage;
use Symfony\Component\Scheduler\Schedule;
use Symfony\Component\Scheduler\ScheduleProviderInterface;

/**
 * OPTIONAL module, currently DISABLED: periodic spawn of the map objects (every 5 seconds each spawn of each map is
 * rolled against its spawnRate, see ObjectSpawnHandler). Objects are normally spawned by scouting
 * (App\GameElement\Scouting\Engine\ScoutingEngine).
 *
 * To enable it: add #[AsSchedule('game_map_spawn')] to this class and consume the scheduler_game_map_spawn transport
 * (messenger:consume scheduler_game_map_spawn). Before doing it, consider that objects spawned here have no
 * ScoutedByComponent (so the visibility rule of Scouting hides them from everyone). Each spawn stops while the map
 * field holds ObjectSpawn::maxAvailability objects of its prototype.
 */
class ObjectSpawnScheduleProvider implements ScheduleProviderInterface
{
    private ?Schedule $schedule = null;
    private array $inMemoryMaps;

    /** @param iterable<InMemoryGameObjectInterface> $inMemoryGameObjects */
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        #[AutowireIterator('game.object.in_memory')]
        iterable               $inMemoryGameObjects,
    )
    {
        $this->inMemoryMaps = [];
        foreach ($inMemoryGameObjects as $inMemoryGameObject) {
            if ($mapComponent = $inMemoryGameObject->getComponent(MapComponent::class)) {
                $this->inMemoryMaps[] = $mapComponent;
            }
        }
    }

    public function getSchedule(): Schedule
    {
        if ($this->schedule) {
            return $this->schedule;
        }

        $schedule = new Schedule();

        // Tasks
        $this->scheduleObjectSpawn($schedule);

        $this->schedule = $schedule;
        return $schedule;
    }

    private function scheduleObjectSpawn(Schedule $schedule): void
    {
        $maps = $this->entityManager->getRepository(MapComponent::class)->findAll();
        $maps = array_merge($maps, $this->inMemoryMaps);
        foreach ($maps as $map) {
            $objectSpawns = $map->getSpawns();
            if (empty($objectSpawns)) {
                continue;
            }


            foreach ($objectSpawns as $objectSpawn) {
                $message = new ObjectSpawnAction($objectSpawn, $map);
                $recurringMessage = RecurringMessage::every('5 seconds', $message);
                $schedule->add($recurringMessage);
            }
        }
    }

    #[AsEventListener(FailureEvent::class)]
    public function onFail(FailureEvent $event): void
    {
        /** @var Error[] $trace */
        $error = $event->getError();
        while($previous = $error->getPrevious()) {
            $error = $previous;
        }
        print_r($error->getMessage());
        print_r($error->getTraceAsString());
    }
}