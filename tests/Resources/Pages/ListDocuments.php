<?php

declare(strict_types=1);

namespace Coolsam\FormShell\Tests\Resources\Pages;

use Coolsam\FormShell\Tests\Resources\DocumentResource;
use Filament\Resources\Pages\ListRecords;

class ListDocuments extends ListRecords
{
    protected static string $resource = DocumentResource::class;
}
