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

    public function testDnssecListAddAndDeleteEncodeExpectedPayloads(): void
    {
        $digest = str_repeat('1A', 32);
        $listResponse = $this->createJsonResponse([
            'status' => 'OK',
            'result' => [
                'domain_id' => 11735,
                'domain' => 'example.cm',
                'records' => [
                    [
                        'id' => 88,
                        'domain_id' => 11735,
                        'key_tag' => 2371,
                        'algorithm' => 13,
                        'digest_type' => 2,
                        'digest' => $digest,
                        'source' => 'provided',
                        'status' => 'applied',
                    ],
                ],
            ],
        ]);
        $addResponse = $this->createJsonResponse([
            'status' => 'OK',
            'result' => [
                'id' => 88,
                'domain_id' => 11735,
                'domain' => 'example.cm',
                'key_tag' => 2371,
                'algorithm' => 13,
                'digest_type' => 2,
                'digest' => $digest,
                'message' => 'DNSSEC DS record added Successfully',
            ],
        ]);
        $deleteResponse = $this->createJsonResponse([
            'status' => 'OK',
            'result' => [
                'id' => 88,
                'domain_id' => 11735,
                'domain' => 'example.cm',
                'message' => 'DNSSEC DS record deleted Successfully',
            ],
        ]);

        $client = $this->createMock(Client::class);
        $client->expects($this->once())
            ->method('get')
            ->with('domains/dnssec/list', ['id' => 11735])
            ->willReturn($listResponse);
        $client->expects($this->exactly(2))
            ->method('post')
            ->willReturnCallback(function (string $url, array $data) use ($digest, $addResponse, $deleteResponse): Response {
                if ($url === 'domains/dnssec/add') {
                    self::assertSame([
                        'id' => 11735,
                        'key_tag' => 2371,
                        'algorithm' => 13,
                        'digest_type' => 2,
                        'digest' => $digest,
                    ], $data);

                    return $addResponse;
                }

                self::assertSame('domains/dnssec/delete', $url);
                self::assertSame(['id' => 11735, 'ds_id' => 88], $data);

                return $deleteResponse;
            });

        $module = new Domains($client);

        $listed = $module->getDnssecRecords(11735)->getJson();
        self::assertSame('example.cm', $listed['result']['domain']);
        self::assertCount(1, $listed['result']['records']);

        $added = $module->addDnssecRecord(11735, 2371, 13, 2, $digest)->getJson();
        self::assertSame(88, $added['result']['id']);
        self::assertSame('DNSSEC DS record added Successfully', $added['result']['message']);

        $deleted = $module->deleteDnssecRecord(11735, 88)->getJson();
        self::assertSame(88, $deleted['result']['id']);
        self::assertSame('DNSSEC DS record deleted Successfully', $deleted['result']['message']);
    }

    public function testDnssecInternalNameserverFlowEncodesExpectedPayloads(): void
    {
        $generateResponse = $this->createJsonResponse([
            'status' => 'OK',
            'result' => [
                'domain_id' => 11735,
                'domain' => 'example.cm',
                'state' => 'pending',
                'message' => 'DNSSEC generation is queued.',
            ],
        ]);
        $statusResponse = $this->createJsonResponse([
            'status' => 'OK',
            'result' => [
                'domain_id' => 11735,
                'domain' => 'example.cm',
                'nameserver_mode' => 'internal',
                'state' => 'complete',
                'has_unapplied_records' => true,
            ],
        ]);
        $applyResponse = $this->createJsonResponse([
            'status' => 'OK',
            'result' => [
                'domain_id' => 11735,
                'domain' => 'example.cm',
                'applied_count' => 1,
                'message' => 'DNSSEC DS record published to .cm registry Successfully',
            ],
        ]);

        $client = $this->createMock(Client::class);
        $client->expects($this->once())
            ->method('get')
            ->with('domains/dnssec/status', ['id' => 11735])
            ->willReturn($statusResponse);
        $client->expects($this->exactly(2))
            ->method('post')
            ->willReturnCallback(function (string $url, array $data) use ($generateResponse, $applyResponse): Response {
                if ($url === 'domains/dnssec/generate') {
                    self::assertSame(['id' => 11735], $data);

                    return $generateResponse;
                }

                self::assertSame('domains/dnssec/apply', $url);
                self::assertSame(['id' => 11735], $data);

                return $applyResponse;
            });

        $module = new Domains($client);

        self::assertSame('pending', $module->generateDnssec(11735)->getJson()['result']['state']);
        self::assertSame('complete', $module->getDnssecStatus(11735)->getJson()['result']['state']);
        self::assertSame(1, $module->applyDnssec(11735)->getJson()['result']['applied_count']);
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
