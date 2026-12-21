<?php

namespace CamooHosting\Test\TestCase\Modules;

use Camoo\Hosting\Lib\Response;
use Camoo\Hosting\Modules\Domains;
use Camoo\Hosting\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestWith;

/**
 * Class DomainsTest
 *
 * @author CamooSarl
 */
#[CoversClass(Domains::class)]
class DomainsTest extends TestCase
{
    #[TestWith(["test", "cm"])]
    #[TestWith(["camoo", "cm"])]
    public function testCheckAvailability(string $domain, string $tld): void
    {
        $result = $this->oClientMocked->checkAvailability($domain, $tld);
        $this->assertInstanceOf(Response::class, $result);
    }

    public function testGetPrices(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->getPrices());
    }

    public function testRegister(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->register([]));
    }

    public function testRenew(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->renew([]));
    }

    public function testSetAutoRenew(): void
    {
        self::assertInstanceOf(Response::class, $this->oClientMocked->setAutoRenew(11, true));
    }

    public function testSuspend(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->suspend(111));
    }

    public function testUnSuspend(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->unsuspend(11));
    }

    public function testresendVerificationMail(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->resendVerificationMail(11));
    }

    public function testisTranferable(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->isTransferable('test.cm'));
    }

    public function testcmWhois(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->cmWhois('test.cm'));
    }

    public function testTransfer(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->transfer([]));
    }

    public function testGetDetails(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->getDetails(11));
    }

    public function testModifyNameservers(): void
    {
        $this->assertInstanceOf(Response::class, $this->oClientMocked->modifyNs(11, ['ns1.example.com', 'ns2.example.com']));
    }

    public function testTheftProtection(): void
    {
        self::assertInstanceOf(Response::class, $this->oClientMocked->enableTheftProtection(11));
        self::assertInstanceOf(Response::class, $this->oClientMocked->disableTheftProtection(11));
    }

    public function testWhoisPrivacy(): void
    {
        self::assertInstanceOf(Response::class, $this->oClientMocked->enableWhoisPrivacy(11));
        self::assertInstanceOf(Response::class, $this->oClientMocked->disableWhoisPrivacy(11));
    }

    public function testDnssec(): void
    {
        self::assertInstanceOf(Response::class, $this->oClientMocked->getDnssecRecords(11));
        self::assertInstanceOf(Response::class, $this->oClientMocked->getDnssecStatus(11));
        self::assertInstanceOf(Response::class, $this->oClientMocked->generateDnssec(11));
        self::assertInstanceOf(Response::class, $this->oClientMocked->applyDnssec(11));
        self::assertInstanceOf(
            Response::class,
            $this->oClientMocked->addDnssecRecord(11, 2371, 13, 2, str_repeat('AB', 32))
        );
        self::assertInstanceOf(Response::class, $this->oClientMocked->deleteDnssecRecord(11, 88));
    }
}
