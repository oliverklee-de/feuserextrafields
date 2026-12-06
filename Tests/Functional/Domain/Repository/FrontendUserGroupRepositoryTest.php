<?php

declare(strict_types=1);

namespace OliverKlee\FeUserExtraFields\Tests\Functional\Domain\Repository;

use OliverKlee\FeUserExtraFields\Domain\Model\FrontendUserGroup;
use OliverKlee\FeUserExtraFields\Domain\Repository\DirectPersistInterface;
use OliverKlee\FeUserExtraFields\Domain\Repository\DirectPersistTrait;
use OliverKlee\FeUserExtraFields\Domain\Repository\FrontendUserGroupRepository;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Extbase\Persistence\Repository;
use TYPO3\CMS\Extbase\Persistence\RepositoryInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

#[CoversClass(FrontendUserGroupRepository::class)]
#[CoversClass(DirectPersistTrait::class)]
final class FrontendUserGroupRepositoryTest extends FunctionalTestCase
{
    private const ASSERTIONS_PATH = __DIR__ . '/Assertions/FrontendUserGroupRepository';

    private const FIXTURES_PATH = __DIR__ . '/Fixtures/FrontendUserGroupRepository';

    protected array $testExtensionsToLoad = ['oliverklee/feuserextrafields'];

    private FrontendUserGroupRepository $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = $this->get(FrontendUserGroupRepository::class);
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
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserGroup.csv');

        $model = $this->subject->findByUid(1);

        self::assertInstanceOf(FrontendUserGroup::class, $model);
    }

    #[Test]
    public function findByUidsWithoutMatchesReturnsEmptyArray(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findByUids/UserGroup.csv');

        $models = $this->subject->findByUids([2]);

        self::assertCount(0, $models);
    }

    #[Test]
    public function findByUidsForExistingRecordReturnsMatchingModel(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findByUids/UserGroup.csv');

        $models = $this->subject->findByUids([1]);

        self::assertCount(1, $models);
        $firstModel = $models->current();
        self::assertInstanceOf(FrontendUserGroup::class, $firstModel);
        self::assertSame(1, $firstModel->getUid());
    }

    #[Test]
    public function findByUidsFindsRecordsOnAnyPage(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findByUids/UserGroupOnPage.csv');

        $models = $this->subject->findByUids([1]);

        self::assertCount(1, $models);
        $firstModel = $models->current();
        self::assertInstanceOf(FrontendUserGroup::class, $firstModel);
        self::assertSame(1, $firstModel->getUid());
    }

    #[Test]
    public function findByUidsForForPartialMatchesReturnsOnlyTheMatches(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/findByUids/UserGroup.csv');

        $models = $this->subject->findByUids([1, 2]);

        self::assertCount(1, $models);
        $firstModel = $models->current();
        self::assertInstanceOf(FrontendUserGroup::class, $firstModel);
        self::assertSame(1, $firstModel->getUid());
    }

    #[Test]
    public function persistAllPersistsAddedModels(): void
    {
        $group = new FrontendUserGroup();

        $this->subject->add($group);
        $this->subject->persistAll();

        $this->assertCSVDataSet(self::ASSERTIONS_PATH . '/CreatedUserGroup.csv');
    }
}
