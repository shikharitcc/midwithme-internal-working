<div>
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">#</th>
                <th scope="col" class="px-6 py-3">Mum</th>
                <th scope="col" class="px-6 py-3">Paired Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($user->accountable->acceptedMumPairRequests as $key => $acceptedMumPairRequest)
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                <td class="px-6 py-4">{{ $key+1 }}</td>
                <td class="px-6 py-4">{{ $acceptedMumPairRequest->mum->account->full_name }}</td>
                <td class="px-6 py-4">{{ $acceptedMumPairRequest->accepted_at->format('d-M-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>