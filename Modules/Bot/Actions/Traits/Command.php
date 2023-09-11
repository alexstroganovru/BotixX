<?php

declare(strict_types=1);

namespace Modules\Bot\Actions\Traits;

use Modules\Bot\Commands\Traits;
use Modules\Bot\Contracts\Command\CommandForChannel;
use Modules\Bot\Contracts\Command\CommandForGroup;
use Modules\Bot\Contracts\Command\CommandForPrivate;
use Modules\UserTeam\Enums\Team\TeamTypeEnum;
use Throwable;

trait Command
{
    use Action;
    use Traits\HasDialog;

    public function getToken(): string
    {
        return $this->getTelegram()->getAccessToken();
    }

    public function handle(): void
    {
        // $this->replyWithMessage(['text' => 'Loading...']); return;

        try {
            $this->initialization();

            $this->beforeCommand();
            $this->runHandle();
            $this->afterCommand();

            $this->removeReplyMessage && $this->deleteMessage();
        } catch (Throwable $e) {
            $this->errorHandle($e);
        }
    }

    public function run(): void
    {
    }

    public function beforeCommand(): void
    {
    }

    public function afterCommand(): void
    {
    }

    private function runHandle(): void
    {
        $type = $this->team->data->type;

        if ($this instanceof CommandForPrivate && $type === TeamTypeEnum::PRIVATE) {
            $this->runToPrivate();
            return;
        }

        if ($this instanceof CommandForChannel && $type === TeamTypeEnum::CHANNEL) {
            $this->runToChannel();
            return;
        }

        $types = [TeamTypeEnum::GROUP, TeamTypeEnum::CHANNEL];
        if ($this instanceof CommandForGroup && in_array($type, $types, true)) {
            $this->runToGroup();
            return;
        }

        method_exists($this, 'runDialog') &&
        $this->hasDialog() ? $this->runDialog() : $this->run();
    }
}
