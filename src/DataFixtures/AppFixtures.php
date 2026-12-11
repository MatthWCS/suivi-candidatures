<?php

namespace App\DataFixtures;

use App\Entity\Candidature;
use App\Entity\Contact;
use App\Entity\Entreprise;
use App\Enum\StatutCandidature;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $donnees = [
            ['Pixel Lyon', 'Lyon'], ['CodeNord', 'Lille'], 
            ['WebOcéan', 'Nantes'], ['DataSud', 'Marseille'], 
            ['Alsace Digital', 'Strasbourg'], ['Agence Garonne', 'Toulouse'],
            ['Studio Loire', 'Tours'], ['NetAlpes', 'Grenoble'], 
            ['Breizh Dev', 'Rennes'], ['Capitale Tech', 'Paris'],
        ];

        $postes = ['Développeur PHP junior', 'Développeur Symfony', 'Développeur full-stack', 'Développeur back-end'];

        $statuts = StatutCandidature::cases();

        $entreprises = [];
        foreach ($donnees as [$nom, $ville]) {
            $entreprise = (new Entreprise())
                ->setNom($nom)
                ->setVille($ville)
                ->setSiteWeb('https://'.strtolower(str_replace(' ', '-', $nom)).'.example');

            $manager->persist($entreprise);
            $entreprises[] = $entreprise;
                
            $contact = (new Contact())
                ->setNom('Recrutement '.$nom)
                ->setRole('RH')
                ->setEntreprise($entreprise);
            $manager->persist($contact);
        }

        for ($i = 0; $i < 30; $i++) {
            $dateEnvoi = new \DateTimeImmutable(sprintf('-%d days', random_int(1, 60)));
            $candidature = (new Candidature())
                ->setPoste($postes[array_rand($postes)])
                ->setEntreprise($entreprises[array_rand($entreprises)])
                ->setDateEnvoi($dateEnvoi)
                ->setStatut($statuts[array_rand($statuts)])
                ->setDateRelance($dateEnvoi->modify('+10 days'));
            $manager->persist($candidature);
        }

        $manager->flush();
    }
}
