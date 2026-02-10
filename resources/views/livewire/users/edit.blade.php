<div class="flex flex-col sm:justify-center items-center pt-10 sm:pt-0">
    <div class="w-11/12 lg:w-full md:w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.05)] overflow-hidden rounded-[2.5rem] mb-12 border border-gray-50">

        <div class="mb-8 text-center">
            <div class="inline-flex p-4 rounded-full bg-gradient-to-tr from-[#FF0050] to-[#8338ec] mb-4 shadow-lg shadow-pink-100">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <h2 class="text-2xl font-black text-gray-800 tracking-tight uppercase italic">
                Edit <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#FF0050] to-[#8338ec]">User</span>
            </h2>
            <p class="text-gray-400 text-sm font-medium">Update account details and permissions</p>
        </div>

        <x-jet-validation-errors class="mb-4 text-red-500 text-xs font-bold" />

        <form method="POST" wire:submit.prevent="submit" class="space-y-5">
            @csrf

            <div>
                <x-jet-label for="name" value="{{ __('Full Name') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />
                <input id="name" type="text" wire:model.lazy="name"
                    class="block w-full bg-gray-50 border-none rounded-2xl py-3 px-4 text-gray-700 focus:ring-2 focus:ring-[#FF0050]/20 focus:bg-white transition-all duration-300" />
            </div>

            <div>
                <x-jet-label for="username" value="{{ __('Username') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />
                <div class="relative">
                    <span class="absolute left-4 top-3 text-[#8338ec] font-bold">@</span>
                    <input id="username" type="text" wire:model.lazy="username"
                        class="block w-full bg-gray-50 border-none rounded-2xl py-3 px-10 text-gray-700 focus:ring-2 focus:ring-[#8338ec]/20 focus:bg-white transition-all duration-300" />
                </div>
            </div>

            <div>
                <x-jet-label for="email" value="{{ __('Email Address') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />
                <input id="email" type="email" wire:model.lazy="email"
                    class="block w-full bg-gray-50 border-none rounded-2xl py-3 px-4 text-gray-700 focus:ring-2 focus:ring-[#D300C5]/20 focus:bg-white transition-all duration-300" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-jet-label for="is_private" value="{{ __('Visibility') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />
                    <select id="is_private" wire:model.lazy="is_private"
                        class="block w-full bg-gray-50 border-none rounded-2xl py-3 px-4 text-gray-700 text-sm font-bold focus:ring-2 focus:ring-gray-200 transition-all cursor-pointer">
                        <option value="0">🌍 Public</option>
                        <option value="1">🔒 Private</option>
                    </select>
                </div>

                <div>
                    <x-jet-label for="role_id" value="{{ __('Role') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />
                    <select id="role_id" wire:model.lazy="role_id"
                        class="block w-full bg-gray-50 border-none rounded-2xl py-3 px-4 text-gray-700 text-sm font-bold focus:ring-2 focus:ring-gray-200 transition-all cursor-pointer">
                        <option value="1">👤 User</option>
                        <option value="2">🔑 Admin</option>
                    </select>
                </div>
            </div>

            <hr class="border-gray-100 my-2">

            <div>
                <x-jet-label for="password" value="{{ __('New Password') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />
                <input id="password" type="password" placeholder="••••••••" wire:model.lazy="password"
                    class="block w-full bg-gray-50 border-none rounded-2xl py-3 px-4 text-gray-700 focus:ring-2 focus:ring-gray-200 focus:bg-white transition-all" />
            </div>

            <div>
                <x-jet-label for="password_confirmation" value="{{ __('Confirm Password') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />
                <input id="password_confirmation" type="password" placeholder="••••••••" wire:model.lazy="password_confirmation"
                    class="block w-full bg-gray-50 border-none rounded-2xl py-3 px-4 text-gray-700 focus:ring-2 focus:ring-gray-200 focus:bg-white transition-all" />
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-black py-4 rounded-2xl shadow-xl shadow-gray-200 transition-all transform active:scale-[0.98] tracking-widest uppercase italic">
                    {{ __('Update Account') }}
                </button>
            </div>
        </form>
    </div>
</div>
