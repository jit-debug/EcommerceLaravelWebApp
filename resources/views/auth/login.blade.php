<x-guest-layout>
   
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-indigo-100 to-indigo-50 px-4 py-12">
        
        <div class="max-w-md w-full bg-white rounded-3xl shadow-2xl p-8 space-y-6 transform transition duration-500 hover:scale-105 opacity-0 translate-y-6">

          
            <x-auth-session-status class="mb-4" :status="session('status')" />

           
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Login to Your Account</h2>

           
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
 
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-500" />
                </div>

                 
                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-500" />
                </div>
 
                <div class="mt-4">
                    {!! NoCaptcha::display() !!}
                </div>

               
                <div class="flex items-center">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                        <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                    </label>
                </div>

             
                <div class="flex items-center justify-between mt-4">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-gray-600 hover:text-indigo-700 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif

                    <x-primary-button class="ml-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-md transition">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

    
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const formCard = document.querySelector("div.max-w-md");
            setTimeout(() => {
                formCard.classList.remove("opacity-0", "translate-y-6");
                formCard.classList.add("opacity-100", "translate-y-0", "transition", "duration-700", "ease-out");
            }, 150);
        });
    </script>
</x-guest-layout>
