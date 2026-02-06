@extends('layouts.landing')

@section('content')
    <div class="bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 text-white">
        <header class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
            <div class="text-2xl font-black tracking-tight text-white uppercase">
                Vencify<span class="text-indigo-400">.</span>
            </div>
            <div class="hidden md:flex items-center gap-6 text-xs font-black uppercase tracking-widest text-slate-300">
                <a href="#beneficios" class="hover:text-white">Benefícios</a>
                <a href="#recursos" class="hover:text-white">Recursos</a>
                <a href="#depoimentos" class="hover:text-white">Depoimentos</a>
                <a href="#faq" class="hover:text-white">Dúvidas</a>
            </div>
            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    <a href="{{ route('login') }}"
                        class="text-xs font-black uppercase tracking-widest text-slate-200 hover:text-white">
                        Entrar
                    </a>
                @endif
                <a href="#contato"
                    class="inline-flex items-center px-4 py-2 bg-white text-slate-900 text-xs font-black uppercase tracking-widest rounded-lg hover:bg-slate-100 transition">
                    Quero uma demonstração
                </a>
            </div>
        </header>

        <section class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div class="space-y-6">
                <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-white/10 text-slate-200 border border-white/10">
                    Gestão inteligente de prazos contábeis
                </span>
                <h1 class="text-4xl sm:text-5xl font-black tracking-tight text-white leading-tight">
                    Um ecossistema completo para seu escritório crescer com segurança.
                </h1>
                <p class="text-base text-slate-300 leading-relaxed">
                    Centralize prazos, automatize alertas e acompanhe riscos em tempo real. O Vencify ajuda sua equipe a
                    entregar mais, com menos esforço e mais controle.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="#contato"
                        class="inline-flex items-center px-5 py-3 bg-indigo-500 text-white text-xs font-black uppercase tracking-widest rounded-lg hover:bg-indigo-400 transition">
                        Agendar demonstração
                    </a>
                    <a href="#recursos"
                        class="inline-flex items-center px-5 py-3 bg-transparent border border-white/30 text-white text-xs font-black uppercase tracking-widest rounded-lg hover:bg-white/10 transition">
                        Ver recursos
                    </a>
                </div>
                <div class="flex flex-wrap gap-6 text-xs text-slate-300">
                    <span>Alertas por e-mail</span>
                    <span>Agenda inteligente</span>
                    <span>Auditoria completa</span>
                </div>
                <div class="grid grid-cols-3 gap-4 pt-4">
                    <div>
                        <div class="text-2xl font-black text-white">+40%</div>
                        <div class="text-[10px] uppercase font-bold text-slate-400">Mais produtividade</div>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-white">-60%</div>
                        <div class="text-[10px] uppercase font-bold text-slate-400">Menos atrasos</div>
                    </div>
                    <div>
                        <div class="text-2xl font-black text-white">100%</div>
                        <div class="text-[10px] uppercase font-bold text-slate-400">Visibilidade</div>
                    </div>
                </div>
            </div>
            <div class="bg-white/5 rounded-2xl shadow-2xl border border-white/10 p-6 space-y-4 backdrop-blur">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-black uppercase tracking-widest text-slate-300">Visão do dia</span>
                    <span class="text-xs font-black text-indigo-300">Prazos críticos</span>
                </div>
                <div class="space-y-3">
                    <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/20">
                        <div class="text-xs font-black uppercase text-red-300">Atrasado</div>
                        <div class="text-sm font-bold text-white">DCTF Mensal - Cliente Alfa</div>
                        <div class="text-[10px] text-slate-300">Venceu há 2 dias</div>
                    </div>
                    <div class="p-4 rounded-xl bg-amber-500/10 border border-amber-500/20">
                        <div class="text-xs font-black uppercase text-amber-300">Em 2 dias</div>
                        <div class="text-sm font-bold text-white">Simples Nacional - Cliente Beta</div>
                        <div class="text-[10px] text-slate-300">Urgente</div>
                    </div>
                    <div class="p-4 rounded-xl bg-indigo-500/10 border border-indigo-500/20">
                        <div class="text-xs font-black uppercase text-indigo-300">Próximo</div>
                        <div class="text-sm font-bold text-white">Folha de Pagamento - Cliente Gama</div>
                        <div class="text-[10px] text-slate-300">Vence em 7 dias</div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <section class="max-w-7xl mx-auto px-6 py-12" id="beneficios">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 rounded-2xl border border-slate-200 shadow-sm bg-white">
                <h3 class="text-sm font-black uppercase text-indigo-600 mb-2">Mais produtividade</h3>
                <p class="text-sm text-gray-600">Elimine retrabalho com alertas automáticos e recorrências inteligentes.</p>
            </div>
            <div class="p-6 rounded-2xl border border-slate-200 shadow-sm bg-white">
                <h3 class="text-sm font-black uppercase text-indigo-600 mb-2">Melhores resultados</h3>
                <p class="text-sm text-gray-600">Acompanhe KPIs, riscos e urgências com visibilidade total.</p>
            </div>
            <div class="p-6 rounded-2xl border border-slate-200 shadow-sm bg-white">
                <h3 class="text-sm font-black uppercase text-indigo-600 mb-2">Mais tranquilidade</h3>
                <p class="text-sm text-gray-600">Histórico completo de ações e auditoria para segurança total.</p>
            </div>
        </div>
    </section>

    <section class="bg-slate-50" id="recursos">
        <div class="max-w-7xl mx-auto px-6 py-14 grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div class="space-y-4">
                <h2 class="text-2xl font-black text-gray-900">Tudo que o contador precisa, em um só lugar.</h2>
                <p class="text-sm text-gray-600">
                    Centralize prazos, documentos e responsabilidades. O Vencify organiza rotinas contábeis e evita
                    atrasos críticos com alertas inteligentes e histórico completo de ações.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li>• Controle total de obrigações e recorrências</li>
                    <li>• Agenda visual com filtros avançados</li>
                    <li>• Histórico e auditoria de todas as ações</li>
                    <li>• Painel com indicadores de risco</li>
                </ul>
            </div>
            <div class="space-y-4">
                <div class="p-5 rounded-2xl border border-gray-200 bg-white">
                    <div class="text-xs font-black uppercase text-gray-400">Agenda</div>
                    <div class="text-sm font-bold text-gray-800">Visão mensal e semanal por cliente</div>
                    <div class="text-xs text-gray-500">Filtros avançados e urgência por cor</div>
                </div>
                <div class="p-5 rounded-2xl border border-gray-200 bg-white">
                    <div class="text-xs font-black uppercase text-gray-400">Alertas</div>
                    <div class="text-sm font-bold text-gray-800">E-mails automáticos com link direto</div>
                    <div class="text-xs text-gray-500">Recorrências mensais por dia útil</div>
                </div>
                <div class="p-5 rounded-2xl border border-gray-200 bg-white">
                    <div class="text-xs font-black uppercase text-gray-400">Equipe</div>
                    <div class="text-sm font-bold text-gray-800">Distribuição por responsável</div>
                    <div class="text-xs text-gray-500">Transparência e produtividade</div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-14" id="depoimentos">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-900">Quem conhece, confia e recomenda.</h2>
                <p class="text-sm text-gray-600">Depoimentos reais de escritórios que ganharam controle total.</p>
            </div>
            <a href="#contato"
                class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white text-xs font-black uppercase tracking-widest rounded-lg hover:bg-indigo-700 transition">
                Quero ver na prática
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 rounded-2xl border border-gray-200 shadow-sm bg-white">
                <p class="text-sm text-gray-600">“Reduzimos atrasos e conseguimos priorizar o que realmente importa.”</p>
                <div class="mt-4 text-xs font-black uppercase text-gray-500">Grupo Alfa Contabilidade</div>
            </div>
            <div class="p-6 rounded-2xl border border-gray-200 shadow-sm bg-white">
                <p class="text-sm text-gray-600">“A agenda com filtros mudou nossa rotina. Tudo visível em segundos.”</p>
                <div class="mt-4 text-xs font-black uppercase text-gray-500">Beta Assessoria</div>
            </div>
            <div class="p-6 rounded-2xl border border-gray-200 shadow-sm bg-white">
                <p class="text-sm text-gray-600">“Com o histórico de auditoria, a equipe ganhou segurança total.”</p>
                <div class="mt-4 text-xs font-black uppercase text-gray-500">Gama Contábil</div>
            </div>
        </div>
    </section>

    <section class="bg-slate-50" id="faq">
        <div class="max-w-7xl mx-auto px-6 py-14">
            <h2 class="text-2xl font-black text-gray-900 mb-6">Dúvidas frequentes</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 rounded-2xl border border-gray-200 bg-white">
                    <div class="text-sm font-black text-gray-900">É difícil começar?</div>
                    <p class="text-sm text-gray-600 mt-2">Não. O time acompanha a implantação e a configuração inicial.</p>
                </div>
                <div class="p-6 rounded-2xl border border-gray-200 bg-white">
                    <div class="text-sm font-black text-gray-900">Consigo configurar recorrências?</div>
                    <p class="text-sm text-gray-600 mt-2">Sim, com ajuste automático para dia útil.</p>
                </div>
                <div class="p-6 rounded-2xl border border-gray-200 bg-white">
                    <div class="text-sm font-black text-gray-900">Existe histórico de ações?</div>
                    <p class="text-sm text-gray-600 mt-2">Sim, com auditoria completa por usuário e entidade.</p>
                </div>
                <div class="p-6 rounded-2xl border border-gray-200 bg-white">
                    <div class="text-sm font-black text-gray-900">Posso ver os riscos do mês?</div>
                    <p class="text-sm text-gray-600 mt-2">Sim, com dashboard de risco e KPIs.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-slate-950" id="contato">
        <div class="max-w-7xl mx-auto px-6 py-14 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            <div class="space-y-4">
                <h2 class="text-2xl font-black text-white">Pronto para transformar sua rotina contábil?</h2>
                <p class="text-sm text-slate-300">
                    Fale com a equipe Vencify e receba uma apresentação personalizada para o seu escritório.
                </p>
                <div class="grid grid-cols-3 gap-4 pt-4">
                    <div class="p-4 rounded-2xl border border-white/10 bg-white/5 shadow-sm backdrop-blur">
                        <div class="text-xs font-black uppercase text-slate-400">Onboarding</div>
                        <div class="text-sm font-bold text-white">Implantação assistida</div>
                    </div>
                    <div class="p-4 rounded-2xl border border-white/10 bg-white/5 shadow-sm backdrop-blur">
                        <div class="text-xs font-black uppercase text-slate-400">Suporte</div>
                        <div class="text-sm font-bold text-white">Time especializado</div>
                    </div>
                    <div class="p-4 rounded-2xl border border-white/10 bg-white/5 shadow-sm backdrop-blur">
                        <div class="text-xs font-black uppercase text-slate-400">Segurança</div>
                        <div class="text-sm font-bold text-white">Auditoria completa</div>
                    </div>
                </div>
            </div>
            <form class="bg-white border border-white/10 rounded-2xl p-6 shadow-2xl space-y-4"
                action="{{ route('landing.contact') }}" method="post">
                @csrf
                @if (session('contact_sent'))
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs text-emerald-700">
                        Obrigado! Recebemos seu contato e responderemos em breve.
                    </div>
                @endif
                @if ($errors->any())
                    <div class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">
                        Verifique os campos e tente novamente.
                    </div>
                @endif
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Nome</label>
                    <input type="text" name="nome" required value="{{ old('nome') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                        placeholder="Seu nome">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">E-mail</label>
                    <input type="email" name="email" required value="{{ old('email') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                        placeholder="contato@escritorio.com">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Telefone / WhatsApp</label>
                    <input type="text" name="telefone" value="{{ old('telefone') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                        placeholder="(11) 99999-9999">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Mensagem</label>
                    <textarea rows="3" name="mensagem" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                        placeholder="Quero uma demonstração">{{ old('mensagem') }}</textarea>
                </div>
                <button type="submit"
                    class="w-full inline-flex justify-center px-4 py-3 bg-indigo-600 text-white text-xs font-black uppercase tracking-widest rounded-lg hover:bg-indigo-700 transition">
                    Enviar contato
                </button>
                <p class="text-[10px] text-gray-400 text-center">Responderemos em até 1 dia útil.</p>
            </form>
        </div>
    </section>

    <footer class="border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-xs text-gray-500">© 2026 Vencify. Todos os direitos reservados.</div>
            <div class="flex items-center gap-4 text-xs text-gray-500">
                <a href="{{ route('login') }}" class="hover:text-gray-700">Acessar sistema</a>
                <span>vencify.com.br</span>
            </div>
        </div>
    </footer>
@endsection
