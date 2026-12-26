<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Filament\Resources\Attendees\AttendeeResource;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

// Lists the attendees registered for an event (Event hasMany Attendees),
// shown at the bottom of the Event edit page.
class AttendeesRelationManager extends RelationManager
{
    protected static string $relationship = 'attendees';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('phone')->tel(),
                Select::make('ticket_type')->options(AttendeeResource::TICKET_TYPES)->default('regular')->required(),
                Toggle::make('checked_in'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('full_name')
            ->columns([
                TextColumn::make('full_name')->searchable(),
                TextColumn::make('email'),
                TextColumn::make('phone')->placeholder('—'),
                TextColumn::make('ticket_type')->badge(),
                ToggleColumn::make('checked_in')->label('Checked in'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
