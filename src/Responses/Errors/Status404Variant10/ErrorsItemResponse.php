<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors\Status404Variant10;

final class ErrorsItemResponse extends \SDKGenerator\Runtime\DTO
{
    /**
     * Error message.
     */
    public string $message;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
