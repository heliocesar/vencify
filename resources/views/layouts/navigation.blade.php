<nav x-data="{ open: false, userDropdown: false }" class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-black tracking-tighter text-indigo-600 uppercase">
                        Vencify<span class="text-gray-300">.</span>
                    </span>
                </div>

                {{-- LINKS DESKTOP --}}
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex h-full">
                    <a href="{{ route('dashboard') }}"
                        class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-bold leading-5 transition {{ request()->routeIs('dashboard') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Dashboard
                    </a>

                    @if (auth()->user()->role === 'super_admin')
                        <a href="{{ route('offices.index') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-bold leading-5 transition {{ request()->routeIs('offices.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Escritórios
                        </a>
                    @endif

                    @if (auth()->user()->role !== 'super_admin')
                        <a href="{{ route('clients.index') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-bold leading-5 transition {{ request()->routeIs('clients.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Clientes
                        </a>
                        <a href="{{ route('deadlines.calendar') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-bold leading-5 transition {{ request()->routeIs('deadlines.calendar') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Agenda
                        </a>
                        <a href="{{ route('deadlines.index') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-bold leading-5 transition {{ request()->routeIs('deadlines.index', 'deadlines.create', 'deadlines.edit') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Vencimentos
                        </a>
                        <a href="{{ route('invoices.index') }}"
                            class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-bold leading-5 transition {{ request()->routeIs('invoices.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                            Notas Fiscais
                        </a>
                    @endif

                    <a href="{{ route('audit-logs.index') }}"
                        class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-bold leading-5 transition {{ request()->routeIs('audit-logs.index') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Auditoria
                    </a>
                    <a href="{{ route('manual.index') }}"
                        class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-bold leading-5 transition {{ request()->routeIs('manual.*') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Manual
                    </a>
                </div>
            </div>

            {{-- DESKTOP: INFO USUÁRIO --}}
            <div class="hidden sm:flex sm:items-center sm:ml-6 gap-3">
                <div class="text-right mr-2">
                    <p class="text-xs font-black text-gray-900 uppercase leading-none">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest mt-1">
                        {{ auth()->user()->role === 'super_admin' ? 'Administrador Geral' : Auth::user()->office->name ?? 'Escritório' }}
                    </p>
                </div>

                {{-- BOTÃO ALTERAR SENHA --}}
                <a href="{{ route('profile.password') }}" title="Segurança"
                    class="p-2.5 rounded-xl text-gray-400 bg-gray-50 hover:bg-indigo-50 hover:text-indigo-600 transition border border-transparent hover:border-indigo-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        class="inline-flex items-center px-4 py-2.5 text-xs font-black uppercase tracking-widest rounded-xl text-red-600 bg-red-50 hover:bg-red-100 transition">
                        Sair
                    </button>
                </form>
            </div>

            {{-- BOTÃO MOBILE --}}
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- MENU MOBILE --}}
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden bg-white border-t border-gray-100">
        <div class="pt-4 pb-2 px-4 bg-gray-50/50 border-b border-gray-100">
            <p class="text-sm font-black text-gray-800 uppercase leading-none">{{ Auth::user()->name }}</p>
            <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-tighter mt-1 italic">
                {{ auth()->user()->role === 'super_admin' ? '🛡️ Administrador Geral' : '🏢 ' . (Auth::user()->office->name ?? 'Meu Escritório') }}
            </p>
        </div>
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}"
                class="block pl-3 pr-4 py-2 border-l-4 text-base font-bold {{ request()->routeIs('dashboard') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600' }}">
                Dashboard
            </a>

            @if (auth()->user()->role === 'super_admin')
                <a href="{{ route('offices.index') }}"
                    class="block pl-3 pr-4 py-2 border-l-4 text-base font-bold {{ request()->routeIs('offices.*') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600 hover:bg-gray-50' }}">
                    Gerenciar Escritórios
                </a>
            @else
                <a href="{{ route('clients.index') }}"
                    class="block pl-3 pr-4 py-2 border-l-4 text-base font-bold {{ request()->routeIs('clients.*') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600' }}">
                    Clientes
                </a>
                <a href="{{ route('deadlines.calendar') }}"
                    class="block pl-3 pr-4 py-2 border-l-4 text-base font-bold {{ request()->routeIs('deadlines.calendar') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600' }}">
                    Agenda
                </a>
                <a href="{{ route('deadlines.index') }}"
                    class="block pl-3 pr-4 py-2 border-l-4 text-base font-bold {{ request()->routeIs('deadlines.index', 'deadlines.create', 'deadlines.edit') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600' }}">
                    Vencimentos
                </a>
                <a href="{{ route('invoices.index') }}"
                    class="block pl-3 pr-4 py-2 border-l-4 text-base font-bold {{ request()->routeIs('invoices.*') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600' }}">
                    Notas Fiscais
                </a>
            @endif

            <a href="{{ route('audit-logs.index') }}"
                class="block pl-3 pr-4 py-2 border-l-4 text-base font-bold {{ request()->routeIs('audit-logs.index') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600' }}">
                Auditoria
            </a>
            <a href="{{ route('manual.index') }}"
                class="block pl-3 pr-4 py-2 border-l-4 text-base font-bold {{ request()->routeIs('manual.*') ? 'border-indigo-500 text-indigo-700 bg-indigo-50' : 'border-transparent text-gray-600' }}">
                Manual
            </a>

            <hr class="border-gray-100 my-2">

            {{-- Link de Alterar Senha Mobile --}}
            <a href="{{ route('profile.password') }}"
                class="block pl-3 pr-4 py-2 border-l-4 text-base font-bold border-transparent text-gray-500 hover:bg-indigo-50 hover:text-indigo-600">
                Alterar Minha Senha
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-bold text-red-600 hover:bg-red-50">
                    Sair do Sistema
                </button>
            </form>
        </div>
    </div>
</nav>
