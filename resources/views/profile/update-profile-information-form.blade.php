<x-jet-form-section submit="updateProfileInformation">
    <x-slot name="title">
        <span class="text-2xl font-black text-gray-800 tracking-tighter uppercase italic">
            {{ __('Profile') }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#FF0050] to-[#8338ec]">Details</span>
        </span>
    </x-slot>

    <x-slot name="description">
        <span class="text-gray-400 font-medium italic text-sm">
            {{ __('Update your account identity and visibility settings.') }}
        </span>
    </x-slot>

    <x-slot name="form">
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{photoName: null, photoPreview: null}" class="col-span-6">
                <x-jet-label for="photo" value="{{ __('Avatar') }}" class="ml-2 mb-2 text-gray-500 font-black text-xs uppercase tracking-widest italic" />

                <input type="file" class="hidden" wire:model="photo" x-ref="photo"
                       x-on:change="photoName = $refs.photo.files[0].name; const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL($refs.photo.files[0]);" />

                <div class="flex items-center space-x-6 bg-gray-50 p-6 rounded-[2rem] border border-gray-100">
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-tr from-[#FF0050] to-[#8338ec] rounded-[1.5rem] opacity-75 group-hover:opacity-100 transition duration-300 blur-sm"></div>

                        <div class="relative" x-show="! photoPreview">
                            <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}" class="rounded-[1.4rem] h-24 w-24 object-cover border-4 border-white">
                        </div>

                        <div class="relative" x-show="photoPreview" style="display: none;">
                            <span class="block rounded-[1.4rem] h-24 w-24 border-4 border-white bg-cover bg-no-repeat bg-center"
                                  x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col space-y-2">
                        <button type="button" x-on:click.prevent="$refs.photo.click()" class="px-4 py-2 bg-white border border-gray-200 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-gray-50 transition shadow-sm">
                            {{ __('Change Photo') }}
                        </button>

                        @if ($this->user->profile_photo_path)
                            <button type="button" wire:click="deleteProfilePhoto" class="px-4 py-2 bg-red-50 text-red-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-100 transition">
                                {{ __('Remove') }}
                            </button>
                        @endif
                    </div>
                </div>

                <x-jet-input-error for="photo" class="mt-2 text-xs font-bold" />
            </div>
        @endif

        <div class="col-span-6 sm:col-span-4 mt-4">
            <x-jet-label for="name" value="{{ __('Full Name') }}" class="ml-2 text-gray-500 font-black text-xs uppercase tracking-widest italic" />
            <input id="name" type="text" class="block mt-1 w-full bg-gray-50 border-none rounded-2xl py-3 px-4 text-gray-700 font-bold focus:ring-2 focus:ring-[#FF0050]/20 focus:bg-white transition-all shadow-sm" wire:model.defer="state.name" autocomplete="name" />
            <x-jet-input-error for="name" class="mt-2 text-xs" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="username" value="{{ __('Username') }}" class="ml-2 text-gray-500 font-black text-xs uppercase tracking-widest italic" />
            <div class="relative">
                <span class="absolute left-4 top-3.5 text-[#8338ec] font-black text-sm">@</span>
                <input id="username" type="text" class="block mt-1 w-full bg-gray-50 border-none rounded-2xl py-3 pl-10 pr-4 text-gray-700 font-bold focus:ring-2 focus:ring-[#8338ec]/20 focus:bg-white transition-all shadow-sm" wire:model.defer="state.username" />
            </div>
            <x-jet-input-error for="username" class="mt-2 text-xs" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="visibility" value="{{ __('Privacy Settings') }}" class="ml-2 text-gray-500 font-black text-xs uppercase tracking-widest italic" />
            <select id="visibility" class="block mt-1 w-full bg-gray-50 border-none rounded-2xl py-3 px-4 text-gray-700 font-bold text-sm focus:ring-2 focus:ring-gray-200 transition-all cursor-pointer shadow-sm" wire:model.defer="state.is_private">
                <option value="0">🌍 Public Account</option>
                <option value="1">🔒 Private Account</option>
            </select>
            <x-jet-input-error for="is_private" class="mt-2 text-xs" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="email" value="{{ __('Email Address') }}" class="ml-2 text-gray-500 font-black text-xs uppercase tracking-widest italic" />
            <input id="email" type="email" class="block mt-1 w-full bg-gray-50 border-none rounded-2xl py-3 px-4 text-gray-700 font-bold focus:ring-2 focus:ring-gray-200 focus:bg-white transition-all shadow-sm" wire:model.defer="state.email" />
            <x-jet-input-error for="email" class="mt-2 text-xs" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-jet-action-message class="mr-3 font-bold text-green-500 italic" on="saved">
            {{ __('Changes updated.') }}
        </x-jet-action-message>

        <button wire:loading.attr="disabled" wire:target="photo" class="inline-flex items-center px-8 py-3 bg-gray-900 border border-transparent rounded-2xl font-black text-xs text-white uppercase tracking-[0.2em] italic hover:bg-black active:scale-95 transition-all shadow-xl shadow-gray-200">
            {{ __('Save Profile') }}
        </button>
    </x-slot>
</x-jet-form-section>
