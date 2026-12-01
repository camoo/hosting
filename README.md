[![N|Solid](https://www.camoo.hosting/img/logos/logoDomain.png)](https://www.camoo.hosting)

CAMOO SARL is an ANTIC Accredited Registrar in Cameroon.
You can use our API to check the availabiliity or to register cameroonian domain name extensions such as .CM, .CO.CM, .EDU.CM, .NET.CM or .COM.CM

This library sends authenticated requests to Camoo.Hosting. You can check our
[API documentation](https://api-doc.camoo.hosting) for available modules and
operations.

Requirement
-----------
CAMOO.HOSTING API client for PHP requires PHP 8.1 or newer.

Example
-------
### 1. Install the package

```shell
composer require camoo/hosting
```

The package requires PHP 8.1 or newer and needs the `curl` and `openssl`
extensions enabled.

### 2. Configure credentials

The client reads credentials from the process environment. For a local shell,
export them before starting PHP:

```shell
export CAMOO_HOSTING_EMAIL="you@example.com"
export CAMOO_HOSTING_PASSWORD="your-password"
export ACCESS_TOKEN_SALT="generate-a-long-random-secret"
```

For an application using dotenv, put the same values in its untracked `.env`
file and load that file before creating a module. Do not commit credentials to
Git. `ACCESS_TOKEN_SALT` encrypts the local token cache; use a different random
value per installation and keep it stable between deployments.

### 3. Make a request

```php
<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use Camoo\Hosting\Modules\Domains;

$domains = new Domains();
$response = $domains->checkAvailability('example', 'cm');

if ($response->getStatusCode() !== 200) {
    throw new RuntimeException('Camoo.Hosting request failed: ' . $response->getError());
}

var_dump($response->getJson());
```

Coverage
--------

The client covers the reseller API operations needed for domain and DNS
management:

| Capability | Client support | Module |
| --- | --- | --- |
| Check availability | Yes | `Domains::checkAvailability()` |
| Register a domain | Yes | `Domains::register()` |
| Renew a domain | Yes | `Domains::renew()` |
| Enable/disable automatic renewal | Yes, idempotently | `Domains::setAutoRenew()` |
| Activate DNS | Yes | `Dns::activate()` |
| Add/delete DNS records | Yes | `Dns::add()` / `Dns::delete()` |
| Nameservers and domain settings | Yes | `Domains` |
| Subdomains | Yes | `SubDomains` |
| Reseller customers | Yes | `Customers` |
| Orders and payments | Yes | `Orders` / `Payments` |

### Scheduled renewals

The package is a stateless API client and does not run cron jobs or workers.
Call `renew()` from the application scheduler or queue worker for each domain
that is due for renewal:

```php
$response = $domains->renew($renewalData);
```

To enable automatic renewal for a domain, send the desired state rather than
calling a toggle. Repeating the same request is safe:

```php
$domains->setAutoRenew($domainId, true);
```

The scheduler should record the domain ID, request payload, response status,
and next renewal attempt. The public API exposes one operation per domain.

DNSSEC is deliberately not exposed as a generic DNS operation in this client.
The backend policy enables DNSSEC only for Antic domains; ordinary DNS record
management remains available through the `Dns` module.

The client reads `CAMOO_HOSTING_EMAIL` and `CAMOO_HOSTING_PASSWORD` when a
module needs authentication. This keeps secrets out of PHP source. In a
dotenv-based application, put them in the untracked `.env` file:

```dotenv
CAMOO_HOSTING_EMAIL="you@example.com"
CAMOO_HOSTING_PASSWORD="your-password"
ACCESS_TOKEN_SALT="a-long-random-secret"
```

Never commit this file or place credentials in templates, controllers, or
example source code.

Run the example from the project directory after exporting the variables:

```shell
php exmaple.php
```

For integrations that receive credentials from a secret manager instead of the
environment, credentials can be supplied directly:

```php
$token = (new \Camoo\Hosting\Lib\AccessToken())->get([
    'email' => $email,
    'password' => $password,
]);
```

If credentials are missing, the client throws an actionable
`AccessTokenException` instead of making an unauthenticated request.

Resources
---------

  * [Documentation](https://api-doc.camoo.hosting)
  * [Report issues](https://github.com/camoo/hosting/issues)
