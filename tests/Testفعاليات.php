<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use App\Entity\Fa3lyat;
use App\Repository\Fa3lyatRepository;
use App\Service\Fa3lyatService;
use PHPUnit\Framework\MockObject\MockObject;

class Testفعاليات extends TestCase
{
    private $pdoMock;
    private $routerMock;
    private $tokenStorageMock;
    private $fa3lyatService;
    private $fa3lyatRepository;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(\PDO::class);
        $this->routerMock = $this->createMock(RouterInterface::class);
        $this->tokenStorageMock = $this->createMock(TokenStorageInterface::class);
        $this->fa3lyatService = $this->createMock(Fa3lyatService::class);
        $this->fa3lyatRepository = $this->createMock(Fa3lyatRepository::class);
    }

    public function testGetFa3lyat(): void
    {
        $this->fa3lyatRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([new Fa3lyat()]);

        $this->fa3lyatService->expects($this->once())
            ->method('getFa3lyat')
            ->with($this->fa3lyatRepository)
            ->willReturn([new Fa3lyat()]);

        $request = new Request();
        $request->attributes->set('page', 1);
        $request->attributes->set('limit', 10);

        $response = $this->fa3lyatService->getFa3lyat($request, $this->fa3lyatRepository);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostFa3lyat(): void
    {
        $fa3lyat = new Fa3lyat();
        $fa3lyat->setName('Test Fa3lyat');

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO fa3lyats (name) VALUES (:name)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['name' => $fa3lyat->getName()]);

        $this->fa3lyatRepository->expects($this->once())
            ->method('save')
            ->with($fa3lyat)
            ->willReturn($fa3lyat);

        $this->fa3lyatService->expects($this->once())
            ->method('postFa3lyat')
            ->with($fa3lyat, $this->pdoMock)
            ->willReturn($fa3lyat);

        $request = new Request();
        $request->request->set('name', 'Test Fa3lyat');

        $response = $this->fa3lyatService->postFa3lyat($request, $this->pdoMock);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutFa3lyat(): void
    {
        $fa3lyat = new Fa3lyat();
        $fa3lyat->setId(1);
        $fa3lyat->setName('Test Fa3lyat');

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE fa3lyats SET name = :name WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['name' => $fa3lyat->getName(), 'id' => $fa3lyat->getId()]);

        $this->fa3lyatRepository->expects($this->once())
            ->method('find')
            ->with($fa3lyat->getId())
            ->willReturn($fa3lyat);

        $this->fa3lyatRepository->expects($this->once())
            ->method('save')
            ->with($fa3lyat)
            ->willReturn($fa3lyat);

        $this->fa3lyatService->expects($this->once())
            ->method('putFa3lyat')
            ->with($fa3lyat, $this->pdoMock)
            ->willReturn($fa3lyat);

        $request = new Request();
        $request->request->set('name', 'Test Fa3lyat');

        $response = $this->fa3lyatService->putFa3lyat($request, $fa3lyat, $this->pdoMock);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteFa3lyat(): void
    {
        $fa3lyat = new Fa3lyat();
        $fa3lyat->setId(1);

        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM fa3lyats WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['id' => $fa3lyat->getId()]);

        $this->fa3lyatRepository->expects($this->once())
            ->method('find')
            ->with($fa3lyat->getId())
            ->willReturn($fa3lyat);

        $this->fa3lyatRepository->expects($this->once())
            ->method('remove')
            ->with($fa3lyat)
            ->willReturn($fa3lyat);

        $this->fa3lyatService->expects($this->once())
            ->method('deleteFa3lyat')
            ->with($fa3lyat, $this->pdoMock)
            ->willReturn($fa3lyat);

        $response = $this->fa3lyatService->deleteFa3lyat($fa3lyat, $this->pdoMock);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}