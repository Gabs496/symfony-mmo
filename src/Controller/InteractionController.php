<?php

namespace App\Controller;

use App\Entity\Data\Player;
use App\GameElement\Interaction\AbstractInteraction;
use App\GameElement\Interaction\Engine\InteractionEngine;
use App\GameElement\Interaction\Exception\InteractionContextNotFoundException;
use App\GameElement\Interaction\InteractionContextInterface;
use App\GameElement\Notification\Exception\UserNotificationException;
use PennyPHP\Core\Engine\GameObjectEngine;
use PennyPHP\Core\Exception\GameObjectNotFound;
use PennyPHP\Core\GameObjectInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Messenger\Exception\HandlerFailedException;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsCsrfTokenValid;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\Turbo\TurboBundle;

/**
 * Single entry point to execute any interaction (see templates/components/Interaction.html.twig).
 *
 * The interaction is never built from the request: the providers are asked again which interactions the player
 * has on that object in that context, and the matching instance (or the default one) is dispatched as a message. So an interaction
 * can be executed only if it is offered, and its data come from the server.
 */
class InteractionController extends AbstractController
{
    public function __construct(
        private readonly InteractionEngine   $interactionEngine,
        private readonly GameObjectEngine    $gameObjectEngine,
        private readonly MessageBusInterface $messageBus,
    )
    {
    }

    /**
     * The interactions currently offered to the logged player on an object in a context, rendered in the turbo-frame
     * that requested them (Turbo-Frame header; "interactions_<context>_<object>" without it), see
     * templates/interaction/frame.html.twig. Loaded each time the interactions menu (InteractionsMenu) is opened, so
     * they are always up to date. ?dropdown=1 renders them as dropdown items.
     */
    #[Route('/interaction/{context}/{object}', name: 'app_interaction_list', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function list(string $context, string $object, Request $request): Response
    {
        /** @var Player $player */
        $player = $this->getUser();

        try {
            $interactionContext = $this->interactionEngine->getContext($context);
            $gameObject = $this->gameObjectEngine->get($object);
        } catch (InteractionContextNotFoundException|GameObjectNotFound $e) {
            throw $this->createNotFoundException($e->getMessage(), $e);
        }

        return $this->render('interaction/frame.html.twig', [
            'frameId' => $request->headers->get('Turbo-Frame') ?: sprintf('interactions_%s_%s', $context, $gameObject->getId()),
            'interactions' => $this->interactionEngine->getInteractions($gameObject, $player->getGameObject(), $interactionContext),
            'asDropdown' => $request->query->getBoolean('dropdown'),
        ]);
    }

    #[Route('/interaction', name: 'app_interaction', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    #[IsCsrfTokenValid('interaction', tokenKey: '_csrf_token')]
    public function execute(Request $request): Response
    {
        /** @var Player $player */
        $player = $this->getUser();
        [$object, $context] = $this->getTarget($request);

        $interactionId = $request->getPayload()->getString('interaction');
        $interaction = $this->interactionEngine->find($object, $player->getGameObject(), $context, $interactionId)
            ?? throw $this->createAccessDeniedException(sprintf('Interaction "%s" not available on object "%s"', $interactionId, $object->getId()));

        return $this->dispatch($interaction, $request);
    }

    /**
     * Executes the default interaction of the player on the object (InteractionEngine::findDefault()), e.g. when the
     * object is clicked (interactive(..., default=true)): same fields as app_interaction, without "interaction".
     */
    #[Route('/interaction/default', name: 'app_interaction_default', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    #[IsCsrfTokenValid('interaction', tokenKey: '_csrf_token')]
    public function executeDefault(Request $request): Response
    {
        /** @var Player $player */
        $player = $this->getUser();
        [$object, $context] = $this->getTarget($request);

        $interaction = $this->interactionEngine->findDefault($object, $player->getGameObject(), $context)
            ?? throw new UserNotificationException($player->getId(), 'No action available');

        return $this->dispatch($interaction, $request);
    }

    /** @return array{GameObjectInterface, InteractionContextInterface} the object and the context posted */
    private function getTarget(Request $request): array
    {
        try {
            return [
                $this->gameObjectEngine->get($request->getPayload()->getString('object')),
                $this->interactionEngine->getContext($request->getPayload()->getString('context')),
            ];
        } catch (InteractionContextNotFoundException|GameObjectNotFound $e) {
            throw new BadRequestHttpException($e->getMessage(), $e);
        }
    }

    private function dispatch(AbstractInteraction $interaction, Request $request): Response
    {
        try {
            $this->messageBus->dispatch($interaction);
        } catch (HandlerFailedException $e) {
            // rethrow the handler exception (e.g. UserNotificationException, handled by the notification listener)
            throw $e->getWrappedExceptions()[array_key_first($e->getWrappedExceptions())] ?? $e;
        }

        // The UI is updated by the Mercure streams: a Turbo request needs no content
        if (TurboBundle::STREAM_FORMAT === $request->getPreferredFormat()) {
            $request->setRequestFormat(TurboBundle::STREAM_FORMAT);
            return new Response();
        }

        return $this->redirectToRoute('app_map', status: Response::HTTP_SEE_OTHER);
    }
}
