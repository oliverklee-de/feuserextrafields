<?php

declare(strict_types=1);

namespace OliverKlee\FeUserExtraFields\Tests\Unit\Domain\Model;

use OliverKlee\FeUserExtraFields\Domain\Model\Gender;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

#[CoversClass(Gender::class)]
final class GenderTest extends UnitTestCase
{
    #[Test]
    public function maleReturnsValueForMale(): void
    {
        self::assertSame(0, Gender::male());
    }

    #[Test]
    public function femaleReturnsValueForFemale(): void
    {
        self::assertSame(1, Gender::female());
    }

    #[Test]
    public function diverseReturnsValueForDiverse(): void
    {
        self::assertSame(2, Gender::diverse());
    }

    #[Test]
    public function notProvidedReturnsValueForNotProvided(): void
    {
        self::assertSame(99, Gender::notProvided());
    }

    /**
     * @return \Iterator<non-empty-string, array{(int | null)}>
     */
    public static function validGenderDataProvider(): \Iterator
    {
        yield 'not provided' => [Gender::notProvided()];
        yield 'diverse' => [Gender::diverse()];
        yield 'female' => [Gender::female()];
        yield 'male' => [Gender::male()];
    }

    #[Test]
    #[DataProvider('validGenderDataProvider')]
    public function allExistingGendersAreValid(?int $gender): void
    {
        self::assertTrue(Gender::isValidGender($gender));
    }

    /**
     * @return \Iterator<non-empty-string, array{int}>
     */
    public static function invalidGenderDataProvider(): \Iterator
    {
        yield 'negative' => [-1];
        yield 'too large' => [100];
        yield 'unassigned in the middle' => [50];
    }

    #[Test]
    #[DataProvider('invalidGenderDataProvider')]
    public function invalidGenderValuesAreInvalid(int $gender): void
    {
        self::assertFalse(Gender::isValidGender($gender));
    }
}
