<?php

namespace Checkin\Exceptions;

use Checkin\Oidc\Identity;
use Throwable;

/**
 * The identity is valid but it has no local user, and none may be created:
 * automatic creation is off, the e-mail belongs to a user that cannot be
 * linked, or Checkin sent no e-mail at all.
 */
class UserNotProvisionedException extends CheckinException
{
    public function __construct(
        public readonly Identity $identity,
        string $message = 'Your Checkin account is not linked to a user of this application.',
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, previous: $previous);
    }

    public static function emailTaken(Identity $identity, ?Throwable $previous = null): self
    {
        return new self($identity, 'A user with this e-mail address already exists here and cannot be linked to your Checkin account.', $previous);
    }

    public static function emailMissing(Identity $identity): self
    {
        return new self($identity, 'Checkin did not send your e-mail address, which this application needs.');
    }
}
