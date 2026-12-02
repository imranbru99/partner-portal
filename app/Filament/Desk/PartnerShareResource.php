<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PartnerShareResource\Pages;
use App\Models\PartnerShare;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PartnerShareResource extends Resource
{
    protected static ?string $model = PartnerShare::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Partner portal';

    protected static ?string $modelLabel = 'Partner Portal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('partner')->label('Partner')->required()->maxLength(180),
                Forms\Components\TextInput::make('deal')->label('Deal')->required()->maxLength(180),
                Forms\Components\Toggle::make('open')->label('Open'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('partner')->label('Partner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('deal')->label('Deal')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('open')->label('Open')->boolean(),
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
