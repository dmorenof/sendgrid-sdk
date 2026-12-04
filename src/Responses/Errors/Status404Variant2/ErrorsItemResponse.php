<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors\Status404Variant2;

final class ErrorsItemResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'message',
    ];

    /**
     * The ID associated with the error.
     */
    public string $error_id;
    /**
     * The field that generated the error.
     */
    public ?string $field;
    /**
     * The error message.
     */
    public string $message;
    public string $parameter;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'error_id' => is_string($value) ? $this->error_id = $value : parent::assignMember($name, $value),
            'field' => $value === null || is_string($value) ? $this->field = $value : parent::assignMember($name, $value),
            'message' => is_string($value) ? $this->message = $value : parent::assignMember($name, $value),
            'parameter' => is_string($value) ? $this->parameter = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
