<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Contact\Response;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class AlternateEmailsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
    protected const array ITEM_VALIDATION = [
        'minLength' => 3,
        'maxLength' => 254,
    ];
}
