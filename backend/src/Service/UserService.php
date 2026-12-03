<?php

namespace App\Service;

use App\Exception\InvalidCredentialsException;
use App\Repository\UserRepository;
use App\Validation\StringValidator;
use InvalidArgumentException;
use DateTime;

class UserService
{
    private UserRepository $user_repository;
    private StringValidator $string_validator;

    public function __construct(UserRepository $user_repository, StringValidator $string_validator)
    {
        $this->user_repository = $user_repository;
        $this->string_validator = $string_validator;
    }

    public function createUser(array $data): int
    {
        $this->assertHasName($data);

        $this->assertHasEmail($data);

        $this->assertValidEmail($data);

        $this->assertHasPassword($data);

        $this->assertValidLengthPassword($data);

        $this->assertBirthdayIsString($data);

        $birthday = $this->validateDate($data['birthday'] ?? null);

        $this->assertValidBirthday($birthday);

        $data['birthday'] = $birthday?->format('Y-m-d');

        $data['password'] = $this->hashPassword($data);

        return $this->user_repository->create($data);
    }

    public function loginUser(array $data): int
    {
        $this->assertHasEmail($data);

        $this->assertValidEmail($data);
        
        $this->assertHasPassword($data);

        $user = $this->verifyUserEmail($data);

        $this->verifyUserPassword($data['password'], $user['password']);

        return $user['id'];
    }

    private function verifyUserEmail(array $data): array 
    {
        $user = $this->user_repository->findByEmail($data['email']);

        if ($user === null) {
            throw new InvalidCredentialsException("Invalid email address or incorrect password");
        }

        return $user;
    }

    private function verifyUserPassword(string $plain_password, string $hashed_password): void
    {
        $isUserPassValid = password_verify($plain_password, $hashed_password);

        if ($isUserPassValid === false) {
            throw new InvalidCredentialsException("Invalid email address or incorrect password");
        }
    }

    private function assertHasName(array $data): void
    {
        if (!isset($data['name'])) {
            throw new InvalidArgumentException("The name field is required");
        }

        $name = $data['name'];
        $max_length = 255;

        $this->string_validator->assertIsString(
            $name, 
            "The name field needs to be of type string"
        );
        $this->string_validator->assertNotBlank(
            $name, 
            "The name field is required"
        );
        $this->string_validator->assertMaxLength(
            $name, 
            $max_length, 
            "The name field can't be longer than $max_length chars"
        );
    }

    private function assertHasEmail(array $data): void
    {
        if (empty($data['email'])) {
            throw new InvalidArgumentException("The email field is required");
        }
    }

    private function assertValidEmail(array $data): void
    {
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email format");
        }
    }

    private function assertHasPassword(array $data): void
    {
        if (!isset($data['password'])) {
            throw new InvalidArgumentException("The password field is required");
        }

        $password = $data['password'];
        
        $this->string_validator->assertIsString(
            $password, 
            "The password field needs to be of type string"
        );
    }

    private function assertValidLengthPassword(array $data): void
    {
        $password = $data['password'];
        $min_length = 8;
        $max_length = 40;

        $this->string_validator->assertMinLength(
            $password, 
            $min_length, 
            "The password field can't be shorter than $min_length chars"
        );
        $this->string_validator->assertMaxLength(
            $password, 
            $max_length, 
            "The password field can't be longer than $max_length chars"
        );
    }

    private function hashPassword(array $data): string
    {
        return password_hash($data['password'], PASSWORD_DEFAULT);
    }

    private function assertBirthdayIsString(array $data): void
    {
        if (!isset($data['birthday'])) {
            return;
        }
        
        $this->string_validator->assertIsString(
            $data['birthday'], 
            'The birthday needs to be of type string'
        );
    }

    private function validateDate(?string $date): ?DateTime
    {
        if ($date === null || trim($date) === "") {
            return null;
        }
        $obj_date = DateTime::createFromFormat('Y-m-d', $date);

        if (!$obj_date) {
            throw new InvalidArgumentException("The date needs to have this format Y-m-d (ex. 2000-01-30)");
        }

        if ($obj_date->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("The day or month is out of range");
        }

        return $obj_date;
    }

    private function assertValidBirthday(?DateTime $birthday): void
    {
        if ($birthday !== null) {
            $currentDate = new DateTime('now');
            $minDate = new DateTime('-120 years');
            if ($birthday > $currentDate || $birthday < $minDate) {
                throw new InvalidArgumentException("Your age can't be bigger than 120 years");
            }
        }
    }    
}
