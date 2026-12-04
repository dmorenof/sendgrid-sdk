<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\Contact\Request;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class AlternateEmailsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
        'maxLength' => 254,
    ];
}
