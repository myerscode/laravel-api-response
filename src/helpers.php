<?php

declare(strict_types=1);

use Myerscode\Laravel\ApiResponse\Builder;

function api(): Builder
{
    return respond();
}

function respond(): Builder
{
    return new Builder();
}
