<?php

namespace Tests\Validation;

use App\Validation\StringValidator;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StringValidatorTest extends TestCase
{
    private StringValidator $string_validator;

    protected function setUp(): void
    {
        $this->string_validator = new StringValidator();
    }

    public function testRejectsStringLongerThanMaxLength(): void
    {
        $max_length = 5;
        $data = str_repeat('ș', $max_length + 1);
        $message = "This is a message for test";

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        $this->string_validator->assertMaxLength($data, $max_length, $message);
    }

    public function testAcceptsStringEqualToMaxLength(): void
    {
        $max_length = 5;
        $data = str_repeat('ș', $max_length);
        $message = "This is a message for test";

        $this->expectNotToPerformAssertions();

        $this->string_validator->assertMaxLength($data, $max_length, $message);
    }

    public function testAcceptsStringShorterThanMaxLength(): void
    {
        $max_length = 5;
        $data = str_repeat('ș', $max_length - 1);
        $message = "This is a message for test";

        $this->expectNotToPerformAssertions();

        $this->string_validator->assertMaxLength($data, $max_length, $message);
    }

    public function testRejectsStringShorterThanMinLength(): void
    {
        $min_length = 5;
        $data = str_repeat('ș', $min_length - 1);
        $message = "This is a message for test";

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        $this->string_validator->assertMinLength($data, $min_length, $message);
    }

    public function testAcceptsStringEqualToMinLength(): void
    {
        $min_length = 5;
        $data = str_repeat('ș', $min_length);
        $message = "This is a message for test";

        $this->expectNotToPerformAssertions();

        $this->string_validator->assertMinLength($data, $min_length, $message);
    }

    public function testAcceptsStringLongerThanMinLength(): void
    {
        $min_length = 5;
        $data = str_repeat('ș', $min_length + 1);
        $message = "This is a message for test";

        $this->expectNotToPerformAssertions();

        $this->string_validator->assertMinLength($data, $min_length, $message);
    }

    public function testRejectsEmptyString(): void
    {
        $data = "";
        $message = "This is a message for test";

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        $this->string_validator->assertNotBlank($data, $message);
    }

    public function testRejectsStringJustWithSpaces(): void
    {
        $data = "               ";
        $message = "This is a message for test";

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        $this->string_validator->assertNotBlank($data, $message);
    }

    public function testAcceptsStringWithSpacesBeforeAndAfterChars(): void
    {
        $data = "   Test   ";
        $message = "This is a message for test";

        $this->expectNotToPerformAssertions();

        $this->string_validator->assertNotBlank($data, $message);
    }

    public function testAcceptsTheStringZero(): void
    {
        $data = "0";
        $message = "This is a message for test";

        $this->expectNotToPerformAssertions();

        $this->string_validator->assertNotBlank($data, $message);
    }

    public static function invalidDataType(): array
    {
        return [
            "integer" => [5],
            "float" => [4.5],
            "bool" => [true],
            "null" => [null],
            "array" => [array()]
        ];
    }

    #[DataProvider('invalidDataType')]
    public function testRejectsInvalidDataType(mixed $data): void
    {
        $message = "This is a message for test";

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($message);

        $this->string_validator->assertIsString($data, $message);
    }

    public function testAcceptsStringDataType(): void
    {
        $data = "Test";
        $message = "This is a message for test";

        $this->expectNotToPerformAssertions();

        $this->string_validator->assertIsString($data, $message);
    }
}
