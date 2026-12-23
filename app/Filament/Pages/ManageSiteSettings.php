<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use App\Rules\SiteRelativeOrHttpUrl;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Livewire\Attributes\Locked;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSiteSettings extends Page
{
    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    #[Locked]
    public ?SiteSetting $siteSetting = null;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Global Site Settings';

    protected static ?string $title = 'Global Site Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'global-site-settings';

    public function mount(): void
    {
        $this->siteSetting = SiteSetting::query()->findOrFail(SiteSetting::SINGLETON_ID);

        $this->form->fill($this->siteSetting->attributesToArray());
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema
            ->operation('edit')
            ->model($this->siteSetting)
            ->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Branding')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('site_name')
                                    ->label('Site name')
                                    ->maxLength(255),
                                TextInput::make('logo_link')
                                    ->label('Logo link')
                                    ->required()
                                    ->rules([
                                        'string',
                                        new SiteRelativeOrHttpUrl,
                                    ])
                                    ->maxLength(2048)
                                    ->helperText('Enter a relative path such as / or an absolute HTTP(S) URL.'),
                                FileUpload::make('header_logo')
                                    ->label('Header logo')
                                    ->image()
                                    ->disk('public')
                                    ->directory('settings/branding')
                                    ->visibility('public')
                                    ->acceptedFileTypes([
                                        'image/png',
                                        'image/jpeg',
                                        'image/webp',
                                    ])
                                    ->maxSize(5120),
                                FileUpload::make('footer_logo')
                                    ->label('Footer logo')
                                    ->image()
                                    ->disk('public')
                                    ->directory('settings/branding')
                                    ->visibility('public')
                                    ->acceptedFileTypes([
                                        'image/png',
                                        'image/jpeg',
                                        'image/webp',
                                    ])
                                    ->maxSize(5120),
                                FileUpload::make('favicon')
                                    ->disk('public')
                                    ->directory('settings/branding')
                                    ->visibility('public')
                                    ->acceptedFileTypes([
                                        'image/png',
                                        'image/x-icon',
                                        'image/vnd.microsoft.icon',
                                    ])
                                    ->maxSize(1024),
                            ]),
                    ]),
                Section::make('Contact & Footer')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('contact_email')
                                    ->label('Contact email')
                                    ->type('email')
                                    ->rules(['nullable', 'email:rfc'])
                                    ->maxLength(255),
                                TextInput::make('contact_phone')
                                    ->label('Contact phone')
                                    ->maxLength(255),
                                TextInput::make('whatsapp_number')
                                    ->label('WhatsApp number')
                                    ->maxLength(255),
                                Textarea::make('address')
                                    ->maxLength(2000)
                                    ->rows(4),
                                Textarea::make('footer_description')
                                    ->label('Footer description')
                                    ->maxLength(2000)
                                    ->rows(4)
                                    ->columnSpanFull(),
                                Textarea::make('copyright_text')
                                    ->label('Copyright text')
                                    ->maxLength(500)
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),
                    ]),
                Section::make('Social Links')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('facebook_url')
                                    ->label('Facebook URL')
                                    ->type('url')
                                    ->rules(['nullable', 'url:http,https'])
                                    ->maxLength(2048),
                                TextInput::make('instagram_url')
                                    ->label('Instagram URL')
                                    ->type('url')
                                    ->rules(['nullable', 'url:http,https'])
                                    ->maxLength(2048),
                                TextInput::make('linkedin_url')
                                    ->label('LinkedIn URL')
                                    ->type('url')
                                    ->rules(['nullable', 'url:http,https'])
                                    ->maxLength(2048),
                                TextInput::make('youtube_url')
                                    ->label('YouTube URL')
                                    ->type('url')
                                    ->rules(['nullable', 'url:http,https'])
                                    ->maxLength(2048),
                            ]),
                    ]),
                Section::make('Default SEO')
                    ->schema([
                        TextInput::make('default_meta_title')
                            ->label('Default meta title')
                            ->maxLength(255),
                        Textarea::make('default_meta_description')
                            ->label('Default meta description')
                            ->maxLength(1000)
                            ->rows(5),
                        FileUpload::make('default_og_image')
                            ->label('Default Open Graph image')
                            ->image()
                            ->disk('public')
                            ->directory('settings/seo')
                            ->visibility('public')
                            ->acceptedFileTypes([
                                'image/png',
                                'image/jpeg',
                                'image/webp',
                            ])
                            ->maxSize(5120),
                    ]),
            ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $this->siteSetting->update($data);

        Notification::make()
            ->success()
            ->title('Site settings saved')
            ->send();
    }

    /**
     * @return array<Action | ActionGroup>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save changes')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getFormContentComponent(),
            ]);
    }

    public function getFormContentComponent(): Component
    {
        return Form::make([EmbeddedSchema::make('form')])
            ->id('form')
            ->livewireSubmitHandler('save')
            ->footer([
                Actions::make($this->getFormActions())
                    ->alignment($this->getFormActionsAlignment())
                    ->fullWidth($this->hasFullWidthFormActions())
                    ->sticky($this->areFormActionsSticky())
                    ->key('form-actions'),
            ]);
    }

    protected function hasFullWidthFormActions(): bool
    {
        return false;
    }
}
