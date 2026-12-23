<?php

namespace App\Filament\Resources;

use App\Filament\EditorialFields;
use App\Models\Project;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('slug')->required()->maxLength(150)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->unique(ignoreRecord: true),
            ...EditorialFields::translated('title'),
            ...EditorialFields::translated('summary'),
            ...EditorialFields::translated('body', workflow: true),
            TagsInput::make('technologies')->nestedRecursiveRules(['string', 'max:80'])->default([]),
            EditorialFields::file('cover_path'),
            EditorialFields::file('attachment_path')->label('PDF attachment'),
            TextInput::make('external_url')->url()->startsWith('https://')->maxLength(2048),
            TextInput::make('repository_url')->url()->startsWith('https://')->maxLength(2048),
            Toggle::make('featured')->default(false),
            Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->default('draft')->required(),
            DateTimePicker::make('published_at')->label('Publish at (UTC)')->requiredIf('status', 'published'),
            TextInput::make('sort_order')->integer()->minValue(0)->maxValue(100000)->default(0)->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title.en')->label('Title'),
            TextColumn::make('slug')->sortable()->searchable(),
            TextColumn::make('status')->sortable(),
            TextColumn::make('published_at')->sortable(),
        ])->filters([SelectFilter::make('status')->options(['published' => 'Published', 'draft' => 'Draft'])])->recordActions([EditAction::make(), DeleteAction::make()])->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageProjects::route('/')];
    }
}
