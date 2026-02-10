<div class="container px-4 mx-auto">

<style>
    input, textarea, button, select, a {
        -webkit-tap-highlight-color: rgba(0,0,0,0);
    }
    button:focus { outline: none !important; }
</style>

<div class="flex justify-center my-16">

    <div class="bg-white/80 backdrop-blur-xl w-full max-w-sm rounded-3xl shadow-xl overflow-hidden border border-slate-100">

        {{-- Cover --}}
        <div class="relative h-40">
            <div class="absolute inset-0 bg-gradient-to-r from-[#FF0050]/70 to-[#8338ec]/70"></div>
            <img
                class="absolute h-full w-full object-cover mix-blend-overlay"
                src="https://images.unsplash.com/photo-1448932133140-b4045783ed9e?auto=format&fit=crop&w=800&q=80"
                alt="cover"
            >
        </div>

        {{-- Avatar --}}
        <div class="relative -mt-14 flex justify-center">
            <div class="h-28 w-28 rounded-full border-4 border-white shadow-xl overflow-hidden bg-white">
                <img
                    class="object-cover w-full h-full"
                    src="{{ $user->profile_photo_url }}"
                    alt="{{ $user->name }}"
                >
            </div>
        </div>

        {{-- Infos --}}
        <div class="mt-4 text-center px-6">
            <h1 class="text-xl font-bold text-slate-800">
                {{ $user->name }}
            </h1>
            <p class="text-sm text-slate-500">
                {{ '@' . $user->username }}
            </p>

            {{-- Follow button --}}
            @can('is-not-user-profile', $user)
            <div class="mt-4">
                @if($user->isFollowed->count())
                    <button
                        wire:click="incrementFollow({{ $user->id }})"
                        class="px-6 py-2 text-sm font-semibold text-white rounded-full
                               bg-gradient-to-r from-rose-500 to-red-600
                               hover:from-rose-600 hover:to-red-700
                               shadow-md transition-all duration-300">

                        <span wire:loading wire:target="incrementFollow({{ $user->id }})">
                            Unfollowing...
                        </span>
                        <span wire:loading.remove wire:target="incrementFollow({{ $user->id }})">
                            Unfollow
                        </span>
                    </button>
                @else
                    <button
                        wire:click="incrementFollow({{ $user->id }})"
                        class="px-6 py-2 text-sm font-semibold text-white rounded-full
                               bg-gradient-to-r from-[#8338ec] to-[#FF0050]
                               hover:opacity-90
                               shadow-md transition-all duration-300">

                        <span wire:loading wire:target="incrementFollow({{ $user->id }})">
                            Following...
                        </span>
                        <span wire:loading.remove wire:target="incrementFollow({{ $user->id }})">
                            Follow
                        </span>
                    </button>
                @endif
            </div>
            @endcan
        </div>

        {{-- Stats --}}
        <div class="mt-8 border-t border-slate-100">
            <div class="flex justify-around py-6 text-center">
                <div>
                    <p class="text-xl font-bold text-slate-800">
                        {{ $followersCount }}
                    </p>
                    <p class="text-sm text-slate-500">Followers</p>
                </div>

                <div>
                    <p class="text-xl font-bold text-slate-800">
                        {{ $followingsCount }}
                    </p>
                    <p class="text-sm text-slate-500">Following</p>
                </div>

                <div>
                    <p class="text-xl font-bold text-slate-800">
                        {{ $postsCount }}
                    </p>
                    <p class="text-sm text-slate-500">Posts</p>
                </div>
            </div>
        </div>

    </div>

</div>
</div>
