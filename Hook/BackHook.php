<?php

namespace TntSearch\Hook;

use Thelia\Core\Event\Hook\HookRenderBlockEvent;
use Thelia\Core\Event\Hook\HookRenderEvent;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Thelia\Core\Hook\BaseHook;
use Thelia\Core\Security\AccessManager;
use Thelia\Core\Security\Resource\AdminResources;
use Thelia\Core\Security\SecurityContext;
use Thelia\Core\Template\Parser\ParserResolver;
use Thelia\Tools\URL;
use TntSearch\TntSearch;

class BackHook extends BaseHook
{
    public function __construct(
        private readonly SecurityContext $securityContext,
        ?EventDispatcherInterface $dispatcher = null,
        ?ParserResolver $parserResolver = null,
    ) {
        parent::__construct($dispatcher, $parserResolver);
    }

    public static function getSubscribedHooks(): array
    {
        return [
            'module.configuration' => [
                ['type' => 'back', 'method' => 'onModuleConfig'],
            ],
            'main.top-menu-reports' => [
                ['type' => 'back', 'method' => 'onMainTopMenuReports'],
            ],
            'main.top-menu-configuration' => [
                ['type' => 'back', 'method' => 'onMainTopMenuConfiguration'],
            ],
        ];
    }

    public function onModuleConfig(HookRenderEvent $event): void
    {
        $event->add(
            $this->render(
                'TntSearch/module-configuration.html.twig',
                [
                    'on_the_fly_update' => TntSearch::getConfigValue(TntSearch::ON_THE_FLY_UPDATE, true),
                ]
            )
        );
    }

    /**
     * The log of the searches the TntSearch engine served: data of the module, not the "Searched terms" statistics
     * of the core, hence a label that tells them apart.
     */
    public function onMainTopMenuReports(HookRenderBlockEvent $event): void
    {
        if (!$this->canViewModule()) {
            return;
        }

        $event->add(
            [
                'id' => 'search_log_menu_tags',
                'class' => '',
                'url' => URL::getInstance()->absoluteUrl('/admin/search_log'),
                'title' => $this->trans('Searches (TntSearch engine)', [], TntSearch::DOMAIN_NAME),
            ]
        );
    }

    /**
     * The synonyms the TntSearch engine reads: data of the module, not the search synonyms of the core.
     */
    public function onMainTopMenuConfiguration(HookRenderBlockEvent $event): void
    {
        if (!$this->canViewModule()) {
            return;
        }

        $event->add(
            [
                'id' => 'search_synonyme_menu',
                'class' => '',
                'url' => URL::getInstance()->absoluteUrl('/admin/module/TntSearch/synonym'),
                'title' => $this->trans('Synonym Management', [], TntSearch::DOMAIN_NAME),
            ]
        );
    }

    private function canViewModule(): bool
    {
        return $this->securityContext->isGranted(['ADMIN'], [AdminResources::MODULE], ['TntSearch'], [AccessManager::VIEW]);
    }
}
