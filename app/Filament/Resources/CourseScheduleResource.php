<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseScheduleResource\Pages;
use App\Filament\Resources\CourseScheduleResource\RelationManagers;
use App\Models\CourseSchedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CourseScheduleResource extends Resource
{
    protected static ?string $model = CourseSchedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //input course_id
                Forms\Components\Select::make('course_id')
                    ->relationship('course', 'name')
                    ->label('mata pelajaran')
                    ->searchable()
                    ->preload()
                    ->required(),

                //input semester_id
                Forms\Components\Select::make('semester_id')
                    ->relationship('semester', 'name')
                    ->label('semester')
                    ->searchable()
                    ->preload()
                    ->required(),

                //input day
                Forms\Components\Select::make('day')
                    ->label('hari')
                    ->options([
                        'monday' => 'senin',
                        'tuesday' => 'selasa',
                        'wednesday' => 'rabu',
                        'thursday' => 'kamis',
                        'friday' => 'jumat',
                        'saturday' => 'sabtu',
                        'sunday' => 'minggu',
                    ])
                    ->required(),

                //input start_time
                Forms\Components\TimePicker::make('start_time')
                    ->label('waktu mulai')
                    ->required(),

                //input end_time
                Forms\Components\TimePicker::make('end_time')
                    ->label('waktu selesai')
                    ->required(),

                //input room
                Forms\Components\TextInput::make('room')
                    ->label('ruangan')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('course.name')
                    ->label('mata pelajaran')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('semester.name')
                    ->label('semester')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('day')
                    ->label('hari')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('start_time')
                    ->label('waktu mulai')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('end_time')
                    ->label('waktu selesai')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('room')
                    ->label('ruangan')
                    ->sortable()
                    ->searchable(),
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
            'index' => Pages\ListCourseSchedules::route('/'),
            'create' => Pages\CreateCourseSchedule::route('/create'),
            'edit' => Pages\EditCourseSchedule::route('/{record}/edit'),
        ];
    }
}
