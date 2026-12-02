<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MemoryVerseResource\Pages;
use App\Models\MemoryVerse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MemoryVerseResource extends Resource
{
    protected static ?string $model = MemoryVerse::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';

    protected static ?string $navigationLabel = 'Memory';

    protected static ?string $modelLabel = 'Bible Memory Verses';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('verse_ref')->label('Verse')->required()->maxLength(180),
                Forms\Components\DatePicker::make('clean_on')->label('Recited clean'),
                Forms\Components\Select::make('translation')->label('Translation')->options(['kjv' => 'Kjv', 'esv' => 'Esv', 'niv' => 'Niv', 'nrsv' => 'Nrsv'])->required(),
                Forms\Components\TextInput::make('attempts')->label('Attempts')->numeric(),
                Forms\Components\Toggle::make('clean')->label('Clean recitation'),
                Forms\Components\TextInput::make('pack_name')->label('Pack')->required()->maxLength(180),
                Forms\Components\Textarea::make('stumble')->label('Where you stumbled')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('verse_ref')->label('Verse')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('clean_on')->label('Recited clean')->date()->sortable(),
                Tables\Columns\TextColumn::make('translation')->label('Translation')->badge()->searchable(),
                Tables\Columns\TextColumn::make('attempts')->label('Attempts')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('clean')->label('Clean recitation')->boolean(),
                Tables\Columns\TextColumn::make('pack_name')->label('Pack')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stumble')->label('Where you stumbled')->limit(40)->toggleable(),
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
