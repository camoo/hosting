<?php

namespace CamooHosting\Test\TestCase\Modules;

use Camoo\Hosting\Lib\Response;
use Camoo\Hosting\Modules\Abonnements;
use Camoo\Hosting\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Abonnements::class)]
final class AbonnementsTest extends TestCase
{
    public function testGetList(): void
    {
        self::assertInstanceOf(Response::class, $this->oClientMocked->getList('public-list-id'));
    }

    public function testSubscribe(): void
    {
        self::assertInstanceOf(Response::class, $this->oClientMocked->subscribe('subscriber@example.com', 12));
    }

    public function testUnsubscribe(): void
    {
        self::assertInstanceOf(Response::class, $this->oClientMocked->unsubscribe('subscriber@example.com', 12));
    }
}
