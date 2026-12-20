<?php

namespace App\Tests\Controller;

use App\Entity\Game;
use App\Repository\GameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class GameControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;
    /** @var EntityRepository<Game> $gameRepository */
    private EntityRepository $gameRepository;
    private string $path = '/game/';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
        $this->gameRepository = $this->manager->getRepository(Game::class);

        foreach ($this->gameRepository->findAll() as $object) {
            $this->manager->remove($object);
        }

        $this->manager->flush();
    }

    public function testIndex(): void
    {
        $this->client->followRedirects();
        $crawler = $this->client->request('GET', $this->path);

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Game index');

        // Use the $crawler to perform additional assertions e.g.
        // self::assertSame('Some text on the page', $crawler->filter('.p')->first()->text());
    }

    public function testNew(): void
    {
        $this->client->request('GET', sprintf('%snew', $this->path));

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Save', [
            'game[title]' => 'Testing',
            'game[developer]' => 'Testing',
            'game[description]' => 'Testing',
            'game[releaseYear]' => 'Testing',
            'game[price]' => 'Testing',
            'game[cover]' => 'Testing',
            'game[genre]' => 'Testing',
            'game[platforms]' => 'Testing',
        ]);

        self::assertResponseRedirects('/game');

        self::assertSame(1, $this->gameRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }

    public function testShow(): void
    {
        $fixture = new Game();
        $fixture->setTitle('My Title');
        $fixture->setDeveloper('My Title');
        $fixture->setDescription('My Title');
        $fixture->setReleaseYear('My Title');
        $fixture->setPrice('My Title');
        $fixture->setCover('My Title');
        $fixture->setGenre('My Title');
        $fixture->setPlatforms('My Title');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));

        self::assertResponseStatusCodeSame(200);
        self::assertPageTitleContains('Game');

        // Use assertions to check that the properties are properly displayed.
        $this->markTestIncomplete('This test was generated');
    }

    public function testEdit(): void
    {
        $fixture = new Game();
        $fixture->setTitle('Value');
        $fixture->setDeveloper('Value');
        $fixture->setDescription('Value');
        $fixture->setReleaseYear('Value');
        $fixture->setPrice('Value');
        $fixture->setCover('Value');
        $fixture->setGenre('Value');
        $fixture->setPlatforms('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s/edit', $this->path, $fixture->getId()));

        $this->client->submitForm('Update', [
            'game[title]' => 'Something New',
            'game[developer]' => 'Something New',
            'game[description]' => 'Something New',
            'game[releaseYear]' => 'Something New',
            'game[price]' => 'Something New',
            'game[cover]' => 'Something New',
            'game[genre]' => 'Something New',
            'game[platforms]' => 'Something New',
        ]);

        self::assertResponseRedirects('/game');

        $fixture = $this->gameRepository->findAll();

        self::assertSame('Something New', $fixture[0]->getTitle());
        self::assertSame('Something New', $fixture[0]->getDeveloper());
        self::assertSame('Something New', $fixture[0]->getDescription());
        self::assertSame('Something New', $fixture[0]->getReleaseYear());
        self::assertSame('Something New', $fixture[0]->getPrice());
        self::assertSame('Something New', $fixture[0]->getCover());
        self::assertSame('Something New', $fixture[0]->getGenre());
        self::assertSame('Something New', $fixture[0]->getPlatforms());

        $this->markTestIncomplete('This test was generated');
    }

    public function testRemove(): void
    {
        $fixture = new Game();
        $fixture->setTitle('Value');
        $fixture->setDeveloper('Value');
        $fixture->setDescription('Value');
        $fixture->setReleaseYear('Value');
        $fixture->setPrice('Value');
        $fixture->setCover('Value');
        $fixture->setGenre('Value');
        $fixture->setPlatforms('Value');

        $this->manager->persist($fixture);
        $this->manager->flush();

        $this->client->request('GET', sprintf('%s%s', $this->path, $fixture->getId()));
        $this->client->submitForm('Delete');

        self::assertResponseRedirects('/game');
        self::assertSame(0, $this->gameRepository->count([]));

        $this->markTestIncomplete('This test was generated');
    }
}
