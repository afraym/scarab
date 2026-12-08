<?php

namespace App\Filament\Resources\Inquiries;

use App\Filament\Resources\Inquiries\Pages\EditInquiry;
use App\Filament\Resources\Inquiries\Pages\ListInquiries;
use App\Filament\Resources\Inquiries\Pages\ViewInquiry;
use App\Models\Inquiry;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInbox;

    protected static string|UnitEnum|null $navigationGroup = 'Sales';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'ref';

    protected static ?string $navigationLabel = 'Bookings & Messages';

    public static function getNavigationBadge(): ?string
    {
        $count = Inquiry::query()->where('status', 'new')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Request')->columns(2)->schema([
                TextInput::make('ref')->disabled(),
                Select::make('type')->options([
                    'booking' => 'Booking',
                    'contact' => 'Contact',
                ])->disabled(),
                Select::make('status')->options([
                    'new' => 'New',
                    'contacted' => 'Contacted',
                    'quoted' => 'Quoted',
                    'closed' => 'Closed',
                ])->required(),
                TextInput::make('name')->disabled(),
                TextInput::make('email')->disabled(),
                TextInput::make('phone')->disabled(),
                TextInput::make('country')->disabled(),
                TextInput::make('style')->disabled(),
                TextInput::make('boat')->disabled(),
                TextInput::make('days')->disabled(),
                TextInput::make('tour_title')->label('Tour')->disabled(),
                TextInput::make('adults')->disabled(),
                TextInput::make('children')->disabled(),
                TextInput::make('estimate')->prefix('$')->disabled(),
                Textarea::make('notes')->disabled()->columnSpanFull(),
                Textarea::make('admin_notes')->rows(4)->columnSpanFull()->label('Internal notes'),
            ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Inquiry')->columns(2)->schema([
                TextEntry::make('ref'),
                TextEntry::make('status')->badge(),
                TextEntry::make('type')->badge(),
                TextEntry::make('tour_title')->label('Tour'),
                TextEntry::make('name'),
                TextEntry::make('email'),
                TextEntry::make('phone'),
                TextEntry::make('country'),
                TextEntry::make('adults'),
                TextEntry::make('children'),
                TextEntry::make('estimate')->money('USD'),
                TextEntry::make('party_summary')
                    ->label('Party breakdown')
                    ->state(fn (Inquiry $record): string => $record->partySummary() ?: '—')
                    ->columnSpanFull(),
                TextEntry::make('notes')->columnSpanFull(),
                TextEntry::make('admin_notes')->columnSpanFull(),
                TextEntry::make('created_at')->dateTime(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('ref')->searchable()->sortable(),
                TextColumn::make('type')->badge(),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                    'new' => 'warning',
                    'contacted' => 'info',
                    'quoted' => 'success',
                    'closed' => 'gray',
                    default => 'gray',
                }),
                TextColumn::make('tour_title')->label('Tour')->limit(28)->toggleable(),
                TextColumn::make('name')->searchable(),
                TextColumn::make('adults')->label('Adults'),
                TextColumn::make('children')->label('Children'),
                TextColumn::make('estimate')->money('USD')->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'new' => 'New',
                    'contacted' => 'Contacted',
                    'quoted' => 'Quoted',
                    'closed' => 'Closed',
                ]),
                SelectFilter::make('type')->options([
                    'booking' => 'Booking',
                    'contact' => 'Contact',
                ]),
            ])
            ->recordActions([
                ViewAction::make(),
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
            'index' => ListInquiries::route('/'),
            'view' => ViewInquiry::route('/{record}'),
            'edit' => EditInquiry::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
