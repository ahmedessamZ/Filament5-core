<?php

namespace App\Filament\Resources;

use App\Enum\StatusEnum;
use App\Filament\Resources\StaticPageResource\Pages;
use App\Models\StaticPage;
use Filament\Actions;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StaticPageResource extends Resource
{
    protected static ?string $model = StaticPage::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';

    protected static \UnitEnum|string|null $navigationGroup = 'Core';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([

                    TextInput::make('slug')
                        ->disabled()
                        ->columnSpan(2),

                    TextInput::make('title_en')
                        ->required()
                        ->maxLength(100)
                        ->columnSpan(2),

                    TextInput::make('title_ar')
                        ->required()
                        ->maxLength(100)
                        ->columnSpan(2),

                    RichEditor::make('body_en')
                        ->required()->maxLength(65535)->columnSpan(2),

                    RichEditor::make('body_ar')
                        ->required()->maxLength(65535)->columnSpan(2),

                    Select::make('activation')->required()
                        ->options(StatusEnum::class)
                        ->columnSpan(2)
                        ->required(),

                ])->columnSpan(2)->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('slug')
                    ->searchable(),

                Tables\Columns\TextColumn::make('title_en')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('title_ar')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\IconColumn::make('activation')
                    ->boolean()
                    ->label('Active'),
            ])
            ->filters([
                SelectFilter::make('activation')
                    ->options(StatusEnum::class)

            ])
            ->recordActions([
                Actions\EditAction::make(),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->bulkActions([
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
            'index' => Pages\ListStaticPages::route('/'),
            'edit' => Pages\EditStaticPage::route('/{record}/edit'),
        ];
    }
}
