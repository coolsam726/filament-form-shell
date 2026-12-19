<?php

declare(strict_types=1);

namespace Coolsam\FormShell\Tests\Resources\Pages;

class EditDocumentWithoutShell extends EditDocument
{
    public function formShellIsEnabled(): bool
    {
        return false;
    }
}
