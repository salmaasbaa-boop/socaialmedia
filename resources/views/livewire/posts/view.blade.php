<div class="relative">

    {{-- Styles spécifiques --}}
    @section('styles')
        <link rel="stylesheet" href="https://cdn.plyr.io/3.4.6/plyr.css">

        <style>
            .plyr {
                border-radius: 1rem;
                overflow: hidden;
                box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            }

            .alert-glass {
                background: rgba(255,255,255,0.8);
                backdrop-filter: blur(12px);
                border-radius: 1rem;
                box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            }
        </style>
    @endsection

    {{-- Alerts --}}
    @if(session()->has('success'))
        <div class="alert-glass border-l-4 border-emerald-500 text-emerald-700 px-6 py-4 my-4 text-center font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if(session()->has('error'))
        <div class="alert-glass border-l-4 border-rose-500 text-rose-700 px-6 py-4 my-4 text-center font-medium">
            {{ session('error') }}
        </div>
    @endif

    {{-- Posts --}}
    <div class="space-y-10">
        @forelse($posts as $post)
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
                @include('elements.post')
            </div>
        @empty
            {{-- Empty State --}}
            <div class="flex justify-center my-24">
                <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl p-10 max-w-md text-center">
                    <img
                        src="{{ asset('images/no-posts.png') }}"
                        alt="No posts"
                        class="w-full h-48 object-contain mb-6 rounded-xl"
                    >

                    <h2 class="text-xl font-bold text-slate-700">
                        {{ __('No Posts found 😕') }}
                    </h2>

                    <p class="text-slate-500 mt-2">
                        Start sharing something awesome ✨
                    </p>

                    <div class="mt-6 h-1.5 w-full bg-gradient-to-r from-[#FF0050] to-[#8338ec] rounded-full"></div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-10 flex justify-center">
        <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow px-6 py-3">
            {{ $posts->links() }}
        </div>
    </div>

    {{-- Modals --}}
    @include('elements.comments-post-modal')
    @include('elements.delete-post-modal')

    {{-- Scripts --}}
    @section('scripts')
        <script src="https://cdn.plyr.io/3.4.6/plyr.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const players = Plyr.setup('video', {
                    captions: { active: true },
                    tooltips: { controls: true, seek: true }
                });

                window.player = players;

                players.forEach((p) => {
                    p.on('play', (event) => {
                        players.forEach(other => {
                            if (other !== p) other.pause();
                        });
                    });
                });
            });
        </script>
    @endsection

</div>
