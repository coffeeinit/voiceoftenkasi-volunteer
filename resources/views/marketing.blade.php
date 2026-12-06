<x-layouts.public title="Voice of Tenkasi">

    {{-- Hero --}}
    <div class="bg-white dark:bg-zinc-900 border-b border-zinc-200 dark:border-zinc-700">
        <div class="mx-auto max-w-3xl px-5 pt-16 pb-14 sm:pt-20 sm:pb-16">
            <div class="flex items-center gap-2 mb-5">
                <flux:icon.sparkles variant="micro" class="text-emerald-600 dark:text-emerald-400" />
                <flux:text size="sm" class="font-medium text-zinc-500 dark:text-zinc-400">A community volunteer register</flux:text>
            </div>

            <flux:heading size="xl" level="1" class="max-w-xl">Voice of Tenkasi</flux:heading>
            <flux:subheading size="lg" class="mt-3 max-w-lg">
                Volunteers working for the community of Tenkasi — one hour or one hundred, every pair of hands is on record.
            </flux:subheading>

            <div class="mt-9 flex flex-wrap items-center gap-3">
                <flux:button href="{{ route('register') }}" variant="primary" class="px-6 py-3 text-base">
                    Become a volunteer
                </flux:button>
                <flux:link href="{{ route('login') }}" class="text-sm">
                    Already a volunteer? Log in
                </flux:link>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-3xl px-5 py-14 sm:py-16">

        {{-- About --}}
        <div class="max-w-xl">
            {{-- Placeholder copy: replace with the organisation's own words. --}}
            <flux:text class="text-base leading-relaxed text-zinc-700 dark:text-zinc-300">
                Voice of Tenkasi brings together people who want to give their time to the town. Whether you can
                spare an hour a week or join a one-off event, there is a place for you — register once, and we'll
                reach out when your skills and your Saturday line up.
            </flux:text>
        </div>

        {{-- Where you can help --}}
        <div class="mt-14">
            <flux:heading size="lg" class="mb-1">Where you can help</flux:heading>
            <flux:text class="mb-5 text-zinc-500 dark:text-zinc-400">Pick what fits — you can add or change these later.</flux:text>

            <div class="grid gap-2.5 sm:grid-cols-2">
                @foreach ([
                    'Awareness Programs',
                    'Children Welfare',
                    'Community Development',
                    'Disaster Relief',
                    'Education',
                    'Elderly Care',
                    'Environment',
                    'Healthcare',
                ] as $area)
                    <div class="flex items-center gap-2.5 rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800/50 px-3.5 py-2.5">
                        <span class="size-1.5 rounded-full bg-emerald-600 dark:bg-emerald-400 flex-shrink-0"></span>
                        <flux:text class="text-sm font-medium text-zinc-700 dark:text-zinc-200">{{ $area }}</flux:text>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- How it works --}}
        <div class="mt-14">
            <flux:heading size="lg" class="mb-5">How it works</flux:heading>

            <div class="space-y-5">
                <div class="flex gap-4">
                    <div class="flex size-7 flex-shrink-0 items-center justify-center rounded-full bg-emerald-600 dark:bg-emerald-500 text-white text-xs font-medium font-mono">1</div>
                    <div>
                        <flux:text class="font-medium text-zinc-900 dark:text-zinc-100">Register once</flux:text>
                        <flux:text class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">Takes about two minutes — your details, your availability, your interests.</flux:text>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="flex size-7 flex-shrink-0 items-center justify-center rounded-full bg-zinc-200 dark:bg-zinc-700 text-zinc-600 dark:text-zinc-300 text-xs font-medium font-mono">2</div>
                    <div>
                        <flux:text class="font-medium text-zinc-900 dark:text-zinc-100">Get matched to a call</flux:text>
                        <flux:text class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">We reach out when there's a need that fits your days and interests.</flux:text>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div class="flex size-7 flex-shrink-0 items-center justify-center rounded-full bg-zinc-200 dark:bg-zinc-700 text-zinc-600 dark:text-zinc-300 text-xs font-medium font-mono">3</div>
                    <div>
                        <flux:text class="font-medium text-zinc-900 dark:text-zinc-100">Track your hours</flux:text>
                        <flux:text class="text-sm text-zinc-500 dark:text-zinc-400 mt-0.5">Log in anytime to see your attendance and your volunteer record.</flux:text>
                    </div>
                </div>
            </div>
        </div>

        {{-- Closing CTA --}}
        <div class="mt-16 rounded-xl border border-emerald-200 dark:border-emerald-900/50 bg-emerald-50 dark:bg-emerald-900/20 px-6 py-7 sm:px-8 sm:py-8">
            <flux:heading size="lg">Ready to join the roster?</flux:heading>
            <flux:text class="mt-1.5 text-zinc-600 dark:text-zinc-300">Two minutes now — you're on record for the next call to serve.</flux:text>
            <flux:button href="{{ route('register') }}" variant="primary" class="mt-5 w-full sm:w-auto">
                Become a volunteer
            </flux:button>
        </div>

    </div>
</x-layouts.public>