<x-filament::section heading="My profile" description="Show this QR code at check-in and check-out.">
    <div class="grid gap-6 md:grid-cols-[auto_1fr] md:items-start">
        <img src="{{ route('volunteers.qr', $volunteer) }}" alt="Your QR code"
             class="h-40 w-40 rounded-lg bg-white p-2 ring-1 ring-gray-950/10">

        <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-gray-500 dark:text-gray-400">Name</dt>
                <dd class="font-medium">{{ $volunteer->full_name }}</dd>
            </div>
            <div>
                <dt class="text-gray-500 dark:text-gray-400">Registration ID</dt>
                <dd class="font-mono font-medium">{{ $volunteer->registration_id }}</dd>
            </div>
            <div>
                <dt class="text-gray-500 dark:text-gray-400">Blood group</dt>
                <dd class="font-medium">{{ $volunteer->blood_group }}</dd>
            </div>
            <div>
                <dt class="text-gray-500 dark:text-gray-400">Status</dt>
                <dd class="font-medium">{{ $volunteer->status === 'active' ? 'Active' : 'Inactive' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500 dark:text-gray-400">Contact</dt>
                <dd class="font-medium">{{ $volunteer->contact_no }}</dd>
            </div>
            <div>
                <dt class="text-gray-500 dark:text-gray-400">City</dt>
                <dd class="font-medium">{{ $volunteer->city }}, {{ $volunteer->state }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-gray-500 dark:text-gray-400">Available days</dt>
                <dd class="font-medium">{{ implode(', ', $volunteer->days ?? []) }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-gray-500 dark:text-gray-400">Interests</dt>
                <dd class="font-medium">{{ implode(', ', $volunteer->interests ?? []) }}</dd>
            </div>
        </dl>
    </div>
</x-filament::section>
