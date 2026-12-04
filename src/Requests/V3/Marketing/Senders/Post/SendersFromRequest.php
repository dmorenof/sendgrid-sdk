<?php

declare(strict_types=1);

namespace SendGridSDK\Requests\V3\Marketing\Senders\Post;

final class SendersFromRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'email',
        'name',
    ];

    /**
     * The email address from which your recipient will receive emails.
     */
    public string $email;
    /**
     * The name appended to the from email field. Typically your name or company name.
     */
    public string $name;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'email' => is_string($value) ? $this->email = $value : parent::assignMember($name, $value),
            'name' => is_string($value) ? $this->name = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
