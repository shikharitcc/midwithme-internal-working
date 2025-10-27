<?php

namespace App\Filament\Resources\MessageResource;

use App\Enums\PairRequestStatus;
use App\Events\PairRequestSent;
use App\Filament\Resources\MessageResource;
use App\Models\MumPairRequest;
use App\Services\Filament\Widgets\MessageService;
use Appetiser\Auth\Enums\Role;
use Appetiser\Chat\Models\ChannelRequest;
use Appetiser\Chat\Models\MessageReport;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\QueryBuilderRequest;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Malzariey\FilamentDaterangepickerFilter\Filters\DateRangeFilter;

class Connections extends ListRecords
{
    
    protected static string $routePath = '/';
    protected static string $resource = MessageResource::class;

    protected static ?string $title = 'Connections';
    
    public function table(Table $table): Table
    {
        
        return $table
        ->query(
            MumPairRequest::query()
            ->leftJoin('users as mum_users', function ($join) {
                $join->on('mum_users.accountable_id', '=', 'mum_pair_requests.mum_id')
                    ->where('mum_users.accountable_type', '=',Role::MUM);
            })
            ->leftJoin('users as midwife_users', function ($join) {
                $join->on('midwife_users.accountable_id', '=', 'mum_pair_requests.student_midwife_id')
                    ->where('midwife_users.accountable_type', '=',Role::STUDENT_MIDWIFE);
            })
            ->select([
                'mum_pair_requests.*',
                DB::raw("CONCAT(mum_users.first_name, ' ', mum_users.last_name) as mum_full_name"),
                DB::raw("CONCAT(midwife_users.first_name, ' ', midwife_users.last_name) as midwife_full_name"),
            ])
        )
    ->columns([
        // Mum-to-be
        TextColumn::make('mum_full_name')
        ->label('Mum-to-be')
        ->sortable()
         ->searchable(query: function ($query, $search) {
            $query->whereRaw("CONCAT(mum_users.first_name, ' ', mum_users.last_name) LIKE ?", ["%{$search}%"]);
        }),

        TextColumn::make('created_at')
            ->label('Request Date')
            ->date('F d, Y')
            ->sortable(),

        TextColumn::make('midwife_full_name')
            ->label('Student Midwife')
            ->sortable()
            ->searchable(query: function ($query, $search) {
                $query->whereRaw("CONCAT(midwife_users.first_name, ' ', midwife_users.last_name) LIKE ?", ["%{$search}%"]);
            }),

        TextColumn::make('last_status_at')
            ->label('Response Date')
            ->getStateUsing(fn ($record) => 
                $record->status === PairRequestStatus::WAITING ? 'NA' : Carbon::parse($record->last_status_at)->format('F d, Y')
            )
            ->sortable(),

        TextColumn::make('status')
            ->label('Status')
            ->badge()
            ->icon(fn ($state, $record) => $this->getIconForStatus($state))
            ->color(fn ($state, $record) => $this->getColorForStatus($state))
            ->sortable()
        ])
        ->filters([
            // ✅ Status Filter
            SelectFilter::make('status')
                ->label('Status')
                ->options([
                    'paired' => 'Paired',
                    'rejected' => 'Rejected',
                    'unpaired' => 'Unpaired',
                    'cancelled' => 'Cancelled',
                    'waiting' => 'Waiting',
                ])
                ->default(null),
        
            DateRangeFilter::make('last_status_at')->label('Response Date')->alwaysShowCalendar(),
                
        ])
        ->defaultSort('created_at', 'desc')
        ->emptyStateHeading("No connections")
        ->paginated();
    }

    public function getIconForStatus(?string $statusField): string
    {
        return match ($statusField) {
            PairRequestStatus::PAIRED => 'heroicon-s-check-badge',
            PairRequestStatus::REJECTED => 'heroicon-s-x-circle',
            PairRequestStatus::UNPAIRED => 'heroicon-s-exclamation-circle',
            'auto_cancelled_at' => 'heroicon-s-archive-box-x-mark',
            default => 'heroicon-s-arrow-path',
        };
    }
    
    public function getColorForStatus(?string $statusField): string
    {
        return match ($statusField) {
            PairRequestStatus::PAIRED => 'success',
            PairRequestStatus::REJECTED => 'danger',
            PairRequestStatus::UNPAIRED, 'auto_cancelled_at' => 'gray',
            default => 'warning',
        };
    }
}
