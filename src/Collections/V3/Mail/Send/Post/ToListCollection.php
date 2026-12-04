<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Mail\Send\Post;

/** @extends \SDKGenerator\Runtime\TypedArray<\SendGridSDK\DTOs\Mail\To> */
final class ToListCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = \SendGridSDK\DTOs\Mail\To::class;
    protected const array COLLECTION_VALIDATION = [
        'uniqueItems' => true,
    ];
}
