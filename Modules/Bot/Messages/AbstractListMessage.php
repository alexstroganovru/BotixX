<?php

declare(strict_types=1);

namespace Modules\Bot\Messages;

use App\Models\BaseModel;
use Illuminate\Support\Collection;
use Modules\Bot\Contracts\Message\ListMessageContract;
use Modules\Bot\Data\Command\ButtonData;

abstract class AbstractListMessage extends AbstractTextMessageWithMenu implements ListMessageContract
{
    public Collection $list;

    public function setList(array|Collection $list): self
    {
        is_array($list) && $list = collect($list);

        $this->list = $list;

        return $this;
    }

    public function getList(): Collection
    {
        return $this->list->map(fn ($element): ButtonData => $this->prepareListElement($element));
    }

    public function prepareListElement($element): ButtonData
    {
        $element instanceof BaseModel && $element = $element->toArray();

        return $this->generateButtonData($element);
    }

    public function getButtons(): array
    {
        return $this->getList()->toArray();
    }
}
