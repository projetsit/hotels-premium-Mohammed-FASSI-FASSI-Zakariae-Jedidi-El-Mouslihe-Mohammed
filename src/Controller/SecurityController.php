<?php
namespace App\Controller;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $auth): Response
    {
        if ($this->getUser()) return $this->redirectToRoute('app_dashboard');
        return $this->render('security/login.html.twig', ['last_username' => $auth->getLastUsername(), 'error' => $auth->getLastAuthenticationError()]);
    }
    #[Route('/logout', name: 'app_logout')]
    public function logout(): void {}
    #[Route('/register', name: 'app_register')]
    public function register(Request $req, UserPasswordHasherInterface $hasher, EntityManagerInterface $em): Response
    {
        if ($this->getUser()) return $this->redirectToRoute('app_dashboard');
        $error = null;
        if ($req->isMethod('POST')) {
            try {
                $user = new User();
                $user->setEmail($req->request->get('email'));
                $user->setFirstName($req->request->get('firstName'));
                $user->setLastName($req->request->get('lastName'));
                $user->setRoles(['ROLE_USER']);
                $user->setPassword($hasher->hashPassword($user, $req->request->get('password')));
                $em->persist($user);
                $em->flush();
                $this->addFlash('success', 'Compte cree');
                return $this->redirectToRoute('app_login');
            } catch (\Exception $e) { $error = 'Erreur'; }
        }
        return $this->render('security/register.html.twig', ['error' => $error]);
    }
}
