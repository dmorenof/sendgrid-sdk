<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\V3\User\Webhooks\Parse\Settings;

final class Get extends \SDKGenerator\Runtime\DTO
{
    /**
     * The list of your current inbound parse settings.
     */
    public \SendGridSDK\Collections\V3\User\Webhooks\Parse\Settings\Get\SettingsResultCollection $result;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'result' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->result = new \SendGridSDK\Collections\V3\User\Webhooks\Parse\Settings\Get\SettingsResultCollection(\SDKGenerator\Runtime\Hydrator::models($value, \SendGridSDK\DTOs\ParseSetting::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
