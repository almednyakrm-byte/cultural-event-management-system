<?php

namespace App\Tests\Controller;

use App\Controller\ParticipansController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class TestParticipansController extends TestCase
{
    private $controller;
    private $router;
    private $tokenStorage;
    private $pdo;

    protected function setUp(): void
    {
        $this->router = $this->createMock(RouterInterface::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);
        $this->pdo = $this->createMock(\PDO::class);
        $this->controller = new ParticipansController($this->router, $this->tokenStorage, $this->pdo);
    }

    public function testGetParticipans()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM participans')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $response = $this->controller->getParticipans($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testPostParticipans()
    {
        $data = ['name' => 'John Doe', 'email' => 'john@example.com'];
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO participans (name, email) VALUES (:name, :email)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['_method' => 'POST'], json_encode($data));
        $response = $this->controller->postParticipans($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutParticipans()
    {
        $data = ['name' => 'Jane Doe', 'email' => 'jane@example.com'];
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE participans SET name = :name, email = :email WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['_method' => 'PUT'], json_encode($data));
        $request->attributes->set('id', $id);
        $response = $this->controller->putParticipans($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteParticipans()
    {
        $id = 1;
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM participans WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['_method' => 'DELETE']);
        $request->attributes->set('id', $id);
        $response = $this->controller->deleteParticipans($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file covers the CRUD operations for the 'مشاركون' module. It uses mocked PDO statements to simulate database interactions. The tests verify that the controller returns the correct HTTP status codes for each operation.