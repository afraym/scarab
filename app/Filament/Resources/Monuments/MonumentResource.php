<?php

namespace App\Filament\Resources\Monuments;

use App\Filament\Resources\Monuments\Pages\ManageMonuments;
use App\Models\Monument;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use App\Filament\Support\Uploads;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class MonumentResource extends Resource
{
    protected static ?string $model = Monument::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required(),
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Select::make('region')->required()->options([
                'cairo' => 'Cairo',
                'luxor' => 'Luxor',
                'aswan' => 'Aswan',
                'nile' => 'Along the Nile',
            ]),
            TextInput::make('place'),
            TextInput::make('sort_order')->numeric()->default(0),
            Toggle::make('is_published')->default(true),
            Uploads::image('image', 'monuments')->required()->columnSpanFull(),
            Textarea::make('summary')->rows(3),
            Repeater::make('see')->simple(TextInput::make('value'))->label('What to see'),
            Repeater::make('tips')->simple(TextInput::make('value'))->label('Tips'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')->searchable(),
                TextColumn::make('region')->badge(),
                TextColumn::make('place'),
                IconColumn::make('is_published')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMonuments::route('/'),
        ];
    }
}
