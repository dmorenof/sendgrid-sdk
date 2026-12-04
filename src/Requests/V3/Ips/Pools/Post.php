<?php

declare(strict_types=1);

namespace SendGridSDK\Requests\V3\Ips\Pools;

/**
 * Example: {"name":"marketing"}
 */
final class Post extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'name',
    ];

    protected const array VALIDATION = [
        'name' => [
            'maxLength' => 64,
        ],
    ];

    /**
     * The name of your new IP pool.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
