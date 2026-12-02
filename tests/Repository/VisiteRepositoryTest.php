<?php

namespace App\Tests\Repository;

use App\Entity\Visite;
use App\Repository\VisiteRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class VisiteRepositoryTest extends KernelTestCase
{
    public function recupRepository(): VisiteRepository
    {
        self::bootKernel();
        $repository = self::getContainer()->get(VisiteRepository::class);
        return $repository;
    }

    public function newVisite(): Visite
    {
        $visite = (new Visite())
            ->setVille("New York")
            ->setPays("USA")
            ->setDatecreation(new \DateTime("now"));
        return $visite;
    }

    public function testNbVisites(): void
    {
        $repository = $this->recupRepository();
        $nbVisites = $repository->count([]);
        $this->assertEquals(98, $nbVisites);
    }

    public function testAddVisite(): void
    {
        $repository = $this->recupRepository();
        $visite = $this->newVisite();
        $nbVisites = $repository->count([]);
        $repository->add($visite, true);
        $this->assertEquals($nbVisites + 1, $repository->count([]), "erreur lors de l'ajout");
    }

    public function testRemoveVisite(): void
    {
        $repository = $this->recupRepository();
        $visite = $this->newVisite();
        $repository->add($visite, true);
        $nbVisites = $repository->count([]);
        $repository->remove($visite, true);
        $this->assertEquals($nbVisites - 1, $repository->count([]), "erreur lors de la suppression");
    }

  public function testFindByEqualValue(): void
    {
        $repository = $this->recupRepository();
        $visite = (new Visite())
            ->setVille("VilleTestUnique")
            ->setPays("USA")
            ->setDatecreation(new \DateTime("2020-01-01"));
        $repository->add($visite, true);
        $visites = $repository->findByEqualValue("ville", "VilleTestUnique");
        $nbVisites = count($visites);
        $this->assertEquals(1, $nbVisites);
        $this->assertEquals("VilleTestUnique", $visites[0]->getVille());
    }
}