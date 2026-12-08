<?php

namespace App\Filament\Resources\CruiseTypes;

use App\Filament\Resources\CruiseTypes\Pages\ManageCruiseTypes;
use App\Models\CruiseType;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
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

class CruiseTypeResource extends Resource
{
    protected static ?string $model = CruiseType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Nile boat types';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required(),
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            TextInput::make('sort_order')->numeric()->default(0),
            Toggle::make('is_published')->default(true),
            Uploads::image('image', 'cruises')->required()->columnSpanFull(),
            Textarea::make('lead')->rows(3),
            Select::make('boats')->multiple()->options([
                'standard' => 'Standard',
                'luxury' => 'Luxury',
                'dahabiya' => 'Dahabiya',
                'sandal' => 'Sandal',
                'felucca' => 'Felucca',
            ]),
            Repeater::make('points')->simple(TextInput::make('value')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')->searchable(),
                TextColumn::make('slug'),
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
            'index' => ManageCruiseTypes::route('/'),
        ];
    }
}
