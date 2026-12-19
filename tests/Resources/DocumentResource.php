<?php

declare(strict_types=1);

namespace Coolsam\FormShell\Tests\Resources;

use Coolsam\FormShell\Tests\Models\Document;
use Coolsam\FormShell\Tests\Resources\Pages\EditDocument;
use Coolsam\FormShell\Tests\Resources\Pages\ListDocuments;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Customer Invoice';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            TextInput::make('state'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDocuments::route('/'),
            'edit' => EditDocument::route('/{record}/edit'),
        ];
    }
}
