<?php
// src/Controller/RegistrationController.php

namespace App\Controller;

use App\Entity\Athlete;
use App\Entity\Coach;
use App\Form\AthleteRegistrationFormType;
use App\Form\CoachRegistrationFormType;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request, 
        UserPasswordHasherInterface $userPasswordHasher, 
        EntityManagerInterface $entityManager
    ): Response
    {
        // Step 1: Basic user info
        $form = $this->createForm(RegistrationFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $userType = $form->get('userType')->getData();
            $baseData = $form->getData();
            $plainPassword = $form->get('plainPassword')->getData();

            if ($userType === 'coach') {
                return $this->handleCoachRegistration($request, $baseData, $plainPassword, $userPasswordHasher, $entityManager);
            } else {
                return $this->handleAthleteRegistration($request, $baseData, $plainPassword, $userPasswordHasher, $entityManager);
            }
        }

        return $this->render('registration/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }

    private function handleCoachRegistration(
        Request $request,
        $baseData,
        string $plainPassword,
        UserPasswordHasherInterface $userPasswordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        $coach = new Coach();
        $coach->setNom($baseData->getNom());
        $coach->setPrenom($baseData->getPrenom());
        $coach->setEmail($baseData->getEmail());
        $coach->setStatus('active');

        // Encode the plain password
        $coach->setPassword(
            $userPasswordHasher->hashPassword(
                $coach,
                $plainPassword
            )
        );

        $form = $this->createForm(CoachRegistrationFormType::class, $coach);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($coach);
            $entityManager->flush();

            $this->addFlash('success', 'Inscription réussie! Bienvenue coach ' . $coach->getPrenom());

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/register_coach.html.twig', [
            'coachForm' => $form->createView(),
            'baseData' => $baseData,
        ]);
    }

    private function handleAthleteRegistration(
        Request $request,
        $baseData,
        string $plainPassword,
        UserPasswordHasherInterface $userPasswordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        $athlete = new Athlete();
        $athlete->setNom($baseData->getNom());
        $athlete->setPrenom($baseData->getPrenom());
        $athlete->setEmail($baseData->getEmail());
        $athlete->setStatus('active');

        // Encode the plain password
        $athlete->setPassword(
            $userPasswordHasher->hashPassword(
                $athlete,
                $plainPassword
            )
        );

        $form = $this->createForm(AthleteRegistrationFormType::class, $athlete);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($athlete);
            $entityManager->flush();

            $this->addFlash('success', 'Inscription réussie! Bienvenue athlète ' . $athlete->getPrenom());

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/register_athlete.html.twig', [
            'athleteForm' => $form->createView(),
            'baseData' => $baseData,
        ]);
    }
}