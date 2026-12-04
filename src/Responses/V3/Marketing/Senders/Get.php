<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Marketing\Senders;

final class Get extends \SDKGenerator\Runtime\DTO
{
    /**
     * An array of Sender objects.
     */
    public \SendGridSDK\Collections\V3\Marketing\Senders\Get\SendersResultsCollection $results;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'results' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->results = new \SendGridSDK\Collections\V3\Marketing\Senders\Get\SendersResultsCollection(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\Sender::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
