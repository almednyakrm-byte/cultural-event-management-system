<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\RouterInterface;
use App\Controller\TicketsController;
use App\Repository\TicketsRepository;

class Testتذاكر extends TestCase
{
    private $controller;
    private $router;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->router = $this->createMock(RouterInterface::class);
        $this->repository = $this->createMock(TicketsRepository::class);
        $this->pdo = $this->createMock(\PDO::class);

        $this->controller = new TicketsController($this->repository, $this->router);
    }

    public function testGetTickets()
    {
        $expectedResponse = new JsonResponse(['tickets' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->controller->getTickets();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetTicket()
    {
        $expectedResponse = new JsonResponse(['ticket' => []]);
        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn([]);

        $response = $this->controller->getTicket(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreateTicket()
    {
        $expectedResponse = new JsonResponse(['ticket' => []]);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['title' => 'title', 'description' => 'description']);

        $request = new Request([], [], ['title' => 'title', 'description' => 'description']);
        $response = $this->controller->createTicket($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdateTicket()
    {
        $expectedResponse = new JsonResponse(['ticket' => []]);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => 1, 'title' => 'title', 'description' => 'description']);

        $request = new Request([], [], ['id' => 1, 'title' => 'title', 'description' => 'description']);
        $response = $this->controller->updateTicket($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteTicket()
    {
        $expectedResponse = new JsonResponse(['message' => 'Ticket deleted successfully']);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->willReturn($this->createMock(\PDOStatement::class));
        $this->pdo->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $response = $this->controller->deleteTicket(1);
        $this->assertEquals($expectedResponse, $response);
    }
}


This test file covers the following scenarios:

- `testGetTickets`: Tests the GET request for retrieving all tickets.
- `testGetTicket`: Tests the GET request for retrieving a single ticket.
- `testCreateTicket`: Tests the POST request for creating a new ticket.
- `testUpdateTicket`: Tests the PUT request for updating an existing ticket.
- `testDeleteTicket`: Tests the DELETE request for deleting a ticket.

Note that this is a basic example and you may need to modify it to fit your specific use case. Additionally, you will need to replace the mocked objects with actual instances of the classes they represent.