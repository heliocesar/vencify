@extends('layouts.app')

@section('header')
    <h1 class="text-xl font-semibold text-gray-800 tracking-tight">Dashboard</h1>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6">

        {{-- CARDS DE RESUMO --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

            {{-- Card de Clientes - Agora mostrando apenas Ativos --}}
            <a href="{{ route('clients.index') }}" class="hover:opacity-80 transition">
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-l-4 border-l-indigo-500">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Clientes Ativos</h3>
                    <p class="text-2xl font-black text-indigo-600 mt-1">{{ $totalClientsActive }}</p>
                </div>
            </a>

            {{-- Card de Pendentes --}}
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-l-4 border-l-red-500">
                <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Vencimentos Pendentes</h3>
                <p class="text-2xl font-black text-red-600 mt-1">{{ $totalPending }}</p>
            </div>

            {{-- Card de Concluídos --}}
            <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-l-4 border-l-green-500">
                <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Vencimentos Concluídos</h3>
                <p class="text-2xl font-black text-green-600 mt-1">{{ $totalDone }}</p>
            </div>

                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-l-4 border-l-red-500">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Atrasados</h3>
                    <p class="text-2xl font-black text-red-600 mt-1">{{ $overdueCount }}</p>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-l-4 border-l-orange-500">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Vencem Hoje</h3>
                    <p class="text-2xl font-black text-orange-600 mt-1">{{ $dueTodayCount }}</p>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-l-4 border-l-yellow-500">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Vencem em 7 dias</h3>
                    <p class="text-2xl font-black text-yellow-600 mt-1">{{ $dueIn7Count }}</p>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm border-l-4 border-l-indigo-500">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Críticos (até 2 dias)</h3>
                    <p class="text-2xl font-black text-indigo-600 mt-1">{{ $criticalCount }}</p>
                </div>

        </div>

        {{-- NOVO BLOCO: CONTROLE DE HONORÁRIOS --}}
        <div class="mb-8">
            <h2 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Gestão de Honorários
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                {{-- Total a Receber --}}
                <div
                    class="md:col-span-1 bg-indigo-600 p-5 rounded-2xl shadow-lg shadow-indigo-100 text-white flex flex-col justify-center">
                    <h3 class="text-[10px] font-bold uppercase opacity-80 tracking-wider">Total Mensal Previsto</h3>
                    <p class="text-3xl font-black mt-1">R$ {{ number_format($totalFees, 2, ',', '.') }}</p>
                    <span class="text-[9px] font-bold bg-white/20 mt-2 px-2 py-1 rounded-md w-fit italic">Baseado em
                        clientes ativos</span>
                </div>

                {{-- Lista de Próximos Recebimentos --}}
                <div class="md:col-span-2 bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase mb-4 tracking-wider">Próximos Vencimentos de
                        Honorários</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-3">
                        @forelse($upcomingFees as $fee)
                            <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                                <div class="flex flex-col">
                                    <span
                                        class="text-xs font-black text-gray-700 uppercase truncate max-w-[150px]">{{ $fee->name }}</span>
                                    <span class="text-[10px] font-bold text-indigo-500">Dia {{ $fee->due_day }}</span>
                                </div>
                                <span class="text-xs font-mono font-black text-gray-600">R$
                                    {{ number_format($fee->fee_value, 2, ',', '.') }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 italic">Nenhum honorário registrado.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- NOVO BLOCO: INDICADORES FINANCEIROS --}}
        <div class="mb-8">
            <h2 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-3 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Indicadores Financeiros (Estimativas)
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Horas economizadas</h3>
                    <p class="text-2xl font-black text-indigo-600 mt-1">{{ $estimatedHoursSaved }}h</p>
                    <p class="text-[10px] text-gray-400 mt-2">Base: {{ $doneOnTime }} prazos no prazo</p>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Economia de tempo</h3>
                    <p class="text-2xl font-black text-green-600 mt-1">
                        R$ {{ number_format($estimatedTimeSavings, 2, ',', '.') }}
                    </p>
                    <p class="text-[10px] text-gray-400 mt-2">R$ {{ number_format($hourlyRate, 2, ',', '.') }}/hora</p>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Atrasos evitados</h3>
                    <p class="text-2xl font-black text-emerald-600 mt-1">
                        R$ {{ number_format($estimatedDelayAvoided, 2, ',', '.') }}
                    </p>
                    <p class="text-[10px] text-gray-400 mt-2">R$ {{ number_format($lateFeePerDeadline, 2, ',', '.') }}/prazo</p>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Risco atual</h3>
                    <p class="text-2xl font-black text-red-600 mt-1">
                        R$ {{ number_format($estimatedRiskExposure, 2, ',', '.') }}
                    </p>
                    <p class="text-[10px] text-gray-400 mt-2">{{ $overdueCount }} prazos em atraso</p>
                </div>
            </div>
            <p class="text-[10px] text-gray-400 mt-3">
                Estimativas baseadas em {{ $avgMinutesPerDeadline }} min/prazo, custo/hora e multa média configuráveis.
            </p>
        </div>
        {{-- LISTA DE ALERTAS --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mt-6">
            <div class="p-5 border-b border-gray-100 bg-white flex justify-between items-center">
                <h2 class="text-md font-bold text-gray-800">Urgências e Próximos Prazos</h2>
                <a href="{{ route('deadlines.export-pdf') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-gray-800 text-white text-xs font-black uppercase rounded-xl hover:bg-black transition shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Baixar PDF
                </a>
            </div>

            {{-- VISÃO MOBILE: Cards --}}
            <div class="block sm:hidden divide-y divide-gray-100">
                @forelse ($upcomingDeadlines as $d)
                    @php
                        $diff = now()->startOfDay()->diffInDays($d->due_date, false);
                        $colorClass =
                            $diff < 0
                                ? 'bg-red-50'
                                : ($diff == 0
                                    ? 'bg-orange-50'
                                    : ($diff <= 2
                                        ? 'bg-yellow-50'
                                        : 'bg-white'));
                        $textColor =
                            $diff < 0
                                ? 'text-red-900'
                                : ($diff == 0
                                    ? 'text-orange-900'
                                    : ($diff <= 2
                                        ? 'text-yellow-900'
                                        : 'text-gray-700'));
                    @endphp
                    <div class="p-4 {{ $colorClass }} {{ $textColor }}">
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="font-black uppercase text-sm tracking-tight">{{ $d->client->name ?? 'Cliente não encontrado' }}</span>
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white/50 border border-current">
                                {{ $diff < 0 ? 'Atrasado ' . abs($diff) . 'd' : ($diff == 0 ? 'Hoje' : 'Faltam ' . $diff . 'd') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="opacity-80">{{ $d->type }}</span>
                            <span class="font-mono font-bold">{{ $d->due_date->format('d/m/Y') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="p-8 text-center text-gray-400 italic text-sm">Tudo em dia!</p>
                @endforelse
            </div>

            {{-- VISÃO DESKTOP: Tabela --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                        <tr>
                            <th class="px-6 py-4">Cliente</th>
                            <th class="px-6 py-4">Obrigação</th>
                            <th class="px-6 py-4 text-center">Vencimento</th>
                            <th class="px-6 py-4 text-right">Situação</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($upcomingDeadlines as $d)
                            @php
                                $diff = now()->startOfDay()->diffInDays($d->due_date, false);
                                $rowClass =
                                    $diff < 0
                                        ? 'bg-red-50 text-red-900'
                                        : ($diff == 0
                                            ? 'bg-orange-50 text-orange-900'
                                            : ($diff <= 2
                                                ? 'bg-yellow-50 text-yellow-900'
                                                : 'bg-white'));
                            @endphp
                            <tr class="{{ $rowClass }} hover:opacity-80 transition-opacity">
                                <td class="px-6 py-4 font-bold">{{ $d->client->name }}</td>
                                <td class="px-6 py-4">{{ $d->type }}</td>
                                <td class="px-6 py-4 text-center font-mono font-bold">{{ $d->due_date->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="text-[10px] font-black uppercase">
                                        {{ $diff < 0 ? 'Atrasado há ' . abs($diff) . ' dias' : ($diff == 0 ? 'Vence Hoje' : 'Faltam ' . $diff . ' dias') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ABA: CERTIFICADOS DIGITAIS A VENCER --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mt-8">
            <div class="p-5 border-b border-gray-100 bg-white flex justify-between items-center">
                <h2 class="text-md font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                    Certificados Digitais a Vencer
                </h2>
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Próximos 30 dias</span>
            </div>

            {{-- VISÃO MOBILE: CARDS EMPILHADOS --}}
            <div class="block sm:hidden divide-y divide-gray-100">
                @forelse ($upcomingCertificates as $cert)
                    @php
                        $daysToExpire = now()->startOfDay()->diffInDays($cert->expires_at, false);
                        $isExpired = $daysToExpire < 0;
                        $cardBg = $isExpired ? 'bg-red-50' : ($daysToExpire <= 7 ? 'bg-orange-50' : 'bg-white');
                    @endphp
                    <div class="p-4 {{ $cardBg }}">
                        <div class="flex justify-between items-start mb-1">
                            <a href="{{ route('clients.edit', $cert->client_id) }}"
                                class="font-black uppercase text-sm text-gray-800">
                                {{ $cert->client->name }}
                            </a>
                            {{-- Status visual de visualização no mobile --}}
                            @if ($cert->last_alert_viewed_at)
                                <span
                                    class="text-[9px] font-bold text-green-600 bg-green-100 px-2 py-0.5 rounded-full uppercase">Visto</span>
                            @else
                                <span
                                    class="text-[9px] font-bold text-yellow-600 bg-yellow-100 px-2 py-0.5 rounded-full uppercase">Pendente</span>
                            @endif
                        </div>

                        <div class="flex justify-between items-center text-xs">
                            <div class="flex flex-col">
                                <span class="text-gray-500">{{ $cert->name }}</span>
                                <span class="text-[10px] font-bold text-indigo-500 uppercase">{{ $cert->type }}</span>
                            </div>
                            <div class="text-right">
                                <p class="font-mono font-black {{ $isExpired ? 'text-red-600' : 'text-gray-700' }}">
                                    {{ $cert->expires_at->format('d/m/Y') }}
                                </p>
                                <p
                                    class="text-[10px] font-bold uppercase {{ $isExpired ? 'text-red-500' : 'text-gray-400' }}">
                                    {{ $isExpired ? 'Vencido' : 'Expira em ' . $daysToExpire . 'd' }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="p-8 text-center text-gray-400 italic text-sm">Nenhum certificado próximo do vencimento.</p>
                @endforelse
            </div>

            {{-- VISÃO DESKTOP: TABELA (Mantida) --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                        <tr>
                            <th class="px-6 py-4">Cliente</th>
                            <th class="px-6 py-4">Certificado</th>
                            <th class="px-6 py-4 text-center">Vencimento</th>
                            <th class="px-6 py-4 text-center">Visto pelo Cliente</th>
                            <th class="px-6 py-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($upcomingCertificates as $cert)
                            {{-- ... (Seu código original da TR permanece igual aqui) ... --}}
                            @php
                                $daysToExpire = now()->startOfDay()->diffInDays($cert->expires_at, false);
                                $isExpired = $daysToExpire < 0;
                                $statusClass = $isExpired
                                    ? 'bg-red-100 text-red-700'
                                    : ($daysToExpire <= 7
                                        ? 'bg-orange-100 text-orange-700'
                                        : 'bg-indigo-100 text-indigo-700');
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <a href="{{ route('clients.edit', $cert->client_id) }}"
                                        class="font-bold text-gray-700 hover:text-indigo-600 transition">
                                        {{ $cert->client->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $cert->name }} <span
                                        class="text-[10px] font-bold text-gray-400">({{ $cert->type }})</span>
                                </td>
                                <td class="px-6 py-4 text-center font-mono font-bold text-gray-600">
                                    {{ $cert->expires_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($cert->last_alert_viewed_at)
                                        <span
                                            class="text-[8px] font-black text-green-700 uppercase bg-green-50 px-2 py-1 rounded-lg border border-green-100">Confirmado</span>
                                    @else
                                        <span
                                            class="text-[8px] font-black text-yellow-700 uppercase bg-yellow-50 px-2 py-1 rounded-lg border border-yellow-100">Pendente</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span
                                        class="text-[10px] font-black uppercase px-2 py-1 rounded-md {{ $statusClass }}">
                                        {{ $isExpired ? 'Vencido' : 'Em ' . $daysToExpire . ' dias' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- BLOCO: DASHBOARD DE RISCO --}}
        <div class="mb-8">
                        
            <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm mt-4">
                <h3 class="text-[10px] font-bold text-gray-400 uppercase mb-4 tracking-wider">Distribuição de Risco</h3>
                @php
                    $riskTotal = max($totalPending, 1);
                @endphp
                <div class="space-y-3">
                    @foreach ($riskChart as $item)
                        @php
                            $percent = round(($item['count'] / $riskTotal) * 100);
                        @endphp
                        <div>
                            <div class="flex justify-between items-center text-[10px] font-bold uppercase text-gray-500 mb-1">
                                <span>{{ $item['label'] }}</span>
                                <span>{{ $item['count'] }} ({{ $percent }}%)</span>
                            </div>
                            <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-2 {{ $item['color'] }}" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase mb-4 tracking-wider">Por Cliente</h3>
                    @php
                        $maxClient = max($deadlinesByClient->pluck('total')->max() ?? 0, 1);
                    @endphp
                    <div class="space-y-3">
                        @forelse ($deadlinesByClient as $row)
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold text-gray-700 truncate">
                                    {{ $row->client->name ?? 'Cliente removido' }}
                                </span>
                                <span class="text-xs font-black text-indigo-600">{{ $row->total }}</span>
                            </div>
                            <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden -mt-1">
                                <div class="h-1.5 bg-indigo-500" style="width: {{ round(($row->total / $maxClient) * 100) }}%"></div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 italic">Sem pendências.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase mb-4 tracking-wider">Por Responsável</h3>
                    @php
                        $maxResponsible = max($deadlinesByResponsible->pluck('total')->max() ?? 0, 1);
                    @endphp
                    <div class="space-y-3">
                        @forelse ($deadlinesByResponsible as $row)
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-bold text-gray-700 truncate">
                                    {{ $row->responsible->name ?? 'Sem responsável' }}
                                </span>
                                <span class="text-xs font-black text-indigo-600">{{ $row->total }}</span>
                            </div>
                            <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden -mt-1">
                                <div class="h-1.5 bg-indigo-500" style="width: {{ round(($row->total / $maxResponsible) * 100) }}%"></div>
                            </div>
                        @empty
                            <p class="text-xs text-gray-400 italic">Sem pendências.</p>
                        @endforelse
                    </div>
                </div>
            </div> -->
        </div>

    </div>
@endsection
