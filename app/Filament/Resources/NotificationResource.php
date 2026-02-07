<?php

namespace App\Filament\Resources;

use App\Enum\NotificationReceiversType;
use App\Enum\StatusEnum;
use App\Filament\Resources\NotificationResource\Pages;
use App\Filament\Resources\NotificationResource\RelationManagers;
use App\Models\Notification;
use App\Models\NotificationCenter;
use App\Notifications\FirebaseNotification;
use BezhanSalleh\FilamentShield\Contracts\HasShieldPermissions;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NotificationResource extends Resource implements HasShieldPermissions
{
    protected static ?string $model = NotificationCenter::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-bell';

    protected static \UnitEnum|string|null $navigationGroup = 'Core';

    public static function getPermissionPrefixes(): array
    {
        return [
            'view',
            'view_any',
            'create',
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Notification';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Notifications';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    TextInput::make('title_en')->required()->maxLength(40),
                    TextInput::make('title_ar')->required()->maxLength(40),
                    TextInput::make('body_en')->required()->columnSpan(2)->maxLength(300),
                    TextInput::make('body_ar')->required()->columnSpan(2)->maxLength(300),
                    TextInput::make('send_to')->hidden()->required()->default('all_users')->dehydrated(),
                    Select::make('send_to')->options(NotificationReceiversType::class)->required()->columnSpan(2)
                ])->columns(2)->columnSpan(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title_en')
                    ->searchable(),

                Tables\Columns\TextColumn::make('send_to')
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('created_at')->sortable()->dateTime()
                    ->searchable(),

            ])->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('send_to')
                    ->options(NotificationReceiversType::class)


            ])
            ->recordActions([
                Actions\ViewAction::make(),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNotifications::route('/'),
            'create' => Pages\CreateNotification::route('/create'),
        ];
    }
}
