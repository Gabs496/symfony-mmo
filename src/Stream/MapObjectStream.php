<?php

namespace App\Stream;

use PennyPHP\Core\GameObjectInterface;

/**
 * PRIVATE Turbo Stream for a single game object shown in a map field, sent to one viewer (the object is visible only
 * to some players, see Map\Visibility\MapVisibilityEngine). Objects visible to everyone use PublicMapObjectStream.
 * Action is one of the blocks of streams/map_object.stream.html.twig: "append", "update", "remove".
 */
readonly class MapObjectStream implements BroadcastStreamInterface
{
    public const string APPEND = 'append';
    public const string UPDATE = 'update';
    public const string REMOVE = 'remove';

    public function __construct(
        private string              $mapId,
        private GameObjectInterface $gameObject,
        private string              $action,
        /** "update" only: the change may alter the interactions, each player must reload them */
        private bool                $reloadInteractions = false,
        /** Game object id of the player receiving it; null only for PublicMapObjectStream */
        private ?string             $viewerId = null,
    )
    {
    }

    /** The public topic of the map field, or the private one of $viewerId */
    public static function getTopic(string $mapId, ?string $viewerId = null): string
    {
        return 'map_field_' . $mapId . ($viewerId !== null ? '_viewer_' . $viewerId : '');
    }

    public function getTopics(): array
    {
        return [self::getTopic($this->mapId, $this->viewerId)];
    }

    public function getTemplate(): string
    {
        return 'streams/map_object.stream.html.twig';
    }

    public function getOptions(): array
    {
        return [
            'entity' => $this->gameObject,
            'id' => $this->gameObject->getId(),
            'reloadInteractions' => $this->reloadInteractions,
        ];
    }

    public function getObject(): ?object
    {
        return $this->gameObject;
    }

    public function getAction(): ?string
    {
        return $this->action;
    }
}
