<?php

namespace App\Filament\Resources\Settings;

use App\Filament\Resources\Settings\Pages\ManageSettings;
use App\Filament\Support\Uploads;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 99;

    protected static ?string $navigationLabel = 'Raw settings';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $recordTitleAttribute = 'key';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('group')->options([
                'general' => 'General',
                'contact' => 'Contact',
                'hero' => 'Hero',
                'social' => 'Social',
            ])->required()->default('general'),
            TextInput::make('key')->required()->unique(ignoreRecord: true),
            TextInput::make('label'),
            Select::make('type')
                ->options([
                    'text' => 'Text',
                    'textarea' => 'Textarea',
                    'image' => 'Image upload',
                    'boolean' => 'Boolean',
                ])
                ->default('text')
                ->live()
                ->required(),
            TextInput::make('value')
                ->visible(fn (Get $get): bool => $get('type') === 'text'),
            Textarea::make('value')
                ->rows(3)
                ->visible(fn (Get $get): bool => $get('type') === 'textarea'),
            Uploads::image('value', 'settings', 'Image')
                ->visible(fn (Get $get): bool => $get('type') === 'image'),
            Toggle::make('value')
                ->visible(fn (Get $get): bool => $get('type') === 'boolean'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('group')->badge(),
                TextColumn::make('label')->placeholder(fn (Setting $record) => $record->key),
                TextColumn::make('key')->searchable(),
                TextColumn::make('type')->badge(),
                TextColumn::make('value')->limit(40),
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
            'index' => ManageSettings::route('/'),
        ];
    }
}
