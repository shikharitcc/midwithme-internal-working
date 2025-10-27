<?php

namespace App\Filament\Resources\ChecklistResource\Pages;

use App\Filament\Resources\ChecklistResource;
use App\Filament\Resources\TrimesterResource;
use App\Models\Week;
use App\Support\Filament\HasParentResource;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateChecklist extends CreateRecord
{
    use HasParentResource;

    protected static string $resource = ChecklistResource::class;

    protected static bool $canCreateAnother = false;

    protected function handleRecordCreation(array $data): Model
    {
        foreach ($data['checklists'] as $checklist) {
            static::getModel()::create($checklist);
        }

        return static::getModel()::latest()->first();
    }

    protected function getRedirectUrl(): string
    {
        if ($this->week->id) {
            return TrimesterResource::getUrl('weeks.checklists.index',
                [
                    'trimester' => $this->trimester->id,
                    'week' => $this->week->id,
                ]);
        }

        return parent::getRedirectUrl();
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Select::make('week_parent_id')
                ->label('Week No')
                ->options(Week::pluck('name', 'id'))
                ->columnSpan(2)
                ->default(fn ($livewire) => $this->week->id)
                ->visible(! $this->week),

            Repeater::make('checklists')
                ->columnSpan(2)
                ->schema([
                    Select::make('week_id')
                        ->label('Week No')
                        ->options(Week::pluck('name', 'id'))
                        ->columnSpan(2)
                        ->default(fn ($livewire) => $this->week->id)
                        ->visible(! $this->week),

                    RichEditor::make('to_do')
                        ->label('To Do')
                        ->required()
                        ->toolbarButtons(['link'])
                        ->columnSpanFull()
                        ->extraAttributes(['class' => 'min-h-[150px]']),
                ]),
        ]);
    }
}
