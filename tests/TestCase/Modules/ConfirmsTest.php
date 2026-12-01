<?php

namespace CamooHosting\Test\TestCase\Modules;

use Camoo\Hosting\Lib\Response;
use Camoo\Hosting\Modules\Confirms;
use Camoo\Hosting\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(Confirms::class)]
final class ConfirmsTest extends TestCase
{
    public function testAntic(): void
    {
        self::assertInstanceOf(Response::class, $this->oClientMocked->antic('antic-validation-hash'));
    }

    public function testHandle(): void
    {
        self::assertInstanceOf(Response::class, $this->oClientMocked->handle('handle-validation-hash'));
    }
}
