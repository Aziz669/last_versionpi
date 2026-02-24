<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Etats;
use App\Entity\Poste;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setEmail('admin@salle-sport.com');
        $admin->setPassword(password_hash('admin123', PASSWORD_DEFAULT));
        $admin->setRole('admin');
        $admin->setNom('Admin');
        $admin->setPrenom('Super');
        $manager->persist($admin);

        $coach = new User();
        $coach->setEmail('coach@salle-sport.com');
        $coach->setPassword(password_hash('coach123', PASSWORD_DEFAULT));
        $coach->setRole('coach');
        $coach->setNom('Martin');
        $coach->setPrenom('Jean');
        $manager->persist($coach);

        $membre = new User();
        $membre->setEmail('membre@salle-sport.com');
        $membre->setPassword(password_hash('membre123', PASSWORD_DEFAULT));
        $membre->setRole('membre');
        $membre->setNom('Dupont');
        $membre->setPrenom('Marie');
        $manager->persist($membre);

        $poste1 = new Poste();
        $poste1->setTitrePoste('Offre spéciale -20% abonnement');
        $poste1->setContenu('Profitez de notre offre exclusive : -20% sur tous les abonnements annuels. Valable jusqu\'à la fin du mois. Venez nous rendre visite !');
        $poste1->setDatePublication(new \DateTime());
        $poste1->setStatut(Etats::ACTIF);
        $poste1->setCategorie(Categorie::OFFRE);
        $poste1->setAuteur($admin);
        $manager->persist($poste1);

        $poste2 = new Poste();
        $poste2->setTitrePoste('Nouveau programme musculation');
        $poste2->setContenu('Découvrez notre nouveau programme de musculation adapté à tous les niveaux. Séances les lundis, mercredis et vendredis à 18h.');
        $poste2->setDatePublication(new \DateTime());
        $poste2->setStatut(Etats::ACTIF);
        $poste2->setCategorie(Categorie::PROGRAMME);
        $poste2->setAuteur($coach);
        $manager->persist($poste2);

        $manager->flush();
    }
}
