<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class IndexController extends AbstractController
{
    #[Route('/{name}')]
    public function home($name = 'World')
    {
        $articles = ['Article1', 'Article 2', 'Article 3'];
        return $this->render('articles/index.html.twig', ['articles' => $articles]);
    }
}