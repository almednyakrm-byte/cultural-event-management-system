<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use App\Auth\UserRepository;
use App\Auth\UserRepositoryInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;

class TestAuth extends TestCase
{
    private $auth;
    private $userRepository;

    protected function setUp(): void
    {
        $this->userRepository = $this->createMock(UserRepositoryInterface::class);
        $this->auth = new Auth($this->userRepository);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';
        $expectedUser = new User($username, $password);

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn($expectedUser);

        $this->userRepository->expects($this->once())
            ->method('verifyPassword')
            ->with($expectedUser, $password)
            ->willReturn(true);

        $this->auth->login($username, $password);

        $this->assertTrue($this->auth->isLoggedIn());
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->auth->login($username, $password);

        $this->assertFalse($this->auth->isLoggedIn());
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';
        $expectedUser = new User($username, $password);

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(null);

        $this->userRepository->expects($this->once())
            ->method('createUser')
            ->with($expectedUser)
            ->willReturn($expectedUser);

        $this->auth->register($username, $password);

        $this->assertTrue($this->auth->isLoggedIn());
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->userRepository->expects($this->once())
            ->method('getUserByUsername')
            ->with($username)
            ->willReturn(new User($username, $password));

        $this->auth->register($username, $password);

        $this->assertFalse($this->auth->isLoggedIn());
    }
}


This test file includes four test methods:

- `testLoginSuccess`: Tests that a user can log in successfully.
- `testLoginFailure`: Tests that a user cannot log in with incorrect credentials.
- `testRegisterSuccess`: Tests that a user can register successfully.
- `testRegisterFailure`: Tests that a user cannot register with an existing username.

Each test method uses the `createMock` method to create a mock object for the `UserRepositoryInterface` class, and then sets up expectations for the methods that will be called on the mock object. The `login` and `register` methods of the `Auth` class are then called, and the results are asserted using the `assertTrue` and `assertFalse` methods.