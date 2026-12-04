<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Design\CommonProperties;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class CategoriesCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
    protected const array ITEM_VALIDATION = [
        'maxLength' => 255,
    ];
}
