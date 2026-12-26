<?php

namespace App\Filament\Resources\Events;

use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Filament\Resources\Events\RelationManagers\AttendeesRelationManager;
use App\Models\Event;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Event Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public const STATUSES = [
        'upcoming' => 'Upcoming',
        'ongoing' => 'Ongoing',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Event Information')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')->required()->maxLength(255),

                        // RELATIONSHIP: choose which venue this event is held at.
                        // "createOptionForm" lets you add a new venue without leaving the page.
                        Select::make('venue_id')
                            ->label('Venue')
                            ->relationship('venue', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')->required(),
                                TextInput::make('city')->required(),
                                TextInput::make('capacity')->numeric()->integer()->required(),
                            ]),

                        // INPUT TYPE: RichEditor
                        RichEditor::make('description')->columnSpanFull(),
                    ]),

                Section::make('Schedule & Tickets')
                    ->columns(2)
                    ->schema([
                        // INPUT TYPE: DatePicker
                        DatePicker::make('start_date')
                            ->native(false)
                            ->required(),
                        DatePicker::make('end_date')
                            ->native(false)
                            ->afterOrEqual('start_date'),

                        Select::make('status')
                            ->options(self::STATUSES)
                            ->default('upcoming')
                            ->required(),
                        TextInput::make('ticket_price')
                            ->numeric()
                            ->prefix('₱')
                            ->minValue(0)
                            ->default(0),
                        TextInput::make('max_attendees')
                            ->numeric()
                            ->integer()
                            ->minValue(1),
                    ]),

                Section::make('Branding')
                    ->columns(2)
                    ->schema([
                        // INPUT TYPE: FileUpload
                        FileUpload::make('poster')
                            ->label('Event poster')
                            ->image()
                            ->disk('public')
                            ->directory('posters')
                            ->imageEditor()
                            ->maxSize(4096),

                        // INPUT TYPE: ColorPicker
                        ColorPicker::make('tag_color')
                            ->label('Event tag color')
                            ->default('#3b82f6'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('poster')->disk('public')->square(),
                ColorColumn::make('tag_color')->label('Tag'),
                TextColumn::make('title')->searchable()->sortable()->weight('bold'),
                // RELATIONSHIP column: venue name from the venues table
                TextColumn::make('venue.name')->label('Venue')->sortable(),
                TextColumn::make('start_date')->date('M d, Y')->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::STATUSES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'upcoming' => 'info',
                        'ongoing' => 'success',
                        'completed' => 'gray',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('ticket_price')->money('PHP')->sortable(),
                TextColumn::make('attendees_count')
                    ->counts('attendees')
                    ->label('Attendees')
                    ->sortable(),
            ])
            ->defaultSort('start_date')
            ->filters([
                SelectFilter::make('venue')
                    ->relationship('venue', 'name')
                    ->preload(),
                SelectFilter::make('status')->options(self::STATUSES),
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

    // Shows this event's attendees at the bottom of the Edit page
    public static function getRelations(): array
    {
        return [
            AttendeesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }
}
