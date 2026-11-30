<?php

use App\Concerns\ProfileValidationRules;
use Flux\Flux;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new #[Title('Profile settings')] class extends Component {
    use ProfileValidationRules;
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public mixed $photo = null;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $rules = array_merge($this->profileRules($user->id), [
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $validated = $this->validate($rules);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($this->photo) {
            if (filled($user->avatar) && ! Str::startsWith($user->avatar, ['http://', 'https://', '/'])) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->avatar = $this->photo->store('avatars', 'public');
            $this->photo = null;
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: __('Profile updated.'));
    }

    public function removeAvatar(): void
    {
        $user = Auth::user();

        if (filled($user->avatar) && ! Str::startsWith($user->avatar, ['http://', 'https://', '/'])) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->avatar = null;
        $user->save();
        $this->photo = null;

        Flux::toast(variant: 'success', text: 'Foto profil dihapus.');
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    #[Computed]
    public function hasUnverifiedEmail(): bool
    {
        return Auth::user() instanceof MustVerifyEmail && ! Auth::user()->hasVerifiedEmail();
    }

    #[Computed]
    public function showDeleteUser(): bool
    {
        return ! Auth::user() instanceof MustVerifyEmail
            || (Auth::user() instanceof MustVerifyEmail && Auth::user()->hasVerifiedEmail());
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Profile')" :subheading="__('Update your profile photo, name, and email address')">
        @php
            $currentUser = Auth::user();
            $avatarUrl = $currentUser->avatarUrl();
        @endphp

        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            {{-- Foto Profil --}}
            <div class="flex flex-wrap items-center gap-5 rounded-[4px] border border-[#E4DDD2] bg-white p-4">
                <div class="h-16 w-16 shrink-0 overflow-hidden rounded-full border border-[#E4DDD2] bg-[#F1ECE3]">
                    @if ($photo && method_exists($photo, 'temporaryUrl'))
                        <img src="{{ $photo->temporaryUrl() }}" alt="Pratinjau foto profil" class="h-full w-full object-cover">
                    @elseif ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $currentUser->name }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-[#2B3E2F] text-base font-semibold text-white">
                            {{ $currentUser->initials() }}
                        </div>
                    @endif
                </div>

                <div class="min-w-0 flex-1 space-y-2">
                    <label for="profile-photo" class="block text-xs font-medium text-[#1C1B18]">
                        Foto Profil
                    </label>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <label
                            for="profile-photo"
                            class="cursor-pointer rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3 py-1.5 text-xs font-medium text-[#1C1B18] transition-colors hover:border-[#2B3E2F] hover:text-[#2B3E2F]"
                        >
                            Pilih Foto
                        </label>
                        <input
                            id="profile-photo"
                            type="file"
                            wire:model="photo"
                            accept="image/*"
                            class="sr-only"
                        >
                        @if ($avatarUrl)
                            <button
                                type="button"
                                wire:click="removeAvatar"
                                class="cursor-pointer text-xs font-medium text-[#9A4A28] hover:underline"
                            >
                                Hapus foto
                            </button>
                        @endif
                    </div>
                    <p class="text-[11px] text-[#66625A]">Format JPG, PNG, atau WEBP (maks. 2 MB). Klik Save setelah memilih foto.</p>
                    @error('photo')
                        <p class="text-xs text-[#9A4A28]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />

            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

                @if ($this->hasUnverifiedEmail)
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" data-test="update-profile-button">
                        {{ __('Save') }}
                    </flux:button>
                </div>
            </div>
        </form>

        @if ($this->showDeleteUser)
            <livewire:pages::settings.delete-user-form />
        @endif
    </x-pages::settings.layout>
</section>
