<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\AllSegments200;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class ListIdsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}
