<?php

declare(strict_types=1);

namespace Modules\User\Repositories\Traits\Provider;

trait HasProviders
{
    use ProviderEmail;
    use ProviderPhone;
    use ProviderTelegram;
}
