<?php
namespace App\Controller;

use Psr\Log\LoggerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class BlogController extends AbstractController
{
   #[Route('/blog/{name}', name: 'blog_list',)]
    public function list(String $name,  LoggerInterface $logger): Response
    {

      $logger->info("hello");
    
      return $this->render('base.html.twig', [
         'name'=> $name
       ]);
    }

     #[Route('/hello', name: 'hello',)]
    public function hello(): Response
    {
     

       return new Response("Hel");
    }
}