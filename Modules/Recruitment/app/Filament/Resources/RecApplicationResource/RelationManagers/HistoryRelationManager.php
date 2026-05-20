<?php

namespace Modules\Recruitment\Filament\Resources\RecApplicationResource\RelationManagers;

use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;

class HistoryRelationManager extends RelationManager
{
    protected static string $relationship = 'histories';

    //https://github.com/filamentphp/filament/discussions/9851
    protected static bool $isLazy = false;

    protected $listeners = [
        'refresh' => '$refresh'
    ];
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('action')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('action')
            ->columns([
                Tables\Columns\TextColumn::make('action'),
                Tables\Columns\TextColumn::make('data')
                    ->label('Status & Stage')
                    ->formatStateUsing(function ($record) {
                        $beforeStage = $record->data['before']['stage'] ?? '';
                        $beforeStageStatus = $record->data['before']['status'] ?? '';
                        $stage = $record->data['value']['stage'] ?? '';
                        $status = $record->data['value']['status'] ?? '';
//                        dd($stage, $status);
                        return new HtmlString("
                        <table
                            border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse;'>
                            <tr>
                                <th colspan='2'>Before</th>
                                <th colspan='2'>After</th>
                            </tr>
                            <tr>
                                <td>Stage:</td>
                                <td>{$beforeStage}</td>
                                <td>Stage:</td>
                                <td>{$stage}</td>
                            </tr>
                            <tr>
                                <td>Status:</td>
                                <td>{$beforeStageStatus}</td>
                                <td>Status:</td>
                                <td>{$status}</td>
                            </tr>
                        </table>
                    ");
                    })
                    ->html()
                ,
                Tables\Columns\TextColumn::make('comment'),
                Tables\Columns\TextColumn::make('created_name'),
                Tables\Columns\TextColumn::make('created_at')->datetime(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
//                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
//                Tables\Actions\EditAction::make(),
//                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
//                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
