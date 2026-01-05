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
    </div>
@endsection
