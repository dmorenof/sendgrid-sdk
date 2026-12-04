<?php

declare(strict_types=1);

namespace SendGridSDK\Responses\Errors\V3\Teammates\ByTeammateName\SubuserAccess;

/**
 * An object containing an array of errors objects.
 */
final class GetStatus401Response extends \SDKGenerator\Runtime\DTO
{
    public \SendGridSDK\Collections\Errors\V3\Teammates\ByTeammateName\SubuserAccess\GetStatus401\GetStatus401ErrorsCollection $errors;
}
