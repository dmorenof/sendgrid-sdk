<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Marketing\Contacts\Imports\Put;

/** @extends \SDKGenerator\Runtime\TypedArray<string|null> */
final class FieldMappingsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => false,
    ];
}
