<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\RouterInterface;
use App\Controller\MaliyaController;
use App\Repository\MaliyaRepository;
use App\Entity\Maliya;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;

class TestMaliya extends WebTestCase
{
    private $client;
    private $router;
    private $maliyaController;
    private $maliyaRepository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->router = static::getContainer()->get(RouterInterface::class);
        $this->maliyaRepository = $this->createMock(MaliyaRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->maliyaController = new MaliyaController($this->maliyaRepository, $this->entityManager);
    }

    public function testGetAllMaliyas(): void
    {
        $this->maliyaRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                new Maliya('1', 'ماليات'),
                new Maliya('2', 'ماليات'),
            ]);

        $request = Request::create('/maliyas', 'GET');
        $response = $this->maliyaController->getAllMaliyas($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetMaliya(): void
    {
        $maliya = new Maliya('1', 'ماليات');
        $this->maliyaRepository->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn($maliya);

        $request = Request::create('/maliyas/1', 'GET');
        $response = $this->maliyaController->getMaliya($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateMaliya(): void
    {
        $maliya = new Maliya('1', 'ماليات');
        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($maliya);
        $this->entityManager->expects($this->once())
            ->method('flush');

        $request = Request::create('/maliyas', 'POST', [], [], [], json_encode(['name' => 'ماليات']));
        $response = $this->maliyaController->createMaliya($request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateMaliya(): void
    {
        $maliya = new Maliya('1', 'ماليات');
        $this->maliyaRepository->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn($maliya);
        $this->entityManager->expects($this->once())
            ->method('flush');

        $request = Request::create('/maliyas/1', 'PUT', [], [], [], json_encode(['name' => 'ماليات']));
        $response = $this->maliyaController->updateMaliya($request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteMaliya(): void
    {
        $maliya = new Maliya('1', 'ماليات');
        $this->maliyaRepository->expects($this->once())
            ->method('find')
            ->with('1')
            ->willReturn($maliya);
        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($maliya);
        $this->entityManager->expects($this->once())
            ->method('flush');

        $request = Request::create('/maliyas/1', 'DELETE');
        $response = $this->maliyaController->deleteMaliya($request);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the following scenarios:

1.  **GET /maliyas**: Tests the `getAllMaliyas` method to retrieve a list of all `Maliya` entities.
2.  **GET /maliyas/{id}**: Tests the `getMaliya` method to retrieve a specific `Maliya` entity by its ID.
3.  **POST /maliyas**: Tests the `createMaliya` method to create a new `Maliya` entity.
4.  **PUT /maliyas/{id}**: Tests the `updateMaliya` method to update an existing `Maliya` entity.
5.  **DELETE /maliyas/{id}**: Tests the `deleteMaliya` method to delete a `Maliya` entity.

Each test method uses the `createMock` method to create mock objects for the `MaliyaRepository` and `EntityManagerInterface` classes. These mock objects are then used to simulate the behavior of the real objects in the test methods.

The test methods also use the `Request` and `Response` classes from the Symfony framework to create HTTP requests and verify the responses.

Note that this is just an example test file, and you may need to modify it to fit the specific requirements of your application.