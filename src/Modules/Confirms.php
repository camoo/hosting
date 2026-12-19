<?php

declare(strict_types=1);

namespace Camoo\Hosting\Modules;

use Camoo\Hosting\Lib\Response;

/**
 * Confirmation operations for registry and contact-handle changes.
 */
final class Confirms extends AppModules
{
    /**
     * Confirm an Antic domain using the validation hash sent by email.
     */
    public function antic(string $hash): Response
    {
        return $this->client->post('confirms/antic', ['hash' => $hash]);
    }

    /**
     * Confirm a registrant handle change using the validation hash sent by email.
     */
    public function handle(string $hash): Response
    {
        return $this->client->post('confirms/handle', ['hash' => $hash]);
    }
}
