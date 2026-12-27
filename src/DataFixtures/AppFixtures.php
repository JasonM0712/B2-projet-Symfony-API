<?php

namespace App\DataFixtures;

use App\Entity\Editeur;
use App\Entity\Game;
use App\Entity\Promotion;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Les éditeurs
        $nintendo = new Editeur();
        $nintendo->setNom('Nintendo');
        $nintendo->setNombreEmploye(7000);
        $manager->persist($nintendo);

        $ubisoft = new Editeur();
        $ubisoft->setNom('Ubisoft');
        $ubisoft->setNombreEmploye(18000);
        $manager->persist($ubisoft);

        // Une promotion de 20 %
        $promo = new Promotion();
        $promo->setPromotion(20);
        $manager->persist($promo);

        // Les jeux
        $zelda = new Game();
        $zelda->setNom('Zelda Breath of the Wild');
        $zelda->setPrix('59.99');
        $zelda->setDateDeSortie(new \DateTime('2017-03-03'));
        $zelda->setEditeur($nintendo);
        $zelda->setPromotion($promo);
        $manager->persist($zelda);

        $mario = new Game();
        $mario->setNom('Super Mario Odyssey');
        $mario->setPrix('49.99');
        $mario->setDateDeSortie(new \DateTime('2017-10-27'));
        $mario->setEditeur($nintendo);
        $manager->persist($mario);

        $rayman = new Game();
        $rayman->setNom('Rayman Legends');
        $rayman->setPrix('19.99');
        $rayman->setDateDeSortie(new \DateTime('2013-08-29'));
        $rayman->setEditeur($ubisoft);
        $rayman->setPromotion($promo);
        $manager->persist($rayman);

        $manager->flush();
    }
}
