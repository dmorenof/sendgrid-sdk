<?php

declare(strict_types=1);

namespace SendGridSDK\DTOs\AuthenticatedDomainSpf\Dns;

/**
 * The SPF record for the subdomain used to create this authenticated domain.
 */
final class SubdomainSpfDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'data',
        'host',
        'type',
        'valid',
    ];

    /**
     * The SPF record.
     */
    public string $data;
    /**
     * The domain that this SPF record will be used to authenticate.
     */
    public string $host;
    /**
     * The type of data in the SPF record.
     */
    public string $type;
    /**
     * Indicates if this is a valid SPF record.
     */
    public bool $valid;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'data' => is_string($value) ? $this->data = $value : parent::assignMember($name, $value),
            'host' => is_string($value) ? $this->host = $value : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            'valid' => is_bool($value) ? $this->valid = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
