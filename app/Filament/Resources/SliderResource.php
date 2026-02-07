<?php

namespace App\Filament\Resources;

use App\Enum\MediaTypes;
use App\Enum\StatusEnum;
use App\Filament\Resources\SliderResource\Pages;
use App\Filament\Resources\SliderResource\RelationManagers;
use App\Models\Slider;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static \UnitEnum|string|null $navigationGroup = 'Core';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([

                    SpatieMediaLibraryFileUpload::make('slider')
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(10000)
                        ->collection(MediaTypes::SLIDER->value)
                        ->required()
                        ->columnSpan(2),

                    TextInput::make('title_en')->nullable()
                        ->maxLength(20),

                    TextInput::make('title_ar')
                        ->maxLength(20)->nullable(),

                    Select::make('status')->required()
                        ->options(StatusEnum::class)->default(StatusEnum::ACTIVE->value),

                ])->columns(2)->columnSpan(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return
            $table->defaultPaginationPageOption(25)
                ->columns([

                    Tables\Columns\SpatieMediaLibraryImageColumn::make('slider')
                        ->collection(MediaTypes::SLIDER->value)
                        ->label('image'),

                    Tables\Columns\TextColumn::make('title_en')
                        ->searchable()->default('---'),


                    Tables\Columns\ToggleColumn::make('status')
                        ->updateStateUsing(function ($record, $state) {
                            $record->status = $state ? StatusEnum::ACTIVE->value : StatusEnum::INACTIVE->value;
                            $record->save();
                            return $record->status;
                        }),

                    Tables\Columns\TextColumn::make('created_at')
                        ->date()->sortable()

                ])->defaultSort('created_at', 'desc')
                ->filters([
                    SelectFilter::make('status')
                        ->options(StatusEnum::class)
                ])
                ->recordActions([
                    Actions\EditAction::make(),
                ])
                ->headerActions([
                    Actions\CreateAction::make(),
                ])
                ->bulkActions([
                    Actions\BulkActionGroup::make([
                        Actions\DeleteBulkAction::make(),
                        Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListSliders::route('/'),
            'create' => Pages\CreateSlider::route('/create'),
            'edit' => Pages\EditSlider::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
