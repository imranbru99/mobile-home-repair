<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WorkOrderResource\Pages;
use App\Models\Customer;
use App\Models\Project;
use App\Models\User;
use App\Models\WorkOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WorkOrderResource extends Resource
{
    protected static ?string $model = WorkOrder::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Operations';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('wo_number')->required()->unique(ignoreRecord: true)->maxLength(40),
            Forms\Components\TextInput::make('title')->required()->maxLength(180)->columnSpan(2),
            Forms\Components\Select::make('customer_id')->options(fn () => Customer::query()->pluck('name', 'id'))->searchable()->required(),
            Forms\Components\Select::make('project_id')->options(fn () => Project::query()->pluck('title', 'id'))->searchable(),
            Forms\Components\Select::make('assigned_to')->label('Assignee')->options(fn () => User::query()->pluck('name', 'id'))->searchable(),
            Forms\Components\Select::make('priority')->options([
                'low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent',
            ])->required(),
            Forms\Components\Select::make('status')->options([
                'open' => 'Open', 'scheduled' => 'Scheduled', 'in_progress' => 'In progress',
                'blocked' => 'Blocked', 'done' => 'Done', 'cancelled' => 'Cancelled',
            ])->required(),
            Forms\Components\DateTimePicker::make('scheduled_for'),
            Forms\Components\DateTimePicker::make('completed_at'),
            Forms\Components\TagsInput::make('checklist')->placeholder('Add checklist item')->columnSpanFull(),
            Forms\Components\Textarea::make('notes')->rows(3)->columnSpanFull(),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('wo_number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('title')->limit(36)->searchable(),
                Tables\Columns\TextColumn::make('customer.name'),
                Tables\Columns\TextColumn::make('priority')->badge()
                    ->color(fn (string $state) => match ($state) {
                        'urgent' => 'danger', 'high' => 'warning', 'low' => 'gray', default => 'info',
                    }),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('assignee.name')->label('Assignee'),
                Tables\Columns\TextColumn::make('scheduled_for')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'open' => 'Open', 'scheduled' => 'Scheduled', 'in_progress' => 'In progress', 'blocked' => 'Blocked', 'done' => 'Done',
                ]),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWorkOrders::route('/'),
            'create' => Pages\CreateWorkOrder::route('/create'),
            'edit' => Pages\EditWorkOrder::route('/{record}/edit'),
        ];
    }
}
