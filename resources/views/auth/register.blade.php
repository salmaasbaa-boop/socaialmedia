<x-guest-layout>
    <div class="w-full max-w-[460px] z-10 my-10">
        <div class="glass rounded-[2.5rem] p-10 sm:p-12 shadow-[0_20px_50px_rgba(0,0,0,0.5)] transition-all">

            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold tracking-tight text-white italic bg-clip-text text-transparent bg-gradient-to-r from-[#FF0050] to-[#8338ec]">
                    Create Account
                </h1>
                <p class="text-gray-400 text-sm mt-3 font-medium px-4">
                    Sign up to see photos and videos from your friends.
                </p>
            </div>

            <x-jet-validation-errors class="mb-4 text-red-500 text-xs" />

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="group">
                    <div class="flex items-center bg-[#1a1a1a] border-2 border-transparent focus-within:border-[#D300C5] rounded-2xl px-5 transition-all duration-300">
                        <input id="name" type="text" name="name" placeholder="Full Name" :value="old('name')" required autofocus class="bg-transparent border-none text-white w-full py-4 focus:ring-0 text-sm placeholder-gray-600 font-medium" />
                    </div>
                </div>

                <div class="group">
                    <div class="flex items-center bg-[#1a1a1a] border-2 border-transparent focus-within:border-[#8338ec] rounded-2xl px-5 transition-all duration-300">
                        <input id="username" type="text" name="username" placeholder="Username" :value="old('username')" required class="bg-transparent border-none text-white w-full py-4 focus:ring-0 text-sm placeholder-gray-600 font-medium" />
                    </div>
                </div>

                <div class="group">
                    <div class="flex items-center bg-[#1a1a1a] border-2 border-transparent focus-within:border-[#D300C5] rounded-2xl px-5 transition-all duration-300">
                        <input id="email" type="email" name="email" placeholder="Email Address" :value="old('email')" required class="bg-transparent border-none text-white w-full py-4 focus:ring-0 text-sm placeholder-gray-600 font-medium" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-center bg-[#1a1a1a] border-2 border-transparent focus-within:border-[#8338ec] rounded-2xl px-5 transition-all duration-300">
                        <input id="password" type="password" name="password" placeholder="Password" required autocomplete="new-password" class="bg-transparent border-none text-white w-full py-4 focus:ring-0 text-sm placeholder-gray-600 font-medium" />
                    </div>
                    <div class="flex items-center bg-[#1a1a1a] border-2 border-transparent focus-within:border-[#8338ec] rounded-2xl px-5 transition-all duration-300">
                        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Confirm" required autocomplete="new-password" class="bg-transparent border-none text-white w-full py-4 focus:ring-0 text-sm placeholder-gray-600 font-medium" />
                    </div>
                </div>

                @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                    <div class="py-2 px-1">
                        <label class="flex items-start cursor-pointer group">
                            <x-jet-checkbox name="terms" id="terms" class="mt-1 bg-[#262626] border-white/10 text-[#FF0050] focus:ring-offset-0 focus:ring-[#FF0050] rounded" />
                            <div class="ml-3 text-[11px] text-gray-500 leading-relaxed group-hover:text-gray-400 transition-colors">
                                I agree to the <a target="_blank" href="{{ route('terms.show') }}" class="text-[#FF0050] font-bold hover:underline">Terms of Service</a> and <a target="_blank" href="{{ route('policy.show') }}" class="text-[#FF0050] font-bold hover:underline">Privacy Policy</a>
                            </div>
                        </label>
                    </div>
                @endif

                <button class="w-full bg-gradient-to-r from-[#FF0050] via-[#D300C5] to-[#8338ec] hover:scale-[1.02] active:scale-[0.98] text-white font-bold py-4 rounded-2xl shadow-[0_10px_25px_rgba(211,0,197,0.25)] transition-all mt-4">
                    Sign Up
                </button>
            </form>

            <div class="relative my-10">
                <div class="absolute inset-0 flex items-center"><span class="w-full border-t border-white/10"></span></div>
                <div class="relative flex justify-center text-[10px] font-black uppercase tracking-[0.2em]"><span class="bg-[#121212] px-4 text-gray-600">Quick Connect</span></div>
            </div>

            <div class="flex justify-center">
                <button class="w-full flex items-center justify-center py-3.5 bg-[#1a1a1a] border border-white/10 rounded-2xl hover:bg-[#252525] transition-all group">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform" alt="Google">
                    <span class="text-sm font-bold text-white">Continue with Google</span>
                </button>
            </div>
        </div>

        <div class="mt-6 p-8 glass rounded-[1.8rem] text-center border-white/5 shadow-xl">
            <p class="text-sm font-medium text-gray-400">
                Already have an account?
                <a href="{{ route('login') }}" class="text-[#8338ec] font-extrabold hover:text-[#FF0050] ml-1 transition-all underline-offset-4 hover:underline">Log in</a>
            </p>
        </div>
    </div>
</x-guest-layout>
