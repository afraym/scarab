<?php

namespace App\Filament\Resources\Tours;

use App\Filament\Resources\Tours\Pages\CreateTour;
use App\Filament\Resources\Tours\Pages\EditTour;
use App\Filament\Resources\Tours\Pages\ListTours;
use App\Models\Tour;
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
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class TourResource extends Resource
{
    protected static ?string $model = Tour::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMap;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basics')->columns(2)->schema([
                    TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                    TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                    Select::make('category')->required()->options([
                        'nile' => 'Nile cruise',
                        'monuments' => 'Monuments',
                        'desert' => 'Desert',
                        'journey' => 'Journey',
                    ]),
                    TextInput::make('stay_label')
                        ->label('Stay')
                        ->placeholder('Hotel, boat, camp...')
                        ->maxLength(255)
                        ->helperText('Optional. Type a hotel, a boat, a camp, or anything else. Leave empty if this tour has none.'),
                    TextInput::make('days_label')->maxLength(50),
                    TextInput::make('days')->numeric()->minValue(1)->maxValue(30)->default(1),
                    TextInput::make('price')
                        ->label('Adult price')
                        ->numeric()
                        ->prefix('$')
                        ->required()
                        ->helperText('Price per adult for this tour.'),
                    TextInput::make('home_order')->numeric()->default(99),
                    Toggle::make('is_featured')->inline(false),
                    Toggle::make('is_published')->default(true)->inline(false),
                    Uploads::image('image', 'tours', 'Cover image')
                        ->required()
                        ->helperText('Main image on cards and the top of the gallery.')
                        ->columnSpanFull(),
                    Uploads::gallery('gallery', 'tours/gallery')
                        ->columnSpanFull(),
                    Textarea::make('summary')->rows(3)->columnSpanFull(),
                    Select::make('places')
                        ->multiple()
                        ->options([
                            'cairo' => 'Cairo',
                            'luxor' => 'Luxor',
                            'aswan' => 'Aswan',
                            'nile' => 'Nile',
                            'desert' => 'Desert',
                            'bahariya' => 'Bahariya',
                            'farafra' => 'White Desert',
                            'siwa' => 'Siwa',
                            'hurghada' => 'Red Sea',
                        ])
                        ->columnSpanFull(),
                ]),
                Section::make('Child prices by age')
                    ->description('Add age ranges the guest can choose when booking. Example: 2–5 years, 6–11 years.')
                    ->schema([
                        Repeater::make('child_prices')
                            ->label('Age brackets')
                            ->schema([
                                TextInput::make('label')
                                    ->placeholder('e.g. Child 2–5 years')
                                    ->maxLength(80)
                                    ->columnSpan(2),
                                TextInput::make('age_from')
                                    ->label('From age')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(17)
                                    ->required(),
                                TextInput::make('age_to')
                                    ->label('To age')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(17)
                                    ->required(),
                                TextInput::make('price')
                                    ->label('Price')
                                    ->numeric()
                                    ->prefix('$')
                                    ->required(),
                            ])
                            ->columns(5)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => ($state['label'] ?? null)
                                ?: (isset($state['age_from'], $state['age_to'])
                                    ? "Ages {$state['age_from']}–{$state['age_to']}"
                                    : null))
                            ->columnSpanFull(),
                    ]),
                Section::make('Details')->schema([
                    Repeater::make('highlights')->simple(TextInput::make('value'))->columnSpanFull(),
                    Repeater::make('included')->simple(TextInput::make('value'))->columnSpanFull(),
                    Repeater::make('excluded')->simple(TextInput::make('value'))->columnSpanFull(),
                    Repeater::make('itinerary')
                        ->schema([
                            TextInput::make('title')->required(),
                            Textarea::make('body')->rows(2)->required(),
                        ])
                        ->columns(1)
                        ->columnSpanFull(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('home_order')
            ->columns([
                ImageColumn::make('image')->disk('public')->square(),
                TextColumn::make('title')->searchable()->sortable()->limit(40),
                TextColumn::make('category')->badge()->sortable(),
                TextColumn::make('days_label')->label('Length'),
                TextColumn::make('price')->money('USD')->sortable(),
                IconColumn::make('is_featured')->boolean()->label('Featured'),
                IconColumn::make('is_published')->boolean()->label('Live'),
            ])
            ->filters([
                SelectFilter::make('category')->options([
                    'nile' => 'Nile',
                    'monuments' => 'Monuments',
                    'desert' => 'Desert',
                    'journey' => 'Journey',
                ]),
                TernaryFilter::make('is_featured'),
                TernaryFilter::make('is_published'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTours::route('/'),
            'create' => CreateTour::route('/create'),
            'edit' => EditTour::route('/{record}/edit'),
        ];
    }
}
