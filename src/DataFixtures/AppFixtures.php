<?php

namespace App\DataFixtures;

use App\Entity\Cow;
use App\Entity\Farm;
use App\Entity\Veterinarian;
use DateTime;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $veterinarian1 = new Veterinarian();
        $veterinarian1->setName('João da Silva');
        $veterinarian1->setCrmv('CRMV-MG 24673');
        $manager->persist($veterinarian1);

        $veterinarian2 = new Veterinarian();
        $veterinarian2->setName('Maria Clara');
        $veterinarian2->setCrmv('CRMV-SP 00845');
        $manager->persist($veterinarian2);

        $veterinarian3 = new Veterinarian();
        $veterinarian3->setName('Luiz Gonçalves');
        $veterinarian3->setCrmv('CRMV-RJ 00414');
        $manager->persist($veterinarian3);

        $veterinarian4 = new Veterinarian();
        $veterinarian4->setName('Daniel Lima');
        $veterinarian4->setCrmv('CRMV-SP 01012');
        $manager->persist($veterinarian4);

        $veterinarian5 = new Veterinarian();
        $veterinarian5->setName('Elisa Fernandes');
        $veterinarian5->setCrmv('CRMV-SP 01345');
        $manager->persist($veterinarian5);

        $veterinarian6 = new Veterinarian();
        $veterinarian6->setName('Felipe Santos');
        $veterinarian6->setCrmv('CRMV-SP 01678');
        $manager->persist($veterinarian6);

        $veterinarian7 = new Veterinarian();
        $veterinarian7->setName('Gabriela Costa');
        $veterinarian7->setCrmv('CRMV-SP 01901');
        $manager->persist($veterinarian7);

        $veterinarian8 = new Veterinarian();
        $veterinarian8->setName('Henrique Oliveira');
        $veterinarian8->setCrmv('CRMV-SP 02234');
        $manager->persist($veterinarian8);

        $veterinarian9 = new Veterinarian();
        $veterinarian9->setName('Isabela Rocha');
        $veterinarian9->setCrmv('CRMV-SP 02567');
        $manager->persist($veterinarian9);

        $veterinarian10 = new Veterinarian();
        $veterinarian10->setName('João Pereira');
        $veterinarian10->setCrmv('CRMV-SP 02890');
        $manager->persist($veterinarian10);

        $veterinarian11 = new Veterinarian();
        $veterinarian11->setName('Alice Martins');
        $veterinarian11->setCrmv('CRMV-SP 00123');
        $manager->persist($veterinarian11);

        $veterinarian12 = new Veterinarian();
        $veterinarian12->setName('Bruno Souza');
        $veterinarian12->setCrmv('CRMV-SP 00456');
        $manager->persist($veterinarian12);

        $veterinarian13 = new Veterinarian();
        $veterinarian13->setName('Camila Ribeiro');
        $veterinarian13->setCrmv('CRMV-SP 00789');
        $manager->persist($veterinarian13);

        $farm1 = new Farm();
        $farm1->setName('Ouro Preto');
        $farm1->setSize(145);
        $farm1->setManager('Armando Júnior');
        $farm1->addVeterinarian($veterinarian1);
        $farm1->addVeterinarian($veterinarian2);
        $manager->persist($farm1);

        $farm2 = new Farm();
        $farm2->setName('Roncador');
        $farm2->setSize(324);
        $farm2->setManager('Jorge Pereira');
        $farm2->addVeterinarian($veterinarian2);
        $farm2->addVeterinarian($veterinarian3);
        $manager->persist($farm2);

        $farm3 = new Farm();
        $farm3->setName('Fazenda Primavera');
        $farm3->setSize(150);
        $farm3->setManager('Carlos Nogueira');
        $farm3->addVeterinarian($veterinarian1);
        $farm3->addVeterinarian($veterinarian2);
        $manager->persist($farm3);

        $farm4 = new Farm();
        $farm4->setName('Santa Luzia');
        $farm4->setSize(210);
        $farm4->setManager('Fernanda Alves');
        $farm4->addVeterinarian($veterinarian1);
        $farm4->addVeterinarian($veterinarian4);
        $manager->persist($farm4);

        $farm5 = new Farm();
        $farm5->setName('Boa Esperança');
        $farm5->setSize(185);
        $farm5->setManager('Ricardo Costa');
        $farm5->addVeterinarian($veterinarian5);
        $manager->persist($farm5);

        $farm6 = new Farm();
        $farm6->setName('Serra Dourada');
        $farm6->setSize(290);
        $farm6->setManager('Patrícia Moraes');
        $farm6->addVeterinarian($veterinarian3);
        $farm6->addVeterinarian($veterinarian6);
        $manager->persist($farm6);

        $farm7 = new Farm();
        $farm7->setName('Vale Verde');
        $farm7->setSize(410);
        $farm7->setManager('Eduardo Freitas');
        $farm7->addVeterinarian($veterinarian4);
        $farm7->addVeterinarian($veterinarian7);
        $manager->persist($farm7);

        $farm8 = new Farm();
        $farm8->setName('Água Clara');
        $farm8->setSize(135);
        $farm8->setManager('Beatriz Lemos');
        $farm8->addVeterinarian($veterinarian8);
        $farm8->addVeterinarian($veterinarian9);
        $manager->persist($farm8);

        $farm9 = new Farm();
        $farm9->setName('Campo Belo');
        $farm9->setSize(560);
        $farm9->setManager('Roberto Azevedo');
        $farm9->addVeterinarian($veterinarian1);
        $farm9->addVeterinarian($veterinarian10);
        $manager->persist($farm9);

        $farm10 = new Farm();
        $farm10->setName('Santa Rita');
        $farm10->setSize(260);
        $farm10->setManager('Juliana Rocha');
        $farm10->addVeterinarian($veterinarian5);
        $farm10->addVeterinarian($veterinarian7);
        $manager->persist($farm10);

        $farm11 = new Farm();
        $farm11->setName('Monte Alegre');
        $farm11->setSize(320);
        $farm11->setManager('Luís Carvalho');
        $farm11->addVeterinarian($veterinarian6);
        $farm11->addVeterinarian($veterinarian9);
        $manager->persist($farm11);

        $farm12 = new Farm();
        $farm12->setName('Estância Bela Vista');
        $farm12->setSize(450);
        $farm12->setManager('Mariana Borges');
        $farm12->addVeterinarian($veterinarian8);
        $farm12->addVeterinarian($veterinarian10);
        $manager->persist($farm12);

        $cow1 = new Cow();
        $cow1->setCode('BR120443859707');
        $cow1->setWeeklyMilkLiters(0.0);
        $cow1->setWeight(189.6);
        $cow1->setBirthDate(new DateTime('2024-10-10'));
        $cow1->setFarm($farm1);
        $cow1->setFeed(236);
        $manager->persist($cow1);

        $cow2 = new Cow();
        $cow2->setCode('BR629495919395');
        $cow2->setWeeklyMilkLiters(235.27);
        $cow2->setWeight(340.56);
        $cow2->setBirthDate(new DateTime('2022-09-04'));
        $cow2->setFarm($farm1);
        $cow2->setFeed(295);
        $manager->persist($cow2);

        $cow3 = new Cow();
        $cow3->setCode('BR961478335691');
        $cow3->setWeeklyMilkLiters(210.27);
        $cow3->setWeight(524.56);
        $cow3->setBirthDate(new DateTime('2020-01-22'));
        $cow3->setFarm($farm1);
        $cow3->setFeed(67);
        $manager->persist($cow3);

        $cow4 = new Cow();
        $cow4->setCode('BR120443859710');
        $cow4->setWeeklyMilkLiters(42.3);
        $cow4->setWeight(421.7);
        $cow4->setBirthDate(new DateTime('2022-05-12'));
        $cow4->setFarm($farm2);
        $cow4->setFeed(172);
        $manager->persist($cow4);

        $cow5 = new Cow();
        $cow5->setCode('BR120443859711');
        $cow5->setWeeklyMilkLiters(37.8);
        $cow5->setWeight(398.2);
        $cow5->setBirthDate(new DateTime('2023-03-08'));
        $cow5->setFarm($farm1);
        $cow5->setFeed(67);
        $manager->persist($cow5);

        $cow6 = new Cow();
        $cow6->setCode('BR120443859712');
        $cow6->setWeeklyMilkLiters(55.4);
        $cow6->setWeight(435.5);
        $cow6->setBirthDate(new DateTime('2021-11-21'));
        $cow6->setFarm($farm1);
        $cow6->setFeed(150);
        $manager->persist($cow6);

        $cow7 = new Cow();
        $cow7->setCode('BR120443859713');
        $cow7->setWeeklyMilkLiters(29.6);
        $cow7->setWeight(376.0);
        $cow7->setBirthDate(new DateTime('2022-09-17'));
        $cow7->setFarm($farm1);
        $cow7->setFeed(103);
        $manager->persist($cow7);

        $cow8 = new Cow();
        $cow8->setCode('BR120443859714');
        $cow8->setWeeklyMilkLiters(48.1);
        $cow8->setWeight(410.3);
        $cow8->setBirthDate(new DateTime('2023-01-14'));
        $cow8->setFarm($farm1);
        $cow8->setFeed(343);
        $manager->persist($cow8);

        $cow9 = new Cow();
        $cow9->setCode('BR120443859715');
        $cow9->setWeeklyMilkLiters(35.9);
        $cow9->setWeight(389.7);
        $cow9->setBirthDate(new DateTime('2022-12-05'));
        $cow9->setFarm($farm1);
        $cow9->setFeed(70);
        $manager->persist($cow9);

        $cow10 = new Cow();
        $cow10->setCode('BR120443859716');
        $cow10->setWeeklyMilkLiters(50.7);
        $cow10->setWeight(442.2);
        $cow10->setBirthDate(new DateTime('2021-07-23'));
        $cow10->setFarm($farm1);
        $cow10->setFeed(503);
        $manager->persist($cow10);

        $cow11 = new Cow();
        $cow11->setCode('BR120443859717');
        $cow11->setWeeklyMilkLiters(46.2);
        $cow11->setWeight(428.4);
        $cow11->setBirthDate(new DateTime('2023-04-02'));
        $cow11->setFarm($farm1);
        $cow11->setFeed(103);
        $manager->persist($cow11);

        $cow12 = new Cow();
        $cow12->setCode('BR120443859718');
        $cow12->setWeeklyMilkLiters(33.5);
        $cow12->setWeight(394.9);
        $cow12->setBirthDate(new DateTime('2022-10-29'));
        $cow12->setFarm($farm1);
        $cow12->setFeed(456.6);
        $manager->persist($cow12);

        $cow13 = new Cow();
        $cow13->setCode('BR120443859719');
        $cow13->setWeeklyMilkLiters(39.8);
        $cow13->setWeight(401.6);
        $cow13->setBirthDate(new DateTime('2021-09-05'));
        $cow13->setFarm($farm1);
        $cow13->setFeed(213.34);
        $manager->persist($cow13);

        $manager->flush();
    }
}
