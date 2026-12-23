<?php

namespace App\Filament\Resources;

use App\Filament\EditorialFields;
use App\Models\Skill;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class SkillResource extends Resource
{
    protected static ?string $model = Skill::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('name')->required()->maxLength(255),
            ...EditorialFields::translated('category'),
            TextInput::make('sort_order')->integer()->minValue(0)->maxValue(100000)->default(0)->required(),
            Toggle::make('visible')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->sortable()->searchable(),
            IconColumn::make('visible')->boolean(),
            TextColumn::make('sort_order')->sortable(),
        ])->filters([TernaryFilter::make('visible')])->recordActions([EditAction::make(), DeleteAction::make()])->defaultSort('sort_order', 'asc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageSkills::route('/')];
    }
}
