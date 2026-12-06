<x-filament-panels::page>
    <x-filament::section heading="Period">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <label class="text-sm">
                <span class="block font-medium">From</span>
                <input type="date" name="from" value="{{ $from->format('Y-m-d') }}"
                       class="rounded-lg border-gray-300 text-sm dark:bg-gray-800">
            </label>
            <label class="text-sm">
                <span class="block font-medium">To</span>
                <input type="date" name="to" value="{{ $to->format('Y-m-d') }}"
                       class="rounded-lg border-gray-300 text-sm dark:bg-gray-800">
            </label>
            <x-filament::button type="submit">Show</x-filament::button>
        </form>
    </x-filament::section>

    <x-filament::section heading="Hours by volunteer" description="Total for the period: {{ $totalHours }} h">
        @if ($canExport)
            <div class="mb-4 flex flex-wrap gap-2">
                <x-filament::button tag="a" color="gray" icon="heroicon-o-table-cells"
                    href="{{ route('reports.attendance.excel', ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]) }}">
                    Download Excel (every session)
                </x-filament::button>
                <x-filament::button tag="a" color="gray" icon="heroicon-o-document-arrow-down"
                    href="{{ route('reports.attendance.pdf', ['from' => $from->format('Y-m-d'), 'to' => $to->format('Y-m-d')]) }}">
                    Download PDF (summary)
                </x-filament::button>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-gray-500">
                    <tr>
                        <th class="py-2">ID</th>
                        <th class="py-2">Name</th>
                        <th class="py-2 text-right">Completed sessions</th>
                        <th class="py-2 text-right">Hours</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr class="border-t border-gray-200 dark:border-white/10">
                            <td class="py-2 font-mono">{{ $row['registration_id'] }}</td>
                            <td class="py-2">{{ $row['name'] }}</td>
                            <td class="py-2 text-right">{{ $row['sessions'] }}</td>
                            <td class="py-2 text-right font-medium">{{ $row['hours'] }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-4 text-gray-500">No completed sessions in this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="mt-4 text-xs text-gray-500">Sessions still checked in are not counted until they are checked out.</p>
    </x-filament::section>
</x-filament-panels::page>
