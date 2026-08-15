<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;



class RecetteController extends AbstractController
{
    #[Route('/recette/', name:'recette.index',)]
    public function index(Request $request): Response
    {
    return $this->render('recette/index.html.twig' );     
    }

    #[Route('/recette/{slug}-{id}', name:'recette.show', requirements: ['slug' => '[a-z0-9\-]+', 'id' => '\d+'])]
    public function show(Request $request, string $slug, int $id): Response
    {
        return $this->render('recette/show.html.twig', [
            'slug' => $slug,
            'id' => $id
        ]);
    }
}

