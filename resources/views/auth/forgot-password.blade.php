<x-guest-layout>
    <div class="min-h-screen bg-gradient-to-br from-indigo-600 to-indigo-900 flex flex-col justify-center py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
        
        {{-- Cabeçalho da Página --}}
        <div class="sm:mx-auto sm:w-full sm:max-w-md text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 sm:w-20 sm:h-20 bg-white rounded-[2rem] shadow-2xl mb-4 sm:mb-6">
                <svg class="w-8 h-8 sm:w-10 sm:h-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight uppercase">Recuperar Acesso</h2>
            <p class="mt-2 text-sm sm:text-base text-indigo-100 font-medium max-w-xs mx-auto">
                Enviaremos um link de redefinição para o seu e-mail corporativo.
            </p>
        </div>

        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white/95 backdrop-blur-sm py-8 px-6 sm:py-10 sm:px-12 shadow-[0_20px_50px_rgba(0,0,0,0.3)] rounded-[2.5rem] border border-white/20">
                
                {{-- Alertas de Status e Erros --}}
                @if (session('status'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-2xl flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-500 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-green-800 text-xs sm:text-sm font-bold leading-tight">{{ session('status') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-2xl">
                        <ul class="text-red-600 text-[10px] sm:text-xs font-black uppercase tracking-widest space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 ml-1">
                            E-mail Cadastrado
                        </label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                            placeholder="exemplo@vencify.com.br"
                            class="block w-full px-5 py-4 border-gray-100 bg-gray-50/50 rounded-2xl text-gray-700 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all text-sm sm:text-base outline-none border">
                    </div>

                    <div class="flex flex-col gap-4 pt-2">
                        <button type="submit" 
                            class="w-full flex justify-center py-4 px-4 border border-transparent text-xs sm:text-sm font-black rounded-2xl text-white bg-indigo-600 hover:bg-indigo-700 active:scale-95 focus:outline-none focus:ring-4 focus:ring-indigo-500/30 transition-all shadow-xl shadow-indigo-200 uppercase tracking-[0.15em]">
                            Enviar Link por E-mail
                        </button>

                        <a href="{{ route('login') }}" 
                            class="group flex items-center justify-center gap-2 text-[10px] sm:text-xs font-black text-gray-400 hover:text-indigo-600 transition-colors uppercase tracking-widest">
                            <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Voltar para o Login
                        </a>
                    </div>
                </form>

                {{-- Rodapé Interno --}}
                <div class="mt-10 pt-8 border-t border-gray-50 text-center">
                    <span class="text-[9px] sm:text-[10px] text-gray-300 font-black uppercase tracking-[0.3em] italic">
                        Vencify Security Protocol
                    </span>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>