<?php

namespace App\Twig\Components\Render;

use App\GameElement\Character\Component\CharacterComponent;
use App\GameElement\Gathering\Component\ResourceComponent;
use App\GameElement\Gathering\Component\ResourceStatus;
use App\GameElement\Item\Component\ItemComponent;
use App\GameElement\Map\Interaction\MapFieldInteractionContext;
use App\GameElement\Render\Component\RenderComponent;
use PennyPHP\Core\Entity\GameObject;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

/**
 * Render of an object in a map field, the same for every player (it is also broadcast by the map streams): the
 * interactions, which depend on the viewer, are loaded by the dropdown when the player opens it.
 */
#[AsTwigComponent(name: 'Render:MapRenderTemplate', template: 'components/Render/MapRenderTemplate.html.twig')]
class MapRenderTemplate
{

    public GameObject $gameObject;

    public RenderComponent $render;
    public ?CharacterComponent $characterComponent;

    public ?ItemComponent $itemComponent = null;

    public ?ResourceComponent $gatheringComponent = null;

    public ?ResourceStatus $attachedResourceComponent = null;

    public function mount(GameObject $gameObject): void
    {
        $this->gameObject = $gameObject;
        $this->render = $this->gameObject->getComponent(RenderComponent::class);
        $this->itemComponent = $this->gameObject->getComponent(ItemComponent::class);
        $this->characterComponent = $this->gameObject->getComponent(CharacterComponent::class);
        $this->gatheringComponent = $this->gameObject->getComponent(ResourceComponent::class);
        $this->attachedResourceComponent = $this->gameObject->getComponent(ResourceStatus::class);
    }

    public function getContextName(): string
    {
        return MapFieldInteractionContext::getName();
    }
}
