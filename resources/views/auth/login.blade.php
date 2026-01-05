<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gray-50 px-4">

        <div class="w-full max-w-md">
            {{-- Logo e Boas-vindas --}}
            <div class="text-center mb-10">
                <h1 class="text-4xl font-black text-indigo-600 tracking-tighter uppercase italic">
                    Vencify<span class="text-gray-300">.</span>
                </h1>
                <p class="text-gray-500 font-medium mt-2">Gestão inteligente de prazos contábeis</p>
            </div>

            <div class="bg-white shadow-2xl rounded-3xl border border-gray-100 overflow-hidden">
                <div class="p-8 sm:p-10">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Acesse sua conta</h2>

                    <x-auth-session-status class="mb-4" :status="session('status')" />
                    <x-auth-validation-errors class="mb-4 text-red-600 text-sm font-bold uppercase italic"
                        :errors="$errors" />

                    <form method="POST" action="{{ route('login') }}" class="space-y-6">
                        @csrf

                        {{-- Email --}}
                        <div>
                            <label for="email"
                                class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">E-mail
                                Corporativo</label>
                            <input id="email" type="email" name="email" :value="old('email')" required
                                autofocus
                                class="w-full rounded-2xl border-gray-100 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-4 text-sm font-medium transition-all"
                                placeholder="exemplo@escritorio.com">
                        </div>

                        {{-- Senha --}}
                        <div>
                            <div class="flex justify-between mb-2 ml-1">
                                <label for="password"
                                    class="text-xs font-black text-gray-400 uppercase tracking-widest">Senha</label>
                                @if (Route::has('password.request'))
                                    <a class="text-[10px] font-bold text-indigo-600 uppercase tracking-tighter hover:underline"
                                        href="{{ route('password.request') }}">
                                        Esqueceu?
                                    </a>
                                @endif
                            </div>
                            <input id="password" type="password" name="password" required
                                autocomplete="current-password"
                                class="w-full rounded-2xl border-gray-100 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 p-4 text-sm font-medium transition-all"
                                placeholder="••••••••">
                        </div>

                        {{-- Lembrar-me --}}
                        <div class="flex items-center ml-1">
                            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                                <input id="remember_me" type="checkbox"
                                    class="rounded-md border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                    name="remember">
                                <span
                                    class="ml-2 text-xs font-bold text-gray-500 uppercase tracking-tight">{{ __('Manter conectado') }}</span>
                            </label>
                        </div>

                        {{-- Botão Entrar --}}
                        <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl shadow-xl shadow-indigo-100 transition-all transform hover:-translate-y-1 active:scale-95 uppercase tracking-widest text-sm">
                            {{ __('Entrar no Sistema') }}
                        </button>
                    </form>
                </div>

                {{-- Rodapé do Card --}}
                <div class="bg-gray-50 border-t border-gray-100 p-6 text-center">
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-tighter">
                        &copy; {{ date('Y') }} Vencify - Painel do Contador
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
