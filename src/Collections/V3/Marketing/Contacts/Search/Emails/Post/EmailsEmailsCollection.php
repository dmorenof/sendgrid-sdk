<?php

declare(strict_types=1);

namespace SendGridSDK\Collections\V3\Marketing\Contacts\Search\Emails\Post;

/** @extends \SDKGenerator\Runtime\TypedArray<string> */
final class EmailsEmailsCollection extends \SDKGenerator\Runtime\TypedArray
{
    protected string $expected_type = 'string';
    protected const array ITEM_VALIDATION = [
        'maxLength' => 100,
    ];
}
