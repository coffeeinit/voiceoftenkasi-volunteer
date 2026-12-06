<div class="min-h-screen bg-zinc-50 dark:bg-zinc-900 pb-28 sm:pb-12">

    {{-- Top bar: sticky progress, mobile-app style --}}
    <div class="sticky top-0 z-20 bg-white/90 dark:bg-zinc-900/90 backdrop-blur border-b border-zinc-200 dark:border-zinc-700">
        <div class="mx-auto max-w-2xl px-5 py-4">
            <div class="flex items-center gap-2 mb-3">
                <flux:icon.sparkles variant="micro" class="text-emerald-600 dark:text-emerald-400" />
                <flux:text size="sm" class="font-medium text-zinc-500 dark:text-zinc-400">Voice of Tenkasi</flux:text>
            </div>
            <flux:heading size="lg" level="1">Join the volunteer roster</flux:heading>
            <flux:subheading class="mt-1">A few minutes now — you're on record for the next call to serve.</flux:subheading>

            {{-- Section progress dots --}}
            <div class="flex items-center gap-1.5 mt-4" aria-hidden="true">
                @foreach (['About you', 'Address', 'Availability', 'Photo & social'] as $i => $label)
                    <div class="h-1 flex-1 rounded-full {{ $i === 0 ? 'bg-emerald-600 dark:bg-emerald-400' : 'bg-zinc-200 dark:bg-zinc-700' }}"></div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-2xl px-5 py-6">

        @if ($registrationId)
            {{-- Success state --}}
            <flux:card class="text-center sm:text-left">
                <div class="flex items-center justify-center sm:justify-start">
                    <div class="flex size-12 items-center justify-center rounded-full bg-emerald-100 dark:bg-emerald-900/40">
                        <flux:icon.check variant="solid" class="text-emerald-700 dark:text-emerald-300 size-6" />
                    </div>
                </div>

                <flux:heading size="lg" class="mt-4">You're registered</flux:heading>
                <flux:text class="mt-1">Your registration ID</flux:text>
                <p class="mt-1 font-mono text-3xl tracking-wider text-emerald-700 dark:text-emerald-400">{{ $registrationId }}</p>

                <flux:text class="mt-4">
                    Keep this ID and your password safe — together they let you sign in to see your profile and attendance hours.
                </flux:text>

                <flux:button href="{{ route('login') }}" variant="primary" class="mt-6 w-full sm:w-auto">
                    Log in to your profile
                </flux:button>
            </flux:card>

        @else
            <form wire:submit="save" class="space-y-10">

                {{-- 1. About you --}}
                <flux:fieldset>
                    <flux:legend>
                        <span class="text-emerald-700 dark:text-emerald-400 font-mono text-sm mr-2">01</span>
                        About you
                    </flux:legend>

                    <div class="grid gap-4 sm:grid-cols-2 mt-4">
                        <flux:input wire:model="first_name" label="First name" placeholder="Muthu" />
                        <flux:input wire:model="last_name" label="Last name" placeholder="Pandian" />
                        <flux:input type="date" wire:model="dob" label="Date of birth" />
                        <flux:input type="email" wire:model="email" label="Email" placeholder="muthu@example.com" />

                        <flux:select wire:model="blood_group" label="Blood group" placeholder="Select">
                            @foreach ($bloodGroups as $group)
                                <flux:select.option value="{{ $group }}">{{ $group }}</flux:select.option>
                            @endforeach
                        </flux:select>

                        <flux:input wire:model="contact_no" type="tel" label="Contact number" placeholder="98765 43210" />
                        <flux:input wire:model="whatsapp_no" type="tel" label="WhatsApp number" placeholder="Same as above, if any" />
                        <flux:input wire:model="qualification" label="Qualification" placeholder="B.Sc Chemistry" />

                        <flux:input wire:model="occupation" label="Occupation" placeholder="Teacher, student, shop owner…" class="sm:col-span-2" />

                        <flux:input
                            type="password"
                            wire:model="password"
                            label="Password"
                            viewable
                            autocomplete="new-password"
                            description:trailing="You'll use this with your registration ID to view your profile later."
                        />
                        <flux:input
                            type="password"
                            wire:model="password_confirmation"
                            label="Confirm password"
                            viewable
                            autocomplete="new-password"
                        />
                    </div>
                </flux:fieldset>

                {{-- 2. Address --}}
                <flux:fieldset>
                    <flux:legend>
                        <span class="text-emerald-700 dark:text-emerald-400 font-mono text-sm mr-2">02</span>
                        Address
                    </flux:legend>

                    <div class="grid gap-4 sm:grid-cols-2 mt-4">
                        <flux:input wire:model="address1" label="Address line 1" class="sm:col-span-2" />
                        <flux:input wire:model="address2" label="Address line 2" class="sm:col-span-2" />
                        <flux:input wire:model="city" label="City" placeholder="Tenkasi" />
                        <flux:input wire:model="state" label="State" placeholder="Tamil Nadu" />
                        <flux:input wire:model="zip" label="PIN code" placeholder="627811" />
                    </div>
                </flux:fieldset>

                {{-- 3. Availability and interests --}}
                <flux:fieldset>
                    <flux:legend>
                        <span class="text-emerald-700 dark:text-emerald-400 font-mono text-sm mr-2">03</span>
                        Availability and interests
                    </flux:legend>

                    <div class="space-y-6 mt-4">
                        {{-- Free-tier checkbox group, rendered as tappable pill-style wrap --}}
                        <flux:checkbox.group wire:model="days" label="Available days" class="flex-wrap gap-2">
                            @foreach ($days as $day)
                                <flux:checkbox
                                    value="{{ $day }}"
                                    label="{{ $day }}"
                                    class="rounded-full border border-zinc-200 dark:border-zinc-700 px-3 py-2 data-[checked]:bg-emerald-600 data-[checked]:border-emerald-600 data-[checked]:text-white [&_label]:select-none"
                                />
                            @endforeach
                        </flux:checkbox.group>

                        <flux:checkbox.group wire:model="interests" label="Interests" class="flex-wrap gap-2">
                            @foreach ($interests as $interest)
                                <flux:checkbox
                                    value="{{ $interest }}"
                                    label="{{ $interest }}"
                                    class="rounded-full border border-zinc-200 dark:border-zinc-700 px-3 py-2 data-[checked]:bg-emerald-600 data-[checked]:border-emerald-600 data-[checked]:text-white [&_label]:select-none"
                                />
                            @endforeach
                        </flux:checkbox.group>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <flux:radio.group wire:model="donate" label="Willing to donate blood?" class="flex gap-2 *:flex-1">
                                <flux:radio value="Yes" label="Yes" class="justify-center rounded-lg border border-zinc-200 dark:border-zinc-700 py-2.5 data-[checked]:border-emerald-600 data-[checked]:bg-emerald-50 dark:data-[checked]:bg-emerald-900/30" />
                                <flux:radio value="No" label="No" class="justify-center rounded-lg border border-zinc-200 dark:border-zinc-700 py-2.5 data-[checked]:border-emerald-600 data-[checked]:bg-emerald-50 dark:data-[checked]:bg-emerald-900/30" />
                            </flux:radio.group>

                            <flux:input type="number" wire:model="travel_km" label="How far can you travel (km)?" placeholder="15" />
                        </div>

                        <flux:textarea wire:model="motto" label="Why do you want to volunteer?" placeholder="A couple of lines is plenty." rows="3" />
                    </div>
                </flux:fieldset>

                {{-- 4. Photo and social --}}
                <flux:fieldset>
                    <flux:legend class="flex items-baseline gap-2">
                        <span class="text-emerald-700 dark:text-emerald-400 font-mono text-sm">04</span>
                        Photo and social
                        <flux:badge size="sm" color="zinc">Optional</flux:badge>
                    </flux:legend>

                    <div class="mt-4 space-y-4">
                        <flux:input
                            type="file"
                            wire:model="photo"
                            accept="image/*"
                            label="Photo"
                            description="For your volunteer ID card — JPG or PNG"
                        />

                        <div class="grid gap-4 sm:grid-cols-2">
                            <flux:input wire:model="instagram" label="Instagram" placeholder="@handle" icon="at-symbol" />
                            <flux:input wire:model="facebook" label="Facebook" placeholder="Profile link" />
                            <flux:input wire:model="twitter" label="Twitter / X" placeholder="@handle" icon="at-symbol" />
                            <flux:input wire:model="linkedin" label="LinkedIn" placeholder="Profile link" />
                        </div>
                    </div>
                </flux:fieldset>

                {{-- Consent --}}
                <div class="space-y-3">
                    <flux:field variant="inline">
                        <flux:checkbox wire:model="consent" />
                        <flux:label>I consent to my data being stored for volunteer coordination.</flux:label>
                    </flux:field>
                    <flux:field variant="inline">
                        <flux:checkbox wire:model="terms" />
                        <flux:label>I agree to the terms of volunteering.</flux:label>
                    </flux:field>
                </div>

                {{-- Desktop submit (hidden on mobile, replaced by sticky bar below) --}}
                <div class="hidden sm:block">
                    <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save">Submit registration</span>
                        <span wire:loading wire:target="save">Submitting…</span>
                    </flux:button>
                </div>

                {{-- Mobile: sticky bottom submit bar, app-style --}}
                <div class="sm:hidden fixed inset-x-0 bottom-0 z-30 bg-white/95 dark:bg-zinc-900/95 backdrop-blur border-t border-zinc-200 dark:border-zinc-700 px-5 py-3">
                    <flux:button type="submit" variant="primary" class="w-full" wire:loading.attr="disabled" wire:target="save">
                        <span wire:loading.remove wire:target="save">Submit registration</span>
                        <span wire:loading wire:target="save">Submitting…</span>
                    </flux:button>
                </div>

            </form>
        @endif
    </div>
</div>