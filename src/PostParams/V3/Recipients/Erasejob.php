<?php

declare(strict_types=1);

namespace SendGridSDK\PostParams\V3\Recipients;

final class Erasejob extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'body',
    ];
    public const array OPERATION_FIELDS = [
        'path' => [],
        'query' => [],
        'header' => [
            'on-behalf-of' => 'onBehalfOf',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'on-behalf-of' => 'onBehalfOf',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'onBehalfOf' => 'on-behalf-of',
    ];

    public const bool OPERATION_BODY = true;

    public ?string $onBehalfOf;
    public \SendGridSDK\DTOs\RecipientsDataErasure\EraseRecipients\Request $body;
}
