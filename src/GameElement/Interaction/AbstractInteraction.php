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
 */
abstract class AbstractInteraction
{
    private ?string $objectId = null;
    private ?string $viewerId = null;
    private ?string $contextName = null;

    public function __construct(
        private readonly string $label,
    )
    {
    }

    /** Unique identifier of the interaction type (sent by the client to select it), e.g. "gathering.gather" */
    abstract public function getId(): string;

    public function getLabel(): string
    {
        return $this->label;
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
