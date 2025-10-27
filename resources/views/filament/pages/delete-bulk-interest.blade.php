<div>
    <p class="text-sm text-gray-500 dark:text-gray-400">You will be deleting the following interests:</p>
    <div class="mt-3 relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">Interest</th>
                    <th scope="col" class="px-6 py-3">Users Associated Count</th>
                </tr>    
            </thead>
            <tbody>
                @foreach ($selectedRecords as $interest)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <td class="px-6 py-4">{{ $interest->name }}</td>
                    <td class="px-6 py-4">{{ $interest->userInterests->count() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>