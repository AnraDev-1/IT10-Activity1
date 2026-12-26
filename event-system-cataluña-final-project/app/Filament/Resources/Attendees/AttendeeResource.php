<?php

namespace App\Filament\Resources\Attendees;

use App\Filament\Resources\Attendees\Pages\CreateAttendee;
use App\Filament\Resources\Attendees\Pages\EditAttendee;
use App\Filament\Resources\Attendees\Pages\ListAttendees;
use App\Models\Attendee;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use UnitEnum;

class AttendeeResource extends Resource
{
    protected static ?string $model = Attendee::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static string|UnitEnum|null $navigationGroup = 'Event Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'full_name';

    public const TICKET_TYPES = [
        'regular' => 'Regular',
        'vip' => 'VIP',
        'student' => 'Student',
    ];

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Registration')
                    ->columns(2)
                    ->schema([
                        // RELATIONSHIP: choose the event this attendee is registering for
                        Select::make('event_id')
                            ->label('Event')
                            ->relationship('event', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('ticket_type')
                            ->options(self::TICKET_TYPES)
                            ->default('regular')
                            ->required(),
                        TextInput::make('full_name')->required()->maxLength(255),
                        TextInput::make('email')->email()->required(),
                        TextInput::make('phone')->tel(),
                        Toggle::make('checked_in')
                            ->label('Checked in')
                            ->inline(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->searchable()->sortable(),
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('phone')->placeholder('—'),
                // RELATIONSHIP column: event title from the events table
                TextColumn::make('event.title')->label('Event')->sortable(),
                TextColumn::make('ticket_type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::TICKET_TYPES[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'vip' => 'warning',
                        'student' => 'info',
                        default => 'gray',
                    }),
                // Can be switched on/off right from the table
                ToggleColumn::make('checked_in')->label('Checked in'),
                TextColumn::make('created_at')->label('Registered')->date('M d, Y')->sortable(),
            ])
            ->filters([
                SelectFilter::make('event')
                    ->relationship('event', 'title')
                    ->preload(),
                SelectFilter::make('ticket_type')->options(self::TICKET_TYPES),
                TernaryFilter::make('checked_in')->label('Checked in'),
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
            'index' => ListAttendees::route('/'),
            'create' => CreateAttendee::route('/create'),
            'edit' => EditAttendee::route('/{record}/edit'),
        ];
    }
}
