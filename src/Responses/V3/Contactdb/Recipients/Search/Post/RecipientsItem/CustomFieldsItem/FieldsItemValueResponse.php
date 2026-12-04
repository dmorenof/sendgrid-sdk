<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Contactdb\Recipients\Search\Post\RecipientsItem\CustomFieldsItem;

final class FieldsItemValueResponse extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = ['int', 'string'];
    protected const array SELECTOR = [
        [
            'json' => [
                'integer',
            ],
        ],
        [
            'json' => [
                'string',
            ],
        ],
    ];
}
