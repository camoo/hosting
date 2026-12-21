<?php

declare(strict_types=1);

namespace Camoo\Hosting\Modules;

use Camoo\Hosting\Lib\Response;

/**
 * Class Domains
 *
 * @author CamooSarl
 */
class Domains extends AppModules
{
    public function checkAvailability(string $domain, string $tlds): Response
    {
        $data = ['domain' => $domain, 'tlds' => $tlds];

        return $this->client->post('domains/availability', $data);
    }

    public function getPrices(): Response
    {
        return $this->client->get('domains/prices');
    }

    /** @param array<string,string|int> $data */
    public function register(array $data): Response
    {
        return $this->client->post('domains/register', $data);
    }

    /** @param array<string,string|int> $data */
    public function renew(array $data): Response
    {
        return $this->client->post('domains/renew', $data);
    }

    /**
     * Set automatic renewal to a known state so the request is safe to retry.
     */
    public function setAutoRenew(int $id, bool $enabled): Response
    {
        return $this->client->post('domains/auto-renew', [
            'id' => $id,
            'enabled' => $enabled ? 1 : 0,
        ]);
    }

    public function suspend(int $id): Response
    {
        return $this->client->post('domains/suspend', ['id' => $id]);
    }

    public function unsuspend(int $id): Response
    {
        return $this->client->post('domains/unsuspend', ['id' => $id]);
    }

    public function resendVerificationMail(int $id): Response
    {
        return $this->client->post('domains/resend-verification-mail', ['id' => $id]);
    }

    public function isTransferable(string $domain): Response
    {
        return $this->client->post('domains/validate-transfer', ['domain-name' => $domain]);
    }

    /** @param array<string,string|int> $data */
    public function transfer(array $data): Response
    {
        return $this->client->post('domains/transfer', $data);
    }

    public function cmWhois(string $domain): Response
    {
        return $this->client->post('domains/cm-whois', ['domain-name' => $domain]);
    }

    public function getDetails(int $id): Response
    {
        return $this->client->get('domains/details', ['id' => $id]);
    }

    /** @param string[] $nameservers */
    public function modifyNs(int $id, array $nameservers): Response
    {
        return $this->client->post('domains/modify-nameservers', ['id' => $id, 'ns' => implode(',', $nameservers)]);
    }

    public function enableTheftProtection(int $id): Response
    {
        return $this->client->post('domains/theft-protection/enable', ['id' => $id]);
    }

    public function disableTheftProtection(int $id): Response
    {
        return $this->client->post('domains/theft-protection/disable', ['id' => $id]);
    }

    public function enableWhoisPrivacy(int $id): Response
    {
        return $this->client->post('domains/whois-privacy/enable', ['id' => $id]);
    }

    public function disableWhoisPrivacy(int $id): Response
    {
        return $this->client->post('domains/whois-privacy/disable', ['id' => $id]);
    }

    public function getDnssecRecords(int $id): Response
    {
        return $this->client->get('domains/dnssec/list', ['id' => $id]);
    }

    public function getDnssecStatus(int $id): Response
    {
        return $this->client->get('domains/dnssec/status', ['id' => $id]);
    }

    public function generateDnssec(int $id): Response
    {
        return $this->client->post('domains/dnssec/generate', ['id' => $id]);
    }

    public function applyDnssec(int $id): Response
    {
        return $this->client->post('domains/dnssec/apply', ['id' => $id]);
    }

    public function addDnssecRecord(
        int $id,
        int $keyTag,
        int $algorithm,
        int $digestType,
        string $digest
    ): Response {
        return $this->client->post('domains/dnssec/add', [
            'id' => $id,
            'key_tag' => $keyTag,
            'algorithm' => $algorithm,
            'digest_type' => $digestType,
            'digest' => $digest,
        ]);
    }

    public function deleteDnssecRecord(int $id, int $dsId): Response
    {
        return $this->client->post('domains/dnssec/delete', [
            'id' => $id,
            'ds_id' => $dsId,
        ]);
    }
}
