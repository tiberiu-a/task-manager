<?php

namespace Tests\Service;

use App\Exception\InvalidCredentialsException;
use App\Repository\UserRepository;
use App\Service\UserService;
use App\Validation\StringValidator;
use InvalidArgumentException;
use Override;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;


class UserServiceTest extends TestCase
{
    private UserRepository&Stub $repository;
    private UserService $service;
    private StringValidator $string_validator;

    #[Override]
    protected function setUp(): void
    {
        $this->repository = $this->createStub(UserRepository::class);
        $this->string_validator = new StringValidator();
        $this->service = new UserService($this->repository, $this->string_validator);
    }

    public function testCreateUserHashesThePassword(): void
    {
        $repository = $this->createMock(UserRepository::class);
        $service = new UserService($repository, $this->string_validator);

        $data = [
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'Testul123',
        ];

        $repository->expects($this->once())
            ->method('create')
            ->with($this->callback(
                function (array $args) use ($data): bool {
                    return password_verify($data['password'], $args['password']);
                }
            ));

        $service->createUser($data);
    }

    public static function invalidDataType(): array
        {
            return [
                "integer" => [5],
                "float" => [4.5],
                "bool" => [true],
                "array" => [array()]
            ];
        }

    #[DataProvider('invalidDataType')]
    public function testCreateUserRejectsNameOfOtherTypeThanString(mixed $data): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The name field needs to be of type string");

