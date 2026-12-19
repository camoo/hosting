<?php

declare(strict_types=1);

namespace CamooHosting\Test\TestCase\Modules;

use Camoo\Hosting\Lib\Client;
use Camoo\Hosting\Lib\Response;
use Camoo\Hosting\Modules\Customers;
use Camoo\Hosting\Modules\Dns;
use Camoo\Hosting\Modules\Domains;
use Camoo\Hosting\Modules\Payments;
use Camoo\Hosting\Modules\Tariffs;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

final class RequestEncodingTest extends TestCase
{
    public function testCustomerEmailIsSentAsQueryData(): void
    {
        $client = $this->createMock(Client::class);
        $client->expects($this->once())
            ->method('get')
            ->with('customers/get-by-email', ['email' => 'customer+tag@example.com'])
            ->willReturn($this->createMock(Response::class));

        $module = new Customers($client);
        $module->getByEmail('customer+tag@example.com');
    }

    public function testPaymentIdIsSentAsQueryData(): void
    {
        $client = $this->createMock(Client::class);
        $client->expects($this->once())
            ->method('get')
            ->with('payment/check', ['payment_id' => 'payment/with spaces'])
            ->willReturn($this->createMock(Response::class));

        $module = new Payments($client);
        $module->check('payment/with spaces');
    }

    public function testAutoRenewSendsExplicitDesiredState(): void
    {
        $client = $this->createMock(Client::class);
        $client->expects($this->once())
            ->method('post')
            ->with('domains/auto-renew', ['id' => 42, 'enabled' => 1])
            ->willReturn($this->createMock(Response::class));

        $module = new Domains($client);
        $module->setAutoRenew(42, true);
    }

    public function testTariffsPaginationParametersAndObjectResponse(): void
    {
        $response = $this->createJsonResponse([
            'status' => 'OK',
            'result' => [
                'tariffs' => [['id' => 1], ['id' => 4]],
                'has_more' => true,
            ],
        ]);

        $client = $this->createMock(Client::class);
        $client->expects($this->once())
            ->method('get')
            ->with('tariffs/get', ['count' => 2, 'page' => 1])
            ->willReturn($response);

        $module = new Tariffs($client);
        $json = $module->get(2, 1)->getJson();

        self::assertSame('OK', $json['status']);
        self::assertCount(2, $json['result']['tariffs']);
        self::assertTrue($json['result']['has_more']);
    }

    public function testValidateTransferPreservesIntegerStatusWireFormat(): void
    {
        $response = $this->createJsonResponse([
            'status' => 'OK',
            'result' => ['status' => 1],
        ]);

        $client = $this->createMock(Client::class);
        $client->expects($this->once())
            ->method('post')
            ->with('domains/validate-transfer', ['domain-name' => 'shop-apotheke.cm'])
            ->willReturn($response);

        $module = new Domains($client);
        $json = $module->isTransferable('shop-apotheke.cm')->getJson();

        self::assertSame('OK', $json['status']);
        self::assertSame(1, $json['result']['status']);
    }

    public function testDnsDeleteReturnsZoneIdAndMessage(): void
    {
        $response = $this->createJsonResponse([
            'status' => 'OK',
            'result' => [
                'zone_id' => 122,
                'message' => 'DNS Record Successfully deleted',
            ],
        ]);

        $client = $this->createMock(Client::class);
        $client->expects($this->once())
            ->method('post')
            ->with('dns/delete-record', ['zone_id' => 122, 'record_id' => 7642])
            ->willReturn($response);

        $module = new Dns($client);
        $json = $module->delete(['zone_id' => 122, 'record_id' => 7642])->getJson();

        self::assertSame('OK', $json['status']);
        self::assertSame(122, $json['result']['zone_id']);
        self::assertSame('DNS Record Successfully deleted', $json['result']['message']);
    }

    /** @param array<string, mixed> $payload */
    private function createJsonResponse(array $payload): Response
    {
        $stream = $this->createMock(StreamInterface::class);
        $stream->method('getContents')->willReturn(json_encode($payload, JSON_THROW_ON_ERROR));

        $httpResponse = $this->createMock(ResponseInterface::class);
        $httpResponse->method('getStatusCode')->willReturn(200);
        $httpResponse->method('getBody')->willReturn($stream);

        return new Response($httpResponse);
    }
}
