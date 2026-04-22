<?php

use App\Domain\IdentityAndAccess\Enums\UserRole;
use App\Domain\ProductCatalog\Models\Vendor;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role = 'buyer';
    public string $shop_name = '';
    public string $shop_description = '';

    public function register(): void
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:buyer,vendor,both'],
        ];

        if ($this->role === 'vendor' || $this->role === 'both') {
            $rules['shop_name'] = ['required', 'string', 'max:255'];
            $rules['shop_description'] = ['nullable', 'string', 'max:500'];
        }

        $validated = $this->validate($rules);

        $userRole = match($this->role) {
            'vendor' => UserRole::Vendor,
            'both' => UserRole::BuyerVendor,
            default => UserRole::Buyer,
        };

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $userRole,
        ]);

        // If registering as vendor or both, create vendor profile
        if ($this->role === 'vendor' || $this->role === 'both') {
            Vendor::create([
                'user_id' => $user->id,
                'shop_name' => $this->shop_name,
                'description' => $this->shop_description,
            ]);
        }

        event(new Registered($user));
        Auth::login($user);

        $this->redirect(route('marketplace', absolute: false), navigate: true);
    }
}; ?>
<div class="flex flex-col gap-5">
    <div class="text-center mb-2">
        <h1 class="text-2xl font-bold text-gray-900">Create an account</h1>
        <p class="text-gray-500 text-sm mt-1">Join ShopWave as a buyer, vendor, or both</p>
    </div>

    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
            <input wire:model="name" type="text" required placeholder="John Doe"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm" />
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input wire:model="email" type="email" required placeholder="email@example.com"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm" />
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input wire:model="password" type="password" required placeholder="Password"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm" />
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
            <input wire:model="password_confirmation" type="password" required placeholder="Confirm password"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm" />
        </div>

        {{-- Role Selection --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">I want to join as</label>
            <div class="grid grid-cols-3 gap-3">
                <label wire:click="$set('role', 'buyer')"
                       class="cursor-pointer border-2 rounded-xl p-3 text-center transition
                    {{ $role === 'buyer' ? 'border-green-500 bg-green-50' : 'border-gray-200 hover:border-gray-300' }}">
                    <div class="text-2xl mb-1">🛒</div>
                    <div class="text-sm font-medium text-gray-800">Buyer</div>
                    <div class="text-xs text-gray-500">Browse & buy</div>
                </label>
                <label wire:click="$set('role', 'vendor')"
                       class="cursor-pointer border-2 rounded-xl p-3 text-center transition
                    {{ $role === 'vendor' ? 'border-green-500 bg-green-50' : 'border-gray-200 hover:border-gray-300' }}">
                    <div class="text-2xl mb-1">🏪</div>
                    <div class="text-sm font-medium text-gray-800">Vendor</div>
                    <div class="text-xs text-gray-500">Sell products</div>
                </label>
                <label wire:click="$set('role', 'both')"
                       class="cursor-pointer border-2 rounded-xl p-3 text-center transition
                    {{ $role === 'both' ? 'border-green-500 bg-green-50' : 'border-gray-200 hover:border-gray-300' }}">
                    <div class="text-2xl mb-1">⚡</div>
                    <div class="text-sm font-medium text-gray-800">Both</div>
                    <div class="text-xs text-gray-500">Buy & sell</div>
                </label>
            </div>
        </div>

        {{-- Vendor Fields --}}
        @if($role === 'vendor' || $role === 'both')
            <div class="border border-green-200 rounded-xl p-4 space-y-3 bg-green-50">
                <p class="text-sm font-medium text-green-700">🏪 Shop Details</p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Shop Name</label>
                    <input wire:model="shop_name" type="text" required placeholder="e.g. TechHaven"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm" />
                    @error('shop_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Shop Description (optional)</label>
                    <input wire:model="shop_description" type="text" placeholder="What do you sell?"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 text-sm" />
                </div>
            </div>
        @endif

        <button type="submit"
                class="w-full bg-green-600 text-white py-2.5 rounded-lg hover:bg-green-700 transition font-semibold text-sm mt-2">
            Create Account
        </button>
    </form>

    <p class="text-center text-sm text-gray-600">
        Already have an account?
        <a href="{{ route('login') }}" class="text-green-600 hover:underline font-medium" wire:navigate>Log in</a>
    </p>
</div>


{{--<?php--}}

{{--use App\Models\User;--}}
{{--use Illuminate\Auth\Events\Registered;--}}
{{--use Illuminate\Support\Facades\Auth;--}}
{{--use Illuminate\Support\Facades\Hash;--}}
{{--use Illuminate\Validation\Rules;--}}
{{--use Livewire\Attributes\Layout;--}}
{{--use Livewire\Volt\Component;--}}

{{--new #[Layout('components.layouts.auth')] class extends Component {--}}
{{--    public string $name = '';--}}
{{--    public string $email = '';--}}
{{--    public string $password = '';--}}
{{--    public string $password_confirmation = '';--}}

{{--    /**--}}
{{--     * Handle an incoming registration request.--}}
{{--     */--}}
{{--    public function register(): void--}}
{{--    {--}}
{{--        $validated = $this->validate([--}}
{{--            'name' => ['required', 'string', 'max:255'],--}}
{{--            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],--}}
{{--            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],--}}
{{--        ]);--}}

{{--        $validated['password'] = Hash::make($validated['password']);--}}

{{--        event(new Registered(($user = User::create($validated))));--}}

{{--        Auth::login($user);--}}

{{--        $this->redirect(route('dashboard', absolute: false), navigate: true);--}}
{{--    }--}}
{{--}; ?>--}}

{{--<div class="flex flex-col gap-6">--}}
{{--    <x-auth-header title="Create an account" description="Enter your details below to create your account" />--}}

{{--    <!-- Session Status -->--}}
{{--    <x-auth-session-status class="text-center" :status="session('status')" />--}}

{{--    <form wire:submit="register" class="flex flex-col gap-6">--}}
{{--        <!-- Name -->--}}
{{--        <div class="grid gap-2">--}}
{{--            <flux:input wire:model="name" id="name" label="{{ __('Name') }}" type="text" name="name" required autofocus autocomplete="name" placeholder="Full name" />--}}
{{--        </div>--}}

{{--        <!-- Email Address -->--}}
{{--        <div class="grid gap-2">--}}
{{--            <flux:input wire:model="email" id="email" label="{{ __('Email address') }}" type="email" name="email" required autocomplete="email" placeholder="email@example.com" />--}}
{{--        </div>--}}

{{--        <!-- Password -->--}}
{{--        <div class="grid gap-2">--}}
{{--            <flux:input--}}
{{--                wire:model="password"--}}
{{--                id="password"--}}
{{--                label="{{ __('Password') }}"--}}
{{--                type="password"--}}
{{--                name="password"--}}
{{--                required--}}
{{--                autocomplete="new-password"--}}
{{--                placeholder="Password"--}}
{{--            />--}}
{{--        </div>--}}

{{--        <!-- Confirm Password -->--}}
{{--        <div class="grid gap-2">--}}
{{--            <flux:input--}}
{{--                wire:model="password_confirmation"--}}
{{--                id="password_confirmation"--}}
{{--                label="{{ __('Confirm password') }}"--}}
{{--                type="password"--}}
{{--                name="password_confirmation"--}}
{{--                required--}}
{{--                autocomplete="new-password"--}}
{{--                placeholder="Confirm password"--}}
{{--            />--}}
{{--        </div>--}}

{{--        <div class="flex items-center justify-end">--}}
{{--            <flux:button type="submit" variant="primary" class="w-full">--}}
{{--                {{ __('Create account') }}--}}
{{--            </flux:button>--}}
{{--        </div>--}}
{{--    </form>--}}

{{--    <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">--}}
{{--        Already have an account?--}}
{{--        <x-text-link href="{{ route('login') }}">Log in</x-text-link>--}}
{{--    </div>--}}
{{--</div>--}}
