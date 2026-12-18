<?php

declare(strict_types=1);

use CapeUi\Laravel\Tests\Datagrid\DatagridTestCase;
use CapeUi\Laravel\Tests\FileManager\FileManagerTestCase;
use CapeUi\Laravel\Tests\Search\SearchTestCase;

pest()->extend(DatagridTestCase::class)->in('Datagrid/Feature');
pest()->extend(SearchTestCase::class)->in('Search/Feature');
pest()->extend(FileManagerTestCase::class)->in('FileManager/Feature');
