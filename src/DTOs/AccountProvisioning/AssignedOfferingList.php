<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\AccountProvisioning;

/**
 * AssignedOfferingList
 */
final class AssignedOfferingList extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\AccountProvisioning\AssignedOfferingList\OfferingsCollection $offerings;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'offerings' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->offerings = new \SendGridSDK\Collections\AccountProvisioning\AssignedOfferingList\OfferingsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\AccountProvisioning\AssignedOfferingV1::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
