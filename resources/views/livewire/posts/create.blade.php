<div class="flex flex-col sm:justify-center items-center pt-10 sm:pt-0">
    <div class="w-11/12 lg:w-full md:w-full sm:max-w-xl mt-6 px-8 py-10 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.05)] overflow-hidden rounded-[2.5rem] mb-12 border border-gray-50">

        <div class="mb-8 text-center">
            <h2 class="text-2xl font-black text-gray-800 tracking-tight uppercase italic">
                Create New <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#FF0050] to-[#8338ec]">Post</span>
            </h2>
            <p class="text-gray-400 text-sm font-medium">Share your latest moment with your followers</p>
        </div>

        <x-jet-validation-errors class="mb-4 text-red-500 text-xs font-bold" />

        <form method="POST" wire:submit.prevent="submit" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="group">
                <x-jet-label for="title" value="{{ __('Title') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />
                <input id="title" type="text" wire:model.lazy="title"
                    class="block w-full bg-gray-50 border-none rounded-2xl py-3 px-4 text-gray-700 focus:ring-2 focus:ring-[#FF0050]/20 focus:bg-white transition-all duration-300"
                    placeholder="Give a catchy title...">
            </div>

            <div class="group">
                <x-jet-label for="location" value="{{ __('Location') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />
                <div class="relative">
                    <input id="location" type="text" wire:model.lazy="location"
                        class="block w-full bg-gray-50 border-none rounded-2xl py-3 px-10 text-gray-700 focus:ring-2 focus:ring-[#8338ec]/20 focus:bg-white transition-all duration-300"
                        placeholder="Where was this?">
                    <svg class="w-4 h-4 absolute left-4 top-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
            </div>

            <div>
                <x-jet-label for="body" value="{{ __('Description') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />
                <textarea rows="4" wire:model.lazy="body"
                    class="block w-full bg-gray-50 border-none rounded-3xl py-3 px-4 text-gray-700 focus:ring-2 focus:ring-[#D300C5]/20 focus:bg-white transition-all duration-300 shadow-inner"
                    placeholder="Write your caption here..."></textarea>
            </div>

            @if($file)
            <div class="mt-4 p-2 bg-gray-50 rounded-[2rem] border-2 border-dashed border-gray-200">
               @if(in_array($file->extension(), $this->imageFormats))
                    <div class="relative group overflow-hidden rounded-[1.5rem]">
                        <img class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110" src="{{ $file->temporaryUrl() }}">
                        <div class="absolute inset-0 bg-black/20 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="text-white text-xs font-bold uppercase tracking-widest">Image Preview</span>
                        </div>
                    </div>
               @elseif(in_array($file->extension(), $this->videoFormats))
                    <video controls class="w-full rounded-[1.5rem] shadow-lg">
                        <source src="{{ $file->temporaryUrl() }}" type="video/{{ $file->extension() }}">
                    </video>
               @else
                    <div class="p-4 text-center">
                        <p class="text-[#FF0050] text-xs font-bold uppercase tracking-tighter">Invalid File Format</p>
                    </div>
               @endif
            </div>
            @endif

            <div x-data="{ isUploading: false, progress: 0 }"
                x-on:livewire-upload-start="isUploading = true"
                x-on:livewire-upload-finish="isUploading = false"
                x-on:livewire-upload-error="isUploading = false"
                x-on:livewire-upload-progress="progress = $event.detail.progress"
                class="relative">

                <x-jet-label value="{{ __('Upload Media') }}" class="ml-2 mb-1 text-gray-500 font-bold text-xs uppercase" />

                <label class="flex flex-col items-center justify-center w-full h-32 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200 hover:border-[#8338ec]/50 hover:bg-white transition-all cursor-pointer group">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6">
                        <svg class="w-8 h-8 text-gray-400 group-hover:text-[#8338ec] transition-colors mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                        <p class="text-xs text-gray-500 font-medium">Click to upload photo or video</p>
                    </div>
                    <input type="file" wire:model="file" class="hidden">
                </label>

                <div x-show="isUploading" class="mt-4">
                    <div class="w-full bg-gray-200 rounded-full h-1.5 overflow-hidden">
                        <div class="bg-gradient-to-r from-[#FF0050] to-[#8338ec] h-1.5 rounded-full transition-all duration-300" :style="'width:' + progress + '%'"></div>
                    </div>
                    <div class="text-[10px] text-right mt-1 font-bold text-[#8338ec]" x-text="progress + '%'"></div>
                </div>

                <div wire:loading wire:target="file" class="absolute top-0 right-0">
                    <div class="animate-spin rounded-full h-4 w-4 border-2 border-[#FF0050] border-t-transparent"></div>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-black py-4 rounded-2xl shadow-xl shadow-gray-200 transition-all transform active:scale-[0.98] flex items-center justify-center space-x-2 group">
                    <span class="tracking-widest">CREATE POST</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                </button>
            </div>

        </form>
    </div>
</div>
