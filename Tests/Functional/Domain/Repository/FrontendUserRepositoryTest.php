<?php

declare(strict_types=1);

namespace OliverKlee\FeUserExtraFields\Tests\Functional\Domain\Repository;

use OliverKlee\FeUserExtraFields\Domain\Model\FrontendUser;
use OliverKlee\FeUserExtraFields\Domain\Repository\DirectPersistInterface;
use OliverKlee\FeUserExtraFields\Domain\Repository\DirectPersistTrait;
use OliverKlee\FeUserExtraFields\Domain\Repository\FrontendUserRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;
use TYPO3\CMS\Extbase\Persistence\RepositoryInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

#[CoversClass(FrontendUserRepository::class)]
#[CoversClass(DirectPersistTrait::class)]
final class FrontendUserRepositoryTest extends FunctionalTestCase
{
    private const ASSERTIONS_PATH = __DIR__ . '/Assertions/FrontendUserRepository';

    private const FIXTURES_PATH = __DIR__ . '/Fixtures/FrontendUserRepository';

    protected array $testExtensionsToLoad = ['oliverklee/feuserextrafields'];

    private FrontendUserRepository $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->get(FrontendUserRepository::class);
    }

    #[Test]
    public function implementsRepositoryInterface(): void
    {
        self::assertInstanceOf(RepositoryInterface::class, $this->subject);
    }

    #[Test]
    public function isRepository(): void
    {
        self::assertInstanceOf(Repository::class, $this->subject);
    }

    #[Test]
    public function implementsDirectPersistInterface(): void
    {
        self::assertInstanceOf(DirectPersistInterface::class, $this->subject);
    }

    #[Test]
    public function findByUidForExistingRecordReturnsModel(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/User.csv');

        $model = $this->subject->findByUid(1);

        self::assertInstanceOf(FrontendUser::class, $model);
    }

    #[Test]
    public function persistAllPersistsAddedModels(): void
    {
        $user = new FrontendUser();

        $this->subject->add($user);
        $this->subject->persistAll();

        $this->assertCSVDataSet(self::ASSERTIONS_PATH . '/CreatedUser.csv');
    }

    #[Test]
    public function findOneByUsernameWithoutMatchReturnsNull(): void
    {
        $result = $this->subject->findOneByUsername('not-existing-username');

        self::assertNull($result);
    }

    #[Test]
    public function findOneByUsernameWithMatchReturnsUserWithTheProvidedUsername(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findOneByUsername/UserWithUsername.csv');

        $username = 'max';
        $result = $this->subject->findOneByUsername($username);

        self::assertInstanceOf(FrontendUser::class, $result);
        self::assertSame($username, $result->getUsername());
    }

    #[Test]
    public function findOneByUsernameWithEmptyUsernameReturnsNullEvenForUserWithEmptyUsername(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findOneByUsername/UserWithEmptyUsername.csv');

        $result = $this->subject->findOneByUsername('');

        self::assertNull($result);
    }

    #[Test]
    public function existsWithUsernameWithoutMatchReturnsFalse(): void
    {
        $result = $this->subject->existsWithUsername('not-existing-username');

        self::assertFalse($result);
    }

    #[Test]
    public function existsWithUsernameWithMatchReturnsTrue(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/existsWithUsername/UserWithUsername.csv');

        $result = $this->subject->existsWithUsername('max');

        self::assertTrue($result);
    }

    #[Test]
    public function existsWithUsernameWithEmptyUsernameReturnsFalseEvenForUserWithEmptyUsername(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/existsWithUsername/UserWithEmptyUsername.csv');

        $result = $this->subject->existsWithUsername('');

        self::assertFalse($result);
    }

    #[Test]
    public function findBySearchTermInBackendModeReturnsQueryResult(): void
    {
        $result = $this->subject->findBySearchTermInBackendMode('1234');

        self::assertInstanceOf(QueryResultInterface::class, $result);
    }

    #[Test]
    public function findBySearchTermInBackendModeReturnsResultWithFrontendUser(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/VisibleUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('1234');

        $model = $result->getFirst();
        self::assertInstanceOf(FrontendUser::class, $model);
    }

    #[Test]
    public function findBySearchTermInBackendModeFindsVisibleUserWithExactMatchingUid(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/VisibleUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('1234');

        $model = $result->getFirst();
        self::assertInstanceOf(FrontendUser::class, $model);
    }

    #[Test]
    public function findBySearchTermInBackendModeFindsHiddenUserWithExactMatchingUid(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/HiddenUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('1234');

        $model = $result->getFirst();
        self::assertInstanceOf(FrontendUser::class, $model);
    }

    #[Test]
    public function findBySearchTermInBackendModeIgnoresDeletedUserWithExactMatchingUid(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/DeletedUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('1234');

        self::assertInstanceOf(QueryResultInterface::class, $result);
        self::assertCount(0, $result);
    }

    #[Test]
    public function findBySearchTermInBackendModeFindsUserOnAnyPage(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/UserOnPage.csv');

        $result = $this->subject->findBySearchTermInBackendMode('1234');

        $model = $result->getFirst();
        self::assertInstanceOf(FrontendUser::class, $model);
    }

    #[Test]
    public function findBySearchTermInBackendModeIgnoresUserWithCompletelyDifferentUid(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/VisibleUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('4567');

        self::assertCount(0, $result);
    }

    #[Test]
    public function findBySearchTermInBackendModeIgnoresUserSubstringMatchInUid(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/VisibleUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('23');

        self::assertCount(0, $result);
    }

    #[Test]
    public function findBySearchTermInBackendModeFindsUserWithCaseInsensitiveSubstringMatchOnUserName(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/VisibleUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('ainbo');

        $model = $result->getFirst();
        self::assertInstanceOf(FrontendUser::class, $model);
    }

    #[Test]
    public function findBySearchTermInBackendModeFindsUserWithCaseInsensitiveSubstringMatchOnFullName(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/VisibleUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('AX');

        $model = $result->getFirst();
        self::assertInstanceOf(FrontendUser::class, $model);
    }

    #[Test]
    public function findBySearchTermInBackendModeFindsUserWithCaseInsensitiveSubstringMatchOnFirstName(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/VisibleUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('schm');

        $model = $result->getFirst();
        self::assertInstanceOf(FrontendUser::class, $model);
    }

    #[Test]
    public function findBySearchTermInBackendModeFindsUserWithCaseInsensitiveSubstringMatchOnEmail(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/VisibleUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('zm');

        $model = $result->getFirst();
        self::assertInstanceOf(FrontendUser::class, $model);
    }

    #[Test]
    public function findBySearchTermInBackendModeFindsUserWithCaseInsensitiveSubstringMatchOnCompany(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findBySearchTermInBackendMode/VisibleUser.csv');

        $result = $this->subject->findBySearchTermInBackendMode('UME');

        $model = $result->getFirst();
        self::assertInstanceOf(FrontendUser::class, $model);
    }
}
