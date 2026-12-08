<?php

namespace App\Filament\Pages;

use App\Filament\Support\Uploads;
use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageWebsiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Website settings';

    protected static ?string $title = 'Website settings';

    protected static ?string $slug = 'website-settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'site_name' => Setting::getValue('site_name', 'Scarab Tours Egypt'),
            'email' => Setting::getValue('email', ''),
            'phone' => Setting::getValue('phone', ''),
            'phone_href' => Setting::getValue('phone_href', ''),
            'whatsapp' => Setting::getValue('whatsapp', ''),
            'city' => Setting::getValue('city', ''),
            'address' => Setting::getValue('address', ''),
            'hero_mode' => Setting::getValue('hero_mode', 'auto'),
            'hero_image' => $this->storagePath(Setting::getValue('hero_image')),
            'hero_title' => Setting::getValue('hero_title', ''),
            'hero_lead' => Setting::getValue('hero_lead', ''),
            'facebook' => Setting::getValue('facebook', ''),
            'instagram' => Setting::getValue('instagram', ''),
            'youtube' => Setting::getValue('youtube', ''),
        ]);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Contact')->columns(2)->schema([
                TextInput::make('site_name')->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('phone')->required(),
                TextInput::make('phone_href')->label('Phone link'),
                TextInput::make('whatsapp')->helperText('Digits only, with country code'),
                TextInput::make('city'),
                TextInput::make('address')->columnSpanFull(),
            ]),
            Section::make('Homepage hero')->columns(2)->schema([
                Select::make('hero_mode')->options([
                    'auto' => 'Auto',
                    'image' => 'Image only',
                    'video' => 'Video only',
                ])->required(),
                Uploads::image('hero_image', 'settings', 'Hero image')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('hero_title')->columnSpanFull(),
                Textarea::make('hero_lead')->rows(2)->columnSpanFull(),
            ]),
            Section::make('Social links')->schema([
                TextInput::make('facebook')->url()->nullable(),
                TextInput::make('instagram')->url()->nullable(),
                TextInput::make('youtube')->url()->nullable(),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')
                            ->label('Save settings')
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ])->key('form-actions'),
                ]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        $map = [
            'site_name' => ['group' => 'general', 'label' => 'Site name', 'type' => 'text'],
            'email' => ['group' => 'contact', 'label' => 'Email', 'type' => 'text'],
            'phone' => ['group' => 'contact', 'label' => 'Phone', 'type' => 'text'],
            'phone_href' => ['group' => 'contact', 'label' => 'Phone href', 'type' => 'text'],
            'whatsapp' => ['group' => 'contact', 'label' => 'WhatsApp', 'type' => 'text'],
            'city' => ['group' => 'contact', 'label' => 'City', 'type' => 'text'],
            'address' => ['group' => 'contact', 'label' => 'Address', 'type' => 'text'],
            'hero_mode' => ['group' => 'hero', 'label' => 'Hero mode', 'type' => 'text'],
            'hero_image' => ['group' => 'hero', 'label' => 'Hero image', 'type' => 'image'],
            'hero_title' => ['group' => 'hero', 'label' => 'Hero title', 'type' => 'text'],
            'hero_lead' => ['group' => 'hero', 'label' => 'Hero lead', 'type' => 'textarea'],
            'facebook' => ['group' => 'social', 'label' => 'Facebook', 'type' => 'text'],
            'instagram' => ['group' => 'social', 'label' => 'Instagram', 'type' => 'text'],
            'youtube' => ['group' => 'social', 'label' => 'YouTube', 'type' => 'text'],
        ];

        foreach ($map as $key => $meta) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'group' => $meta['group'],
                    'label' => $meta['label'],
                    'type' => $meta['type'],
                    'value' => $state[$key] ?? null,
                ]
            );
        }

        Setting::forgetCache();

        Notification::make()->title('Settings saved')->success()->send();
    }

    protected function storagePath(mixed $path): mixed
    {
        if (! is_string($path) || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'assets/')) {
            return null;
        }

        return $path;
    }
}
