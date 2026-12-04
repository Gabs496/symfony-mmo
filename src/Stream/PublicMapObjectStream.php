<?php

namespace App\Stream;

use PennyPHP\Core\GameObjectInterface;

/** Turbo Stream for a map field object visible to everyone: public update on the map field topic */
readonly class PublicMapObjectStream extends MapObjectStream implements PublicStreamInterface
{
    public function __construct(
        string              $mapId,
        GameObjectInterface $gameObject,
        string              $action,
        bool                $reloadInteractions = false,
    )
    {
        parent::__construct($mapId, $gameObject, $action, $reloadInteractions);
    }
}
