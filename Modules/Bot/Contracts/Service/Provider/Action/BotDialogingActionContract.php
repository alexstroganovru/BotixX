<?php

declare(strict_types=1);

namespace Modules\Bot\Contracts\Service\Provider\Action;

use Modules\Bot\Contracts\Data\Job\Bot\Dialoging\OpenDialogRequestContract;

interface BotDialogingActionContract
{
    public function openDialog(OpenDialogRequestContract $request): void;
}
