<?php

namespace Appetiser\Admin\Filament\Actions;

use Filament\Actions\Action;
use Filament\Actions\Concerns\CanCustomizeProcess;
use Illuminate\Support\HtmlString;

class FillWithFactoryData extends Action
{
    use CanCustomizeProcess;

    public static function getDefaultName(): ?string
    {
        return 'fill-data-factory';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->icon('heroicon-o-sparkles');

        $this->hidden(static fn (): bool => ! app()->isLocal());

        $this->requiresConfirmation();
        $this->modalIconColor('warning');
        $this->closeModalByClickingAway(false);
        $this->modalHeading('Fill with factory data.');
        $this->successNotificationTitle(__('filament-actions::delete.single.notifications.deleted.title'));

        $this->label(static function ($livewire) {
            $model = strtolower(class_basename($livewire->form->model));

            return new HtmlString("Fill with {$model} data");
        });

        $this->action(function (): void {
            $result = $this->process(static function ($livewire) {
                $livewire->form->fill(
                    $livewire->form->model::factory()->make()->toArray()
                );
            });

            if (! $result) {
                $this->failure();

                return;
            }

            $this->success();
        });
    }
}
