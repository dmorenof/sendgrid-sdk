<?php

declare(strict_types=1);

namespace SendGridSDK\DeleteParams\V3\Whitelabel\Domains\ByDomainId;

final class Subuser extends \SDKGenerator\Runtime\DTO
{
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [
            'username' => 'username',
        ],
        'header' => [],
    ];

    public ?string $username;
}
