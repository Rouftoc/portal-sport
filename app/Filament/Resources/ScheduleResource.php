<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScheduleResource\Pages;
use App\Models\Schedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Match Details')
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->relationship('category', 'name')
                            ->required(),
                        Forms\Components\TextInput::make('competition')
                            ->label('Nama Kompetisi')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('venue')
                            ->label('Tempat Pertandingan')
                            ->maxLength(255),
                        Forms\Components\DateTimePicker::make('match_datetime')
                            ->label('Waktu Pertandingan')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Teams')
                    ->schema([
                        Forms\Components\TextInput::make('team_a_name')
                            ->label('Nama Tim A')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('team_a_logo')
                            ->label('Logo Tim A')
                            ->image()
                            ->directory('logos')
                            ->nullable(),
                        Forms\Components\TextInput::make('team_b_name')
                            ->label('Nama Tim B')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('team_b_logo')
                            ->label('Logo Tim B')
                            ->image()
                            ->directory('logos')
                            ->nullable(),
                    ])->columns(2),

                Forms\Components\Section::make('Status & Score')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'upcoming' => 'Upcoming',
                                'live' => 'Live',
                                'finished' => 'Finished',
                            ])
                            ->default('upcoming')
                            ->required(),
                        Forms\Components\TextInput::make('score_a')
                            ->label('Skor Tim A')
                            ->numeric(),
                        Forms\Components\TextInput::make('score_b')
                            ->label('Skor Tim B')
                            ->numeric(),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('category.name')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('team_a_name')
                    ->label('Pertandingan')
                    ->description(fn(Schedule $record): string => "vs " . $record->team_b_name)
                    ->searchable(['team_a_name', 'team_b_name']),

                Tables\Columns\TextColumn::make('match_datetime')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')->badge() 
                    ->badge()
                    ->colors([
                        'warning' => 'upcoming',
                        'danger' => 'live',
                        'success' => 'finished',
                    ]),
                Tables\Columns\TextColumn::make('competition'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSchedules::route('/'),
            'create' => Pages\CreateSchedule::route('/create'),
            'edit' => Pages\EditSchedule::route('/{record}/edit'),
        ];
    }
}
