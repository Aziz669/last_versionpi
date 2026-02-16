<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\InscriptionType;
use App\Form\LoginType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class SecurityController extends AbstractController
{
    #[Route('/connexion', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(
        Request $request,
        UserRepository $userRepository,
        SessionInterface $session
    ): Response {
        if ($session->has('user')) {
            return $this->redirectToRoute('app_poste_index');
        }

        $form = $this->createForm(LoginType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
            $password = $data['password'] ?? '';

            if ($email === '') {
                $this->addFlash('error', "L'email est obligatoire.");
                return $this->render('security/login.html.twig', ['form' => $form->createView()]);
            }
            if (!is_string($password) || $password === '') {
                $this->addFlash('error', "Le mot de passe est obligatoire.");
                return $this->render('security/login.html.twig', ['form' => $form->createView()]);
            }

            $user = $userRepository->findOneByEmail($email);

            if (!$user) {
                $this->addFlash('error', 'Email ou mot de passe incorrect.');
                return $this->redirectToRoute('app_login');
            }

            $passwordOk = false;
            $hash = $user->getPassword();
            if ($hash && (str_starts_with($hash, '$2y$') || str_starts_with($hash, '$2a$') || str_starts_with($hash, '$argon2'))) {
                $passwordOk = password_verify($password, $hash);
            } else {
                $passwordOk = ($hash === $password);
            }

            if (!$passwordOk) {
                $this->addFlash('error', 'Email ou mot de passe incorrect.');
                return $this->redirectToRoute('app_login');
            }

            $session->set('user', [
                'id' => $user->getId(),
                'role' => $user->getRole(),
                'email' => $user->getEmail(),
            ]);

            $this->addFlash('success', 'Vous êtes connecté.');
            return $this->redirectToRoute('app_poste_index');
        }

        return $this->render('security/login.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/deconnexion', name: 'app_logout', methods: ['GET', 'POST'])]
    public function logout(SessionInterface $session): Response
    {
        $session->clear();
        $this->addFlash('success', 'Vous êtes déconnecté.');
        return $this->redirectToRoute('app_poste_index');
    }

    #[Route('/inscription', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserRepository $userRepository
    ): Response {
        $user = new User();
        $form = $this->createForm(InscriptionType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = is_string($user->getEmail()) ? trim($user->getEmail()) : '';
            if ($email === '') {
                $this->addFlash('error', "L'email est obligatoire.");
                return $this->render('security/register.html.twig', ['form' => $form->createView()]);
            }

            $existing = $userRepository->findOneByEmail($email);
            if ($existing) {
                $this->addFlash('error', 'Cet email est déjà utilisé.');
                return $this->render('security/register.html.twig', ['form' => $form->createView()]);
            }

            $plainPassword = $form->get('password')->getData();
            if (\is_string($plainPassword) && $plainPassword !== '') {
                $user->setPassword(password_hash($plainPassword, PASSWORD_DEFAULT));
            }
            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Compte créé. Vous pouvez vous connecter.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/register.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
