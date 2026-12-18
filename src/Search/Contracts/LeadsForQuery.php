<?php

declare(strict_types=1);

namespace CapeUi\Laravel\Search\Contracts;

interface LeadsForQuery
{
    public function leadsFor(string $query): bool;
}
