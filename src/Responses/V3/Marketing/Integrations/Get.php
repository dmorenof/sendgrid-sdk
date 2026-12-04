<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\Marketing\Integrations;

final class Get extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\V3\Marketing\Integrations\Get\IntegrationsResultCollection $result;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'result' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->result = new \SendGridSDK\Collections\V3\Marketing\Integrations\Get\IntegrationsResultCollection(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\Integration::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
