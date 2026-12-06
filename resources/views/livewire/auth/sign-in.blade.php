<div class="mx-auto max-w-md px-5 py-16">
    <flux:heading size="xl" level="1">Sign in</flux:heading>
    <flux:subheading class="mb-8">
        Volunteers: use your registration ID. Administrators: use your email address.
    </flux:subheading>

    <form wire:submit="authenticate" class="space-y-6">
        <flux:input wire:model="identifier" label="Registration ID or email" autocomplete="username"
            placeholder="VT-XXXXXXXX or you@example.com" autofocus />

        <flux:input type="password" wire:model="password" label="Password" viewable autocomplete="current-password" />

        <flux:checkbox wire:model="remember" label="Keep me signed in on this device" />

        <flux:button type="submit" variant="primary" class="w-full" wire:loading.attr="disabled">
            Sign in
        </flux:button>
    </form>

    <flux:text class="mt-8 text-sm">
        New volunteer? <flux:link href="{{ route('register') }}">Register here</flux:link>.
    </flux:text>
</div>
