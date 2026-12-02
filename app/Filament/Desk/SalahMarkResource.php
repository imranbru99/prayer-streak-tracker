<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SalahMarkResource\Pages;
use App\Models\SalahMark;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalahMarkResource extends Resource
{
    protected static ?string $model = SalahMark::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';

    protected static ?string $navigationLabel = 'Streak';

    protected static ?string $modelLabel = 'Prayer Streak Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('day_label')->label('Day')->required()->maxLength(180),
                Forms\Components\DatePicker::make('prayed_on')->label('Date'),
                Forms\Components\Select::make('fajr_state')->label('Fajr')->options(['on_time' => 'On Time', 'made_up' => 'Made Up', 'missed' => 'Missed'])->required(),
                Forms\Components\Select::make('dhuhr_state')->label('Dhuhr')->options(['on_time' => 'On Time', 'made_up' => 'Made Up', 'missed' => 'Missed'])->required(),
                Forms\Components\Select::make('asr_state')->label('Asr')->options(['on_time' => 'On Time', 'made_up' => 'Made Up', 'missed' => 'Missed'])->required(),
                Forms\Components\Select::make('maghrib_state')->label('Maghrib')->options(['on_time' => 'On Time', 'made_up' => 'Made Up', 'missed' => 'Missed'])->required(),
                Forms\Components\Select::make('isha_state')->label('Isha')->options(['on_time' => 'On Time', 'made_up' => 'Made Up', 'missed' => 'Missed'])->required(),
                Forms\Components\TextInput::make('on_time_count')->label('On time')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('day_label')->label('Day')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prayed_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('fajr_state')->label('Fajr')->badge()->searchable(),
                Tables\Columns\TextColumn::make('dhuhr_state')->label('Dhuhr')->badge()->searchable(),
                Tables\Columns\TextColumn::make('asr_state')->label('Asr')->badge()->searchable(),
                Tables\Columns\TextColumn::make('maghrib_state')->label('Maghrib')->badge()->searchable(),
                Tables\Columns\TextColumn::make('isha_state')->label('Isha')->badge()->searchable(),
                Tables\Columns\TextColumn::make('on_time_count')->label('On time')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
