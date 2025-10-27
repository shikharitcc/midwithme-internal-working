<div class="flex items-center gap-3">
    <div>
        <img src="{{ $record->lastReceivedMessage->sender->model->avatar ? $record->lastReceivedMessage->sender->model->avatar->original_url : url('/assets/img/default-profile.png') }}" style="height: 2.5rem; width: 2.5rem;" class="max-w-none object-cover object-center rounded-full ring-white dark:ring-gray-900">
    </div>
    <div>
        <p class="text-sm">{{ $record->lastReceivedMessage->sender->model->full_name }}</p>
        <p class="text-sm mt-1">{{ $record->lastReceivedMessage->created_at->format('d-M-Y') }}</p>
    </div>
</div>