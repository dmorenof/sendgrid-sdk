<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors;

/**
 * InternalServerError
 */
final class Status500Variant7Response extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\Errors\Status400Variant14\Status400Variant14ErrorsCollection $errors;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \SendGridSDK\Collections\Errors\Status400Variant14\Status400Variant14ErrorsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\AccountProvisioning\Error\Response::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
