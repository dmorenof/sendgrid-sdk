<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors\V3\VerifiedSenders\Resend\ById\PostStatus400;

final class ErrorsItemResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'error_id',
        'message',
    ];

    public string $error_id;
    public string $message;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'error_id' => is_string($value) ? $this->error_id = $value : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
