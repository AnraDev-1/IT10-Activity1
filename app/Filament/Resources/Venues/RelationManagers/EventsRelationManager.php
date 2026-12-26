<?php

namespace App\Filament\Resources\Venues\RelationManagers;

use App\Filament\Resources\Events\EventResource;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

// Lists the events held at a venue (Venue hasMany Events),
// shown at the bottom of the Venue edit page.
class EventsRelationManager extends RelationManager
{
    protected static string $relationship = 'events';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required(),
                DatePicker::make('start_date')->native(false)->required(),
                Select::make('status')->options(EventResource::STATUSES)->default('upcoming')->required(),
                TextInput::make('ticket_price')->numeric()->prefix('₱')->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                ColorColumn::make('tag_color')->label('Tag'),
                TextColumn::make('title')->searchable(),
                TextColumn::make('start_date')->date('M d, Y'),
                TextColumn::make('status')->badge(),
                TextColumn::make('ticket_price')->money('PHP'),
                TextColumn::make('attendees_count')->counts('attendees')->label('Attendees'),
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
