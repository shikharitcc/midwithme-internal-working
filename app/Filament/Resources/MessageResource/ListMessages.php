<?php

namespace App\Filament\Resources\MessageResource;

use App\Filament\Resources\MessageResource;
use App\Services\Filament\Widgets\MessageService;
use Appetiser\Chat\Models\MessageReport;
use Carbon\Carbon;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class ListMessages extends ListRecords
{
    
    protected static string $routePath = '/';
    protected static string $resource = MessageResource::class;

    protected static ?string $title = 'Messages';
    
    public function table(Table $table): Table
    {
        return $table
            ->query(MessageReport::query()) // ✅ this works
            ->columns([
                
                TextColumn::make(name: 'mum_to_be')->label('Mum-to-be')
                    ->searchable(query: function ($query, $search) {
                        $query->whereRaw("`mum_to_be` LIKE ?", ["%{$search}%"]);
                    })
                    ->sortable(),
                TextColumn::make('first_message_date')->label('First Message Date')->date('F d, Y')->sortable(),
                TextColumn::make('last_message_date')->label(label: 'Last Message Date')->date('F d, Y')->sortable(),
                TextColumn::make('student_midwife')->label('Student Midwife')
                    ->searchable(query: function ($query, $search) {
                        $query->whereRaw("student_midwife LIKE ?", ["%{$search}%"]);
                    })
                ->sortable(),
                TextColumn::make('last_response_date')->label('Last Response Date')
                ->getStateUsing(function ($record) {
                    return $record->last_response_date ? Carbon::parse($record->last_response_date)->format('F d, Y') : 'NA' ;
                })
                ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('Response Date')
                    ->label('Response Date')
                    ->placeholder('Any')
                    ->trueLabel('Has Last Response Date')
                    ->falseLabel('No Last Response Date')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('last_response_date'),
                        false: fn ($query) => $query->whereNull('last_response_date'),
                    ),
                DateRangeFilter::make('first_message_date')
                    ->label('First Message Date')
                    ->alwaysShowCalendar(),
                DateRangeFilter::make('last_response_date')->label('Last Response Date')->alwaysShowCalendar(),
            ])
            ->searchable()
            ->paginated();

    }

}
