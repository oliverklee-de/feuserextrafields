<?php

declare(strict_types=1);

namespace OliverKlee\FeUserExtraFields\Tests\Functional\Persistence;

use OliverKlee\FeUserExtraFields\Domain\Model\FrontendUser;
use OliverKlee\FeUserExtraFields\Domain\Model\FrontendUserGroup;
use OliverKlee\FeUserExtraFields\Domain\Model\Gender;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\CMS\Extbase\Persistence\PersistenceManagerInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

#[CoversClass(FrontendUser::class)]
final class FrontendUserTest extends FunctionalTestCase
{
    private const ASSERTIONS_PATH = __DIR__ . '/Assertions/FrontendUser';

    private const FIXTURES_PATH = __DIR__ . '/Fixtures/FrontendUser';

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
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserWithAllScalarData.csv');

        $model = $this->persistenceManager->getObjectByIdentifier(1, FrontendUser::class);

        self::assertInstanceOf(FrontendUser::class, $model);
    }

    #[Test]
    public function mapsAllScalarData(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserWithAllScalarData.csv');

        $model = $this->persistenceManager->getObjectByIdentifier(1, FrontendUser::class);
        self::assertInstanceOf(FrontendUser::class, $model);

        self::assertEquals(new \DateTime('2019-01-01 00:00:00'), $model->getCreationDate());
        self::assertEquals(new \DateTime('2023-01-01 00:00:00'), $model->getModificationDate());
        self::assertSame('max', $model->getUsername());
        self::assertSame('luif3ui4t12', $model->getPassword());
        self::assertSame('Max M. Minimau', $model->getName());
        self::assertSame('Max', $model->getFirstName());
        self::assertSame('Murri', $model->getMiddleName());
        self::assertSame('Minimau', $model->getLastName());
        self::assertSame('Near the heating 4', $model->getAddress());
        self::assertSame('+49 1111 1233456-78', $model->getTelephone());
        self::assertSame('max@example.com', $model->getEmail());
        self::assertSame('Head of fur', $model->getTitle());
        self::assertSame('01234', $model->getZip());
        self::assertSame('Kattingen', $model->getCity());
        self::assertSame('United States of CAT', $model->getCountry());
        self::assertSame('www.example.com', $model->getWww());
        self::assertSame('Cat Scans Inc.', $model->getCompany());
        self::assertSame('Mammalians Nurturable', $model->getDepartment());
        self::assertSame('DE123456789', $model->getVatIn());
        self::assertEquals(new \DateTime('2022-04-02T18:00'), $model->getLastLogin());
        self::assertTrue($model->getPrivacy());
        self::assertEquals(new \DateTime('2024-04-13T09:20'), $model->getPrivacyDateOfAcceptance());
        self::assertTrue($model->hasTermsAcknowledged());
        self::assertEquals(new \DateTime('2024-05-18T02:40'), $model->getTermsDateOfAcceptance());
        self::assertSame('NRW', $model->getZone());
        self::assertSame('Welcome, Max MM!', $model->getFullSalutation());
        self::assertSame(Gender::diverse(), $model->getGender());
        self::assertEquals(new \DateTime('2022-04-02T00:00'), $model->getDateOfBirth());
        self::assertSame(FrontendUser::STATUS_JOB_SEEKING_FULL_TIME, $model->getStatus());
        self::assertSame('Here we go!', $model->getComments());
        self::assertSame('TB-303', $model->getMembershipNumber());
    }

    #[Test]
    public function initializesUserGroupsWithEmptyStorage(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserWithAllScalarData.csv');

        $model = $this->persistenceManager->getObjectByIdentifier(1, FrontendUser::class);
        self::assertInstanceOf(FrontendUser::class, $model);

        $groups = $model->getUserGroup();
        self::assertInstanceOf(ObjectStorage::class, $groups);
        self::assertCount(0, $groups);
    }

    #[Test]
    public function mapsUserGroupsAssociation(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserWithTwoGroups.csv');

        $model = $this->persistenceManager->getObjectByIdentifier(1, FrontendUser::class);
        self::assertInstanceOf(FrontendUser::class, $model);

        $groups = $model->getUserGroup();
        self::assertInstanceOf(ObjectStorage::class, $groups);
        self::assertCount(2, $groups);
        self::assertInstanceOf(FrontendUserGroup::class, $groups->offsetGet(0));
        self::assertInstanceOf(FrontendUserGroup::class, $groups->offsetGet(1));
    }

    #[Test]
    public function initializesImageWithEmptyStorage(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserWithAllScalarData.csv');

        $model = $this->persistenceManager->getObjectByIdentifier(1, FrontendUser::class);
        self::assertInstanceOf(FrontendUser::class, $model);

        $image = $model->getImage();
        self::assertInstanceOf(ObjectStorage::class, $image);
        self::assertCount(0, $image);
    }

    #[Test]
    public function mapsImageAssociation(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/UserWithImage.csv');

        $model = $this->persistenceManager->getObjectByIdentifier(1, FrontendUser::class);
        self::assertInstanceOf(FrontendUser::class, $model);

        $images = $model->getImage();
        self::assertInstanceOf(ObjectStorage::class, $images);
        self::assertCount(1, $images);
        $firstImage = $images->offsetGet(0);
        self::assertInstanceOf(FileReference::class, $firstImage);
        self::assertSame(1, $firstImage->getUid());
    }

    #[Test]
    public function canBePersisted(): void
    {
        $user = new FrontendUser();

        $this->persistenceManager->add($user);
        $this->persistenceManager->persistAll();

        $this->assertCSVDataSet(self::ASSERTIONS_PATH . '/CreatedUser.csv');
    }

    #[Test]
    public function canBePersistedWithPageUid(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . '/Pages.csv');
        $pageUid = 1;

        $user = new FrontendUser();
        $user->setPid($pageUid);

        $this->persistenceManager->add($user);
        $this->persistenceManager->persistAll();

        $this->assertCSVDataSet(self::ASSERTIONS_PATH . '/CreatedUserOnPage.csv');
    }
}
