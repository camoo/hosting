<?php

declare(strict_types=1);

namespace Camoo\Hosting\Modules;

use Camoo\Hosting\Lib\Response;

/**
 * Newsletter and mailing-list subscriptions.
 */
class Abonnements extends AppModules
{
    public function getList(string $publicId): Response
    {
        return $this->client->get('abonnement/list', ['id' => $publicId]);
    }

    public function subscribe(string $email, int $mailingListId): Response
    {
        return $this->client->post('abonnement/subscribe', [
            'email' => $email,
            'mailinglist_id' => $mailingListId,
        ]);
    }

    public function unsubscribe(string $email, int $mailingListId): Response
    {
        return $this->client->post('abonnement/unsubscribe', [
            'email' => $email,
            'mailinglist_id' => $mailingListId,
        ]);
    }
}
