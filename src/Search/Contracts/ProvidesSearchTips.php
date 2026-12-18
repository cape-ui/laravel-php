<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Search\Contracts;

use CapeUi\Laravel\Search\SearchTip;

interface ProvidesSearchTips
{
    /**
     * @return list<SearchTip>
     */
    public function tips(): array;
}
