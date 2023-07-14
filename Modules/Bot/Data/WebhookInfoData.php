<?php

declare(strict_types=1);

namespace Modules\Bot\Data;

use Spatie\LaravelData\Data;

final class WebhookInfoData extends Data
{
    public function __construct(
        public string $url,
        public bool $has_custom_certificate,
        public int $pending_update_count,
        public ?string $ip_address = null,
        public ?int $last_error_date = null,
        public ?string $last_error_message = null,
        public ?int $last_synchronization_error_date = null,
        public ?int $max_connections = null,
        public ?array $allowed_updates = [],
    ) {
    }
}
