<?php

declare(strict_types=1);

namespace OliverKlee\FeUserExtraFields\Tests\Functional\Persistence;

use OliverKlee\FeUserExtraFields\Domain\Model\FrontendUserGroup;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\CMS\Extbase\Persistence\PersistenceManagerInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

#[CoversClass(FrontendUserGroup::class)]
final class FrontendUserGroupTest extends FunctionalTestCase
{
    private const ASSERTIONS_PATH = __DIR__ . '/Assertions/FrontendUserGroup';

    private const FIXTURES_PATH = __DIR__ . '/Fixtures/FrontendUserGroup';

    protected array $testExtensionsToLoad = ['oliverklee/feuserextrafields'];

    private PersistenceManagerInterface $persistenceManager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->persistenceManager = $this->get(PersistenceManagerInterface::class);
    }

    #[Test]
    public function canBeReadFromTheDatabase(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserGroupWithAllScalarData.csv');

        $model = $this->persistenceManager->getObjectByIdentifier(1, FrontendUserGroup::class);

        self::assertInstanceOf(FrontendUserGroup::class, $model);
    }

    #[Test]
    public function mapsAllScalarData(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserGroupWithAllScalarData.csv');

        $model = $this->persistenceManager->getObjectByIdentifier(1, FrontendUserGroup::class);
        self::assertInstanceOf(FrontendUserGroup::class, $model);
        self::assertEquals(new \DateTime('2019-01-01 00:00:00'), $model->getCreationDate());
        self::assertEquals(new \DateTime('2023-01-01 00:00:00'), $model->getModificationDate());
        self::assertSame('editors', $model->getTitle());
        self::assertSame('We build websites!', $model->getDescription());
    }

    #[Test]
    public function initializesSubGroupsWithEmptyStorage(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserGroupWithAllScalarData.csv');

        $model = $this->persistenceManager->getObjectByIdentifier(1, FrontendUserGroup::class);
        self::assertInstanceOf(FrontendUserGroup::class, $model);

        $groups = $model->getSubgroup();
        self::assertInstanceOf(ObjectStorage::class, $groups);
        self::assertCount(0, $groups);
    }

    #[Test]
    public function mapsSubgroupAssociation(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserGroupWithTwoSubgroups.csv');

        $model = $this->persistenceManager->getObjectByIdentifier(1, FrontendUserGroup::class);
        self::assertInstanceOf(FrontendUserGroup::class, $model);

        $groups = $model->getSubgroup();
        self::assertInstanceOf(ObjectStorage::class, $groups);
        self::assertCount(2, $groups);
        self::assertInstanceOf(FrontendUserGroup::class, $groups->offsetGet(0));
        self::assertInstanceOf(FrontendUserGroup::class, $groups->offsetGet(1));
    }

    #[Test]
    public function canBePersisted(): void
    {
        $group = new FrontendUserGroup();

        $this->persistenceManager->add($group);
        $this->persistenceManager->persistAll();

        $this->assertCSVDataSet(self::ASSERTIONS_PATH . '/CreatedUserGroup.csv');
    }
}
