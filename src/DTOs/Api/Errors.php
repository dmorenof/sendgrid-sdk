<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\Api;

/**
 * errors
 */
final class Errors extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\Api\Errors\ErrorsCollection $errors;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'errors' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->errors = new \SendGridSDK\Collections\Api\Errors\ErrorsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\Api\Error::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
