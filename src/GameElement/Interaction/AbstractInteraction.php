<?php

namespace App\GameElement\Interaction;

/**
 * An action a viewer can perform on an object. It is also the Messenger message dispatched when the player
 * executes it (see App\Controller\InteractionController): each GameElement implementing an interaction provides
 * an #[AsMessageHandler] for its class.
 *
 * Providers create it (they may add data in the subclass constructor, e.g. a target slot); the InteractionEngine
 * then binds it to the object, the viewer and the context. It only holds scalar values, so it can be routed to an
 * async transport.
 *
 * $defaultPriority: how much it is the natural action on the object, used to choose the default interaction
 * (DefaultInteractionResolverInterface, the highest wins); null = never executed as default, only from the menu
 * (e.g. destructive actions like Drop). Each subclass declares its own default value, a provider may pass another
 * one depending on the object/viewer/context.
 */
abstract class AbstractInteraction
{
    private ?string $objectId = null;
    private ?string $viewerId = null;
    private ?string $contextName = null;

    public const int PRIORITY_LOW = 10;
    public const int PRIORITY_NORMAL = 50;
    public const int PRIORITY_HIGH = 100;

    public function __construct(
        private readonly string $label,
        private readonly ?int   $defaultPriority = self::PRIORITY_NORMAL,
    )
    {
    }

    /** Unique identifier of the interaction type (sent by the client to select it), e.g. "gathering.gather" */
    abstract public function getId(): string;

    public function getLabel(): string
    {
        return $this->label;
    }

    /** null = never the default interaction */
    public function getDefaultPriority(): ?int
    {
        return $this->defaultPriority;
    }

    /** @internal called by InteractionEngine */
    public function bind(string $objectId, string $viewerId, string $contextName): static
    {
        $this->objectId = $objectId;
        $this->viewerId = $viewerId;
        $this->contextName = $contextName;

        return $this;
    }

    public function getObjectId(): string
    {
        return $this->objectId;
    }

    /** The game object of the player executing the interaction */
    public function getViewerId(): string
    {
        return $this->viewerId;
    }

    public function getContextName(): string
    {
        return $this->contextName;
    }
}
