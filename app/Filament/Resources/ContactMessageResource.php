<?php

namespace App\Filament\Resources;

use App\Models\ContactMessage;
use App\Services\NotifyContact;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ContactMessageResource extends Resource
{
    protected static ?string $model = ContactMessage::class;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->sortable()->searchable(),
            TextColumn::make('email')->sortable()->searchable(),
            TextColumn::make('subject')->sortable(),
            TextColumn::make('notification_status')->sortable(),
            TextColumn::make('created_at')->sortable(),
            TextColumn::make('read_at')->sortable(),
        ])->filters([
            TernaryFilter::make('read_at')->nullable(),
        ])->recordActions([
            ViewAction::make()->schema([
                TextEntry::make('name'),
                TextEntry::make('email'),
                TextEntry::make('subject'),
                TextEntry::make('message')->columnSpanFull(),
                TextEntry::make('privacy_ack_at'),
                TextEntry::make('notified_at'),
            ])->before(fn (ContactMessage $record) => $record->update(['read_at' => $record->read_at ?? now()])),
            Action::make('retry')->requiresConfirmation()
                ->visible(fn (ContactMessage $record, NotifyContact $notify): bool => $notify->canRetry($record))
                ->action(fn (ContactMessage $record, NotifyContact $notify) => $notify->send($record)),
            DeleteAction::make(),
        ])->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageContactMessages::route('/')];
    }
}
