<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WeekSlotResource\Pages;
use App\Models\WeekSlot;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WeekSlotResource extends Resource
{
    protected static ?string $model = WeekSlot::class;

    protected static ?string $navigationIcon = 'heroicon-o-table-cells';

    protected static ?string $navigationLabel = 'Week';

    protected static ?string $modelLabel = 'Weekly Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('week_theme')->label('Week theme')->required()->maxLength(180),
                Forms\Components\Select::make('day_name')->label('Day')->options(['mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri', 'sat' => 'Sat', 'sun' => 'Sun'])->required(),
                Forms\Components\TextInput::make('block')->label('Block')->required()->maxLength(180),
                Forms\Components\Toggle::make('done')->label('Done'),
                Forms\Components\Textarea::make('review')->label('Sunday review')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_theme')->label('Week theme')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('day_name')->label('Day')->badge()->searchable(),
                Tables\Columns\TextColumn::make('block')->label('Block')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('done')->label('Done')->boolean(),
                Tables\Columns\TextColumn::make('review')->label('Sunday review')->limit(40)->toggleable(),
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
