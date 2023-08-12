<?php

declare(strict_types=1);

namespace Modules\Bot\Commands\Traits;

use Throwable;

trait HandleErrors
{
    use HandleErrorsTeam;
    use HandleErrorsUser;

    private function handleInitError(Throwable $throwable): void
    {
        $this->run = false;

        $classMethodName = 'handle'.class_basename($throwable);

        if (method_exists(self::class, $classMethodName)) {
            $this->{$classMethodName}();
            return;
        }

        $this->defaultError($throwable);
    }

    private function defaultError(Throwable $throwable): void
    {
        report($throwable);
        $this->replyMessage(__('An unexpected error occurred. I\'m already learning how to fix it :)'));
    }
}
