<?php

namespace App\Filament\Resources;

use App\Enum\MediaTypes;
use App\Enum\StatusEnum;
use App\Enum\UserStatus;
use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Actions;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-users';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            SpatieMediaLibraryFileUpload::make('users')->columnSpan(2)
            ->collection(MediaTypes::PROFILE_PICTURE->value)->label('Image'),

            TextInput::make('first_name')->default('N/A'),

            TextInput::make('last_name')->default('N/A'),

            Select::make('status')->required()->options(UserStatus::class),

            TextInput::make('full_phone')->label('Phone')->default('N/A'),

            TextInput::make('email')->default('N/A'),

            DatePicker::make('created_at'),

            Toggle::make('is_completed')->label('Account completed'),

            Toggle::make('account_verified'),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('users')
            ->collection(MediaTypes::PROFILE_PICTURE->value)->label('Image')
                ->defaultImageUrl(url('images/default-user.png')),

            Tables\Columns\TextColumn::make('full_name')->sortable(['first_name'])->searchable(['first_name', 'last_name'])->default('-'),

            Tables\Columns\TextColumn::make('full_phone')->searchable(['phone_code', 'phone'])->label('Phone'),


            Tables\Columns\TextColumn::make('created_at')->date()->sortable(),

            Tables\Columns\ToggleColumn::make('status')
                ->updateStateUsing(function ($record, $state) {
                    $record->status = $state ? UserStatus::ACTIVE->value : UserStatus::SUSPENDED->value;
                    $record->save();
                    return $record->status;
                }),

        ])
            ->defaultSort('created_at', 'desc')->filters([

                SelectFilter::make('status')->options(UserStatus::class)

        ])
            ->recordActions([
                Actions\ViewAction::make(),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->bulkActions([Actions\BulkActionGroup::make([
                Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [//
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
        ];
    }
}
