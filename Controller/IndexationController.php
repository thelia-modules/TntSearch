<?php

namespace TntSearch\Controller;

use Exception;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Thelia\Controller\Admin\BaseAdminController;
use Thelia\Core\HttpFoundation\Request;
use Thelia\Core\Security\AccessManager;
use Thelia\Core\Security\Resource\AdminResources;
use Thelia\Tools\TokenProvider;
use Thelia\Tools\URL;
use TntSearch\Service\Provider\IndexationProvider;
use TntSearch\TntSearch;

#[Route("/admin/module/TntSearch", name: "tntsearch_indexation")]
class IndexationController extends BaseAdminController
{
    #[Route("/generate-indexes", name: "_generation", methods: ["POST"])]
    public function generateIndexesAction(Request $request, TokenProvider $tokenProvider, IndexationProvider $indexationProvider): Response
    {
        if (null !== $response = $this->checkAuth(AdminResources::MODULE, 'TntSearch', AccessManager::UPDATE)) {
            return $response;
        }

        $tokenProvider->checkToken((string) $request->request->get('_token'));

        ini_set('max_execution_time', 3600);

        try {
            $indexationProvider->indexAll();
        } catch (Exception $exception) {
            $error = $exception->getMessage();

            return $this->generateRedirect(URL::getInstance()->absoluteUrl("/admin/module/TntSearch", ['error' => $error]));
        }

        return $this->generateRedirect(URL::getInstance()->absoluteUrl("/admin/module/TntSearch", ['success' => true]));
    }
}
