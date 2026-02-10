<x-guest-layout>
    <div class="w-full max-w-[420px] z-10">
        <div class="glass rounded-[2.5rem] p-10 sm:p-12 shadow-[0_20px_50px_rgba(0,0,0,0.5)] transition-all">

            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-3xl bg-gradient-to-tr from-[#FF0050] via-[#D300C5] to-[#7638FA] p-[4px] mb-6 shadow-[0_0_30px_rgba(211,0,197,0.3)]">
                    <div class="bg-[#121212] w-full h-full rounded-[1.3rem] flex items-center justify-center">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
                <h1 class="text-3xl font-extrabold tracking-tight text-white">Welcome Back</h1>
                <p class="text-gray-400 text-sm mt-2 font-medium">Capture and share the world.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div class="group">
                    <div class="flex items-center bg-[#1a1a1a] border-2 border-transparent focus-within:border-[#D300C5] rounded-2xl px-5 transition-all duration-300 shadow-inner">
                        <input id="email" type="email" name="email" placeholder="Email or Username" required class="bg-transparent border-none text-white w-full py-4 focus:ring-0 text-sm placeholder-gray-600 font-medium" />
                    </div>
                </div>

                <div class="group">
                    <div class="flex items-center bg-[#1a1a1a] border-2 border-transparent focus-within:border-[#8338ec] rounded-2xl px-5 transition-all duration-300 shadow-inner">
                        <input id="password" type="password" name="password" placeholder="Password" required class="bg-transparent border-none text-white w-full py-4 focus:ring-0 text-sm placeholder-gray-600 font-medium" />
                    </div>
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#a855f7] hover:text-[#FF0050] transition-colors">Forgot password?</a>
                </div>

                <button class="w-full bg-gradient-to-r from-[#FF0050] via-[#D300C5] to-[#8338ec] hover:scale-[1.02] active:scale-[0.98] text-white font-bold py-4 rounded-2xl shadow-[0_10px_20px_rgba(211,0,197,0.3)] transition-all">
                    Log In
                </button>
            </form>

            <div class="relative my-10">
                <div class="absolute inset-0 flex items-center"><span class="w-full border-t border-white/10"></span></div>
                <div class="relative flex justify-center text-xs font-bold uppercase tracking-widest"><span class="bg-[#1c1c1c] px-4 text-gray-500">Or continue with</span></div>
            </div>

            <div class="flex gap-4">
                <button class="flex-1 flex items-center justify-center py-3.5 bg-[#1a1a1a] border border-white/10 rounded-2xl hover:bg-[#252525] transition-all">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5">
                </button>
                <button class="flex-1 flex items-center justify-center py-3.5 bg-[#1877F2] rounded-2xl hover:opacity-90 transition-all">
                    <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" class="w-5 h-5 filter brightness-0 invert">
                </button>
            </div>
        </div>

        <div class="mt-8 p-6 glass rounded-3xl text-center border-white/5">
            <p class="text-sm font-medium text-gray-400">
                Don't have an account?
                <a href="{{ route('register') }}" class="text-[#FF0050] font-extrabold hover:text-[#D300C5] ml-1 transition-colors">Sign Up</a>
            </p>
        </div>
    </div>
</x-guest-layout>
