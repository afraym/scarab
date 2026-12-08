<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('title')->required()->columnSpanFull(),
                TextInput::make('slug')->required()->unique(ignoreRecord: true),
                Select::make('category')->options([
                    'planning' => 'Planning',
                    'nile' => 'Nile',
                    'culture' => 'Culture',
                    'desert' => 'Desert',
                ]),
                TextInput::make('date_label')->label('Date label'),
                Toggle::make('is_published')->default(true),
                DateTimePicker::make('published_at'),
                Uploads::image('image', 'posts')->required()->columnSpanFull(),
                Textarea::make('excerpt')->rows(3)->columnSpanFull(),
                Repeater::make('body')
                    ->schema([
                        Select::make('type')->options([
                            'p' => 'Paragraph',
                            'h2' => 'Heading',
                            'ul' => 'Bullet list',
                        ])->required()->default('p'),
                        Textarea::make('text')->rows(3)->required()->helperText('For lists, separate items with a new line.'),
                    ])
                    ->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                TextColumn::make('title')->searchable()->limit(45),
                TextColumn::make('category')->badge(),
                TextColumn::make('date_label'),
                IconColumn::make('is_published')->boolean(),
                TextColumn::make('published_at')->date(),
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
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
