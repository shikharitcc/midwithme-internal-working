<div>
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">Student Midwife</th>
                <th scope="col" class="px-6 py-3">Paired Date</th>
            </tr>
        </thead>
        <tbody>
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                <td class="px-6 py-4">{{ $user->accountable->acceptedMumPairRequest->studentMidwife->account->full_name }}</td>
                <td class="px-6 py-4">{{ $user->accountable->acceptedMumPairRequest->accepted_at->format('d-M-Y') }}</td>
            </tr>
        </tbody>
    </table>
</div>