        $this->service->createUser(
            [
                'name' => $data,
                'email' => 'test@test.com',
                'password' => 'Testul123',
            ]
        );
    }

    public function testCreateUserRejectsNullName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The name field is required");

        $this->service->createUser(
            [
                'name' => null,
                'email' => 'test@test.com',
                'password' => 'Testul123',
            ]
        );
    }

    public function testCreateUserRejectNameLongerThanMaxLength(): void
    {
        $max_length = 255;
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The name field can't be longer than $max_length chars");

        $this->service->createUser(
            [
                'name' => str_repeat('ș', $max_length + 1),
                'email' => 'test@test.com',
                'password' => 'Testul123',
            ]
        );
    }

    public function testCreateUserRejectsEmptyName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The name field is required");

        $this->service->createUser(
            [
                'name' => '',
                'email' => 'test@test.com',
                'password' => 'Testul123',
            ]
        );
    }

    public function testCreateUserRejectsMissingName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The name field is required");

        $this->service->createUser(
            [
                'email' => 'test@test.com',
                'password' => 'Testul123',
            ]
        );
    }

    public function testCreateUserRejectsEmptyEmail(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The email field is required");

        $this->service->createUser(
            [
                'name' => 'Test',
                'password' => 'Testul123',
            ]
        );
    }

    public function testCreateUserRejectsInvalidEmail(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Invalid email format");

        $this->service->createUser(
            [
                'name' => 'Test',
                'email' => 'Test email',
                'password' => 'Testul123',
            ]
        );
    }

    public function testCreateUserRejectsEmptyPassword(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The password field is required");

        $this->service->createUser(
            [
                'name' => 'Test',
                'email' => 'test@test.com',
            ]
        );
    }

    #[DataProvider('invalidDataType')]
    public function testCreateUserRejectsPasswordOfOtherTypeThanString(mixed $data): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The password field needs to be of type string");

        $this->service->createUser(
            [
                'name' => 'Test',
                'email' => 'test@test.com',
                'password' => $data
            ]
        );
    }
    
    public function testCreateUserRejectPasswordLongerThanMaxLength(): void
    {
        $max_length = 40;
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The password field can't be longer than $max_length chars");

        $this->service->createUser(
            [
                'name' => 'Test',
                'email' => 'validEmail@test.com',
                'password' => str_repeat('ș', $max_length + 1),
            ]
        );
    }

    public function testCreateUserRejectPasswordShorterThanMinLength(): void
    {
        $min_length = 8;
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The password field can't be shorter than $min_length chars");

        $this->service->createUser(
            [
                'name' => 'Test',
                'email' => 'validEmail@test.com',
                'password' => str_repeat('ș', $min_length - 1),
            ]
        );
    }

    public function testCreateUserRejectsInvalidBirthday(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Your age can't be bigger than 120 years");

        $this->service->createUser(
            [
                'name' => 'Test',
                'email' => 'test@test.com',
                'password' => '123456789',
                'birthday' => '1900-01-01'
            ]
        );
    }

    public function testCreateUserRejectsDayOrMonthOutOfRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The day or month is out of range");

        $this->service->createUser(
            [
                'name' => 'Test',
                'email' => 'test@test.com',
                'password' => '123456789',
                'birthday' => '2026-01-45'
            ]
        );
    }

    #[DataProvider('invalidDataType')]
    public function testCreateUserRejectsBirthdayOfOtherTypeThanString(mixed $date): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The birthday needs to be of type string");

        $this->service->createUser(
            [
                'name' => 'Test',
                'email' => 'test@test.com',
                'password' => 'password1234',
                'birthday' => $date
            ]
        );
    }

    public function testCreateUserRejectsInvalidDateFormat(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The date needs to have this format Y-m-d (ex. 2000-01-30)");

        $this->service->createUser(
            [
                'name' => 'Test',
                'email' => 'test@test.com',
                'password' => '123456789',
                'birthday' => 'hello'
            ]
        );
    }

    public function testCreateUserRejectsBirthdayStringZero(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The date needs to have this format Y-m-d (ex. 2000-01-30)");

        $this->service->createUser(
            [
                'name' => 'Test',
                'email' => 'test@test.com',
                'password' => '123456789',
                'birthday' => '0'
            ]
        );
    }

    public function testCreateUserSavesEmptyBirthdayAsNull(): void
    {
        $repository = $this->createMock(UserRepository::class);
        $service = new UserService($repository, $this->string_validator);

        $data = [
            'name' => 'Test',
            'email' => 'test@test.com',
            'password' => 'Testul123',
            'birthday' => ''
        ];

        $repository->expects($this->once())
            ->method('create')
            ->with($this->callback(
                function (array $args): bool {
                    return $args['birthday'] === null;
                }
            ));

        $service->createUser($data);
    }

    public function testLoginUserRejectsEmptyEmail(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The email field is required");

        $this->service->loginUser(
            [
                'password' => 'Testul123',
            ]
        );
    }

    public function testLoginUserRejectEmptyPassword(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The password field is required");

        $this->service->loginUser(
            [
                'email' => 'test@test.com',
            ]
        );
    }

    #[DataProvider('invalidDataType')]
    public function testLoginUserRejectsPasswordOfOtherTypeThanString(mixed $data): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The password field needs to be of type string");

        $this->service->loginUser(
            [
                'email' => 'test@test.com',
                'password' => $data
            ]
        );
    }

    public function testLoginUserRejectsNullPassword(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("The password field is required");

        $this->service->loginUser(
            [
                'email' => 'test@test.com',
                'password' => null
            ]
        );
    }    

    public function testLoginUserRejectInvalidEmail(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Invalid email format");

        $this->service->loginUser(
            [
                'email' => 'test email',
                'password' => '123456789',
            ]
        );
    }

    public function testLoginUserRejectUnregisteredUser(): void
    {
        $repository = $this->createStub(UserRepository::class);
        $repository->method('findByEmail')->willReturn(null);

        $service = new UserService($repository, $this->string_validator);

        $this->expectException(InvalidCredentialsException::class);
        $this->expectExceptionMessage("Invalid email address or incorrect password");
        $service->loginUser(
            [
                'email' => 'nobody@test.com',
                'password' => '123456789',
            ]
        );
    }

    public function testLoginUserRejectWrongPassword(): void
    {
        $hash_pass = password_hash('correctPassword', PASSWORD_DEFAULT);
        $repository = $this->createStub(UserRepository::class);
        $repository->method('findByEmail')->willReturn(
            [
                'email' => 'validEmail@test.com',
                'password' => $hash_pass,
            ]
        );

        $service = new UserService($repository, $this->string_validator);

        $this->expectException(InvalidCredentialsException::class);
        $this->expectExceptionMessage("Invalid email address or incorrect password");
        $service->loginUser(
            [
                'email' => 'validEmail@test.com',
                'password' => 'wrongPassword',
            ]
        );
    }

    public function testLoginUserAcceptsCorrectCredentials(): void
    {
        $hash_pass = password_hash('correctPassword', PASSWORD_DEFAULT);
        $repository = $this->createStub(UserRepository::class);
        $repository->method('findByEmail')->willReturn(
            [
                'id' => 10,
                'email' => 'validEmail@test.com',
                'password' => $hash_pass,
            ]
        );

        $service = new UserService($repository, $this->string_validator);

        $user_id = $service->loginUser(
            [                
                'email' => 'validEmail@test.com',
                'password' => 'correctPassword',
            ]
        );

        $this->assertSame(10,$user_id);
    }
}
