<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;


class EtudiantController extends AbstractController
{
    /**
     * @Route("/etudiant" , name="etudiant")
     */

    public function index(): Response
    {
        return new Response ("Bonjour mes etudiants ");
    }
    /**
     * @Route("/etudiant/{id}" , name="affichage_etudiant",requirements={
     *  "id"= "/d{2}"   })
     */

    public function affichageEtudiant($id): Response
    {
        return new Response ("Bonjour l'etudiant numéro ".$id);
    }
    /**
     * @Route("/etudiant/{name}" , name="name_etudiant")
     */

    public function voirName($name): Response
    {
        return $this->Render ('etudiant/etudiant.html.twig', ['name' => $name,]);
    }


}