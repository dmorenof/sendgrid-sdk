<?php

declare(strict_types=1);

namespace SendGridSDK\Requests\V3\Marketing\Contacts\Exports;

final class Post extends \SDKGenerator\Runtime\DTO
{
    /**
     * File type for export file. Choose from `json` or `csv`.
     */
    public \SendGridSDK\Enums\Mc\ContactsFileType $file_type;
    /**
     * IDs of the contact lists you want to export.
     */
    public \SendGridSDK\Collections\StringCollection $list_ids;
    /**
     * The maximum size of an export file in MB. Note that when this option is specified, multiple output files may be returned from the export.
     */
    public int $max_file_size;
    public \SendGridSDK\Requests\V3\Marketing\Contacts\Exports\Post\ExportsNotificationsRequest $notifications;
    /**
     * IDs of the contact segments you want to export.
     */
    public \SendGridSDK\Collections\StringCollection $segment_ids;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'file_type' => is_string($value) ? $this->file_type = \SendGridSDK\Enums\Mc\ContactsFileType::from($value) : parent::assignMember($name, $value),
            'list_ids' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->list_ids = new \SendGridSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            'max_file_size' => is_int($value) ? $this->max_file_size = $value : parent::assignMember($name, $value),
            'segment_ids' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->segment_ids = new \SendGridSDK\Collections\StringCollection($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
