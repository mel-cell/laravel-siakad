<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Filament\Resources\StudentResource\RelationManagers;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name', fn (Builder $query) => $query->where('role', 'student'))
                    ->label('akun siswa')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\TextInput::make('nis')->label('NIS/NISN')->required()->unique(ignoreRecord: true),
                Forms\Components\Select::make('department')->label('jurusan')->options([
                    'RPL' => 'rekayasa perangkat lunak',
                    'TKJ' => 'Teknik Komputer Jaringan',
                    'DKV' => 'Desain Komunikasi Visual',
                    'AKL' => 'Akuntansi',
                ])->required(),

                Forms\Components\TextInput::make('class_group')->label('kelas')->placeholder('contoh: XII RPL 1')->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label('nama siswa')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('nis')->label('NIS/NISN')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('department')->label('jurusan')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('class_group')->label('kelas')->sortable()->searchable(),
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
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }
}
