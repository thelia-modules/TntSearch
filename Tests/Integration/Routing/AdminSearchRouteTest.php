<?php

declare(strict_types=1);

namespace TntSearch\Tests\Integration\Routing;

use Symfony\Component\Routing\RouterInterface;
use Thelia\Test\IntegrationTestCase;

/**
 * /admin/search is the search page of the back-office theme: the results page of the module has its own path, and
 * keeps its route name so that a path generated from it still resolves.
 */
final class AdminSearchRouteTest extends IntegrationTestCase
{
    public function testTheBackOfficeSearchIsAnsweredByTheThemeAndNotByTheModule(): void
    {
        $route = $this->router()->match('/admin/search');

        self::assertSame('admin.search', $route['_route'] ?? null);
    }

    public function testTheModuleSearchPageKeepsItsRouteNameOnItsOwnPath(): void
    {
        self::assertStringEndsWith('/admin/tntsearch/search', $this->router()->generate('front_search_front_search_loop'));
    }

    private function router(): RouterInterface
    {
        $router = $this->getService('router');
        self::assertInstanceOf(RouterInterface::class, $router);

        return $router;
    }
}
