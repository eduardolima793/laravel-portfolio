<?php

namespace App\Filament\Resources;

use App\Filament\EditorialFields;
use App\Models\Experience;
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

class ExperienceResource extends Resource
{
    protected static ?string $model = Experience::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextInput::make('company')->required()->maxLength(255),
            ...EditorialFields::translated('role'),
            ...EditorialFields::translated('description'),
            ...EditorialFields::translated('highlights', false),
            TextInput::make('start_date')->placeholder('YYYY-MM')->regex('/^\d{4}-(0[1-9]|1[0-2])$/'),
            TextInput::make('end_date')->placeholder('YYYY-MM')->regex('/^\d{4}-(0[1-9]|1[0-2])$/')->afterOrEqual('start_date'),
            TextInput::make('sort_order')->integer()->minValue(0)->maxValue(100000)->default(0)->required(),
            Toggle::make('visible')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('company')->sortable()->searchable(),
            IconColumn::make('visible')->boolean(),
            TextColumn::make('sort_order')->sortable(),
        ])->filters([TernaryFilter::make('visible')])->recordActions([EditAction::make(), DeleteAction::make()])->defaultSort('sort_order', 'asc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageExperiences::route('/')];
    }
}
