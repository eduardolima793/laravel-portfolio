<?php

namespace App\Filament\Resources;

use App\Filament\EditorialFields;
use App\Models\Post;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('slug')->required()->maxLength(150)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->unique(ignoreRecord: true),
            ...EditorialFields::translated('title'),
            ...EditorialFields::translated('excerpt'),
            ...EditorialFields::translated('body'),
            EditorialFields::file('cover_path'),
            EditorialFields::file('attachment_path')->label('PDF attachment'),
            Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->default('draft')->required(),
            DateTimePicker::make('published_at')->label('Publish at (UTC)')->requiredIf('status', 'published'),
            Select::make('author_id')->options(fn (): array => User::where('is_admin', true)->pluck('name', 'id')->all())->default(fn (): ?int => auth()->id())->required(),
            ...EditorialFields::translated('seo_title', false),
            ...EditorialFields::translated('seo_description', false),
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
        return ['index' => Pages\ManagePosts::route('/')];
    }
}
