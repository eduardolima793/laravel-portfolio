<?php

namespace App\Filament\Resources;

use App\Filament\EditorialFields;
use App\Models\ProfileSetting;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ProfileSettingResource extends Resource
{
    protected static ?string $model = ProfileSetting::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('display_name')->required()->maxLength(255),
            ...EditorialFields::translated('headline'),
            ...EditorialFields::translated('bio'),
            ...EditorialFields::translated('summary'),
            ...EditorialFields::translated('location'),
            TextInput::make('linkedin_url')->url()->startsWith('https://')->maxLength(2048),
            TextInput::make('github_url')->url()->startsWith('https://')->maxLength(2048),
            EditorialFields::file('photo_path'),
            EditorialFields::file('cv_public_path'),
            Toggle::make('cv_approved')->default(false)->helperText('Save a new PDF first. Reopen this form after review to approve it. Replacing the file cancels approval.'),
            ...EditorialFields::translated('seo_title'),
            ...EditorialFields::translated('seo_description'),
        ]);
    }

    public static function canCreate(): bool
    {
        return ! ProfileSetting::exists();
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('display_name')->sortable(),
            TextColumn::make('updated_at')->sortable(),
        ])->filters([])->recordActions([EditAction::make()])->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageProfileSettings::route('/')];
    }
}
