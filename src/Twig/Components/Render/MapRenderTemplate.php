<?php

namespace App\Twig\Components\Render;

use App\GameElement\Character\Component\CharacterComponent;
use App\GameElement\Gathering\Component\ResourceComponent;
use App\GameElement\Gathering\Component\ResourceStatus;
use App\GameElement\Interaction\AbstractInteraction;
use App\GameElement\Interaction\Engine\InteractionEngine;
use App\GameElement\Item\Component\ItemComponent;
use App\GameElement\Map\Interaction\MapFieldInteractionContext;
use App\GameElement\Render\Component\RenderComponent;
use PennyPHP\Core\Entity\GameObject;
use PennyPHP\Core\GameObjectInterface;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/**
 * Render of an object in a map field.
 * The state part is the same for every player, the interactions depend on the $viewer: when it is not given
 * (e.g. rendering a stream broadcast to the whole map) the interactions are loaded lazily by each player,
 * see templates/parts/map_object_interactions.html.twig.
 */
#[AsTwigComponent(name: 'Render:MapRenderTemplate', template: 'components/Render/MapRenderTemplate.html.twig')]
class MapRenderTemplate
{

    public GameObject $gameObject;
    public ?GameObjectInterface $viewer = null;

    public RenderComponent $render;
    public ?CharacterComponent $characterComponent;

    public ?ItemComponent $itemComponent = null;

    public ?ResourceComponent $gatheringComponent = null;

    public ?ResourceStatus $attachedResourceComponent = null;

    public function __construct(
        private readonly InteractionEngine          $interactionEngine,
        private readonly MapFieldInteractionContext $mapFieldContext,
    )
    {
    }

    public function mount(GameObject $gameObject, ?GameObjectInterface $viewer = null): void
    {
        $this->gameObject = $gameObject;
        $this->viewer = $viewer;
        $this->render = $this->gameObject->getComponent(RenderComponent::class);
        $this->itemComponent = $this->gameObject->getComponent(ItemComponent::class);
        $this->characterComponent = $this->gameObject->getComponent(CharacterComponent::class);
        $this->gatheringComponent = $this->gameObject->getComponent(ResourceComponent::class);
        $this->attachedResourceComponent = $this->gameObject->getComponent(ResourceStatus::class);
    }

    /** @return AbstractInteraction[]|null null when the viewer is unknown */
    public function getInteractions(): ?array
    {
        return $this->viewer ? $this->interactionEngine->getInteractions($this->gameObject, $this->viewer, $this->mapFieldContext) : null;
    }
}
