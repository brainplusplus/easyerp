<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResCompanySequenceNumberResource\Pages;
use App\Filament\Resources\ResCompanySequenceNumberResource\RelationManagers;
use App\Models\Resources\ResCompanySequenceNumber;
use App\Traits\Resources\GeneratesCleanModelLabel;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResCompanySequenceNumberResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = ResCompanySequenceNumber::class;

    protected static ?string $navigationGroup = 'Configuration - Company';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('company_id'),
                Forms\Components\TextInput::make('company_row'),
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(20),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(100),
                Forms\Components\TextInput::make('numbering_default')
                    ->maxLength(100),
                Forms\Components\TextInput::make('module_id'),
                Forms\Components\TextInput::make('module_row'),
                Forms\Components\TextInput::make('prefix')
                    ->maxLength(50),
                Forms\Components\TextInput::make('suffix')
                    ->maxLength(50),
                Forms\Components\TextInput::make('step_sequence')
                    ->required()
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make('next_sequence')
                    ->required()
                    ->numeric()
                    ->default(1),
                Forms\Components\TextInput::make('digit_size')
                    ->required()
                    ->numeric()
                    ->default(5),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID'),
                Tables\Columns\TextColumn::make('company_id'),
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('numbering_default')
                    ->searchable(),
                Tables\Columns\TextColumn::make('module_id'),
                Tables\Columns\TextColumn::make('prefix')
                    ->searchable(),
                Tables\Columns\TextColumn::make('suffix')
                    ->searchable(),
                Tables\Columns\TextColumn::make('step_sequence')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('next_sequence')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('digit_size')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListResCompanySequenceNumbers::route('/'),
            'create' => Pages\CreateResCompanySequenceNumber::route('/create'),
            'view' => Pages\ViewResCompanySequenceNumber::route('/{record}'),
            'edit' => Pages\EditResCompanySequenceNumber::route('/{record}/edit'),
        ];
    }
}
