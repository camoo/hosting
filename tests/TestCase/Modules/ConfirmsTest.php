<?php

namespace CamooHosting\Test\TestCase\Modules;

use Camoo\Hosting\Lib\Client;
use Camoo\Hosting\Lib\Response;
use Camoo\Hosting\Modules\Confirms;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Confirms::class)]
final class ConfirmsTest extends TestCase
{
    public function testAntic(): void
    {
        $response = $this->createMock(Response::class);
        $client = $this->createMock(Client::class);
        $client->expects(self::once())
            ->method('post')
            ->with('confirms/antic', ['hash' => 'antic-validation-hash'])
            ->willReturn($response);

        self::assertSame($response, (new Confirms($client))->antic('antic-validation-hash'));
    }

    public function testHandle(): void
    {
        $response = $this->createMock(Response::class);
        $client = $this->createMock(Client::class);
        $client->expects(self::once())
            ->method('post')
            ->with('confirms/handle', ['hash' => 'handle-validation-hash'])
            ->willReturn($response);

        self::assertSame($response, (new Confirms($client))->handle('handle-validation-hash'));
    }
}
