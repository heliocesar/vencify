@extends('layouts.app')

@section('header')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Agenda de Vencimentos</h2>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('deadlines.index') }}"
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                Lista
            </a>
            <a href="{{ route('deadlines.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                + Novo Vencimento
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @php
            $prevDate = $view === 'week'
                ? $referenceDate->copy()->subWeek()
                : $referenceDate->copy()->subMonth();
            $nextDate = $view === 'week'
                ? $referenceDate->copy()->addWeek()
                : $referenceDate->copy()->addMonth();
        @endphp

        <div class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-6 shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Cliente</label>
                    <select name="client_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                        <option value="">Todos</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}"
                                {{ (string) ($filters['client_id'] ?? '') === (string) $client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Obrigação</label>
                    <input type="text" name="type" value="{{ $filters['type'] ?? '' }}"
                        placeholder="Ex: Simples"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Responsável</label>
                    <select name="user_id"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                        <option value="">Todos</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}"
                                {{ (string) ($filters['user_id'] ?? '') === (string) $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Status</label>
                    <select name="status"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                        <option value="">Todos</option>
                        <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>Pendente</option>
                        <option value="done" {{ ($filters['status'] ?? '') === 'done' ? 'selected' : '' }}>Concluído</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Recorrência</label>
                    <select name="recurring"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                        <option value="">Todos</option>
                        <option value="1" {{ ($filters['recurring'] ?? '') === '1' ? 'selected' : '' }}>Recorrentes</option>
                        <option value="0" {{ ($filters['recurring'] ?? '') === '0' ? 'selected' : '' }}>Não recorrentes</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Visão</label>
                    <select name="view"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                        <option value="month" {{ $view === 'month' ? 'selected' : '' }}>Mensal</option>
                        <option value="week" {{ $view === 'week' ? 'selected' : '' }}>Semanal</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Urgência</label>
                    <select name="urgency"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                        <option value="">Todas</option>
                        <option value="overdue" {{ ($filters['urgency'] ?? '') === 'overdue' ? 'selected' : '' }}>Atrasados</option>
                        <option value="today" {{ ($filters['urgency'] ?? '') === 'today' ? 'selected' : '' }}>Vencem hoje</option>
                        <option value="next7" {{ ($filters['urgency'] ?? '') === 'next7' ? 'selected' : '' }}>Próximos 7 dias</option>
                        <option value="critical" {{ ($filters['urgency'] ?? '') === 'critical' ? 'selected' : '' }}>Críticos (2 dias)</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <input type="hidden" name="date" value="{{ $referenceDate->format('Y-m-d') }}">
                    <button type="submit"
                        class="inline-flex items-center justify-center w-full px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                        Filtrar
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="p-4 sm:p-6 border-b border-gray-100 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2">
                    <a href="{{ route('deadlines.calendar', array_merge($filters, ['view' => $view, 'date' => $prevDate->format('Y-m-d')])) }}"
                        class="px-3 py-2 rounded-lg border border-gray-200 text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition">
                        ◀
                    </a>
                    <a href="{{ route('deadlines.calendar', array_merge($filters, ['view' => $view, 'date' => $nextDate->format('Y-m-d')])) }}"
                        class="px-3 py-2 rounded-lg border border-gray-200 text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition">
                        ▶
                    </a>
                    <span class="text-sm font-black uppercase text-gray-700 tracking-wide">
                        {{ $view === 'week' ? 'Semana de ' . $referenceDate->copy()->startOfWeek(\Carbon\Carbon::MONDAY)->format('d/m/Y') : $referenceDate->translatedFormat('F / Y') }}
                    </span>
                </div>
                <a href="{{ route('deadlines.calendar', array_merge($filters, ['view' => $view, 'date' => now()->format('Y-m-d')])) }}"
                    class="text-xs font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-800">
                    Hoje
                </a>
            </div>

            <div class="grid grid-cols-7 bg-gray-50 text-[10px] font-bold uppercase text-gray-500">
                @foreach (['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'] as $weekday)
                    <div class="px-4 py-3 text-center border-r border-gray-100 last:border-r-0">{{ $weekday }}</div>
                @endforeach
            </div>

            <div class="grid grid-cols-7 gap-px bg-gray-100">
                @foreach ($days as $day)
                    @php
                        $dateKey = $day->format('Y-m-d');
                        $items = $deadlines->get($dateKey, collect());
                        $isToday = $day->isSameDay(now());
                        $isOutside = $view === 'month' && $day->month !== $referenceDate->month;
                    @endphp
                    <div class="min-h-[140px] bg-white p-3 flex flex-col gap-2 {{ $isOutside ? 'opacity-50' : '' }}">
                        <div class="flex items-center justify-between">
                            <span
                                class="text-xs font-black {{ $isToday ? 'text-white bg-indigo-600 px-2 py-0.5 rounded-full' : 'text-gray-700' }}">
                                {{ $day->format('d') }}
                            </span>
                            <span class="text-[10px] font-bold uppercase text-gray-400">{{ $day->format('D') }}</span>
                        </div>
                        <div class="space-y-2">
                            @forelse ($items as $deadline)
                                @php
                                    $diff = now()->startOfDay()->diffInDays($deadline->due_date, false);
                                    $statusClass = $deadline->status === 'done'
                                        ? 'bg-green-50 text-green-700 border-green-100'
                                        : ($diff < 0
                                            ? 'bg-red-50 text-red-700 border-red-100'
                                            : ($diff <= 2
                                                ? 'bg-yellow-50 text-yellow-700 border-yellow-100'
                                                : 'bg-indigo-50 text-indigo-700 border-indigo-100'));
                                @endphp
                                <a href="{{ route('deadlines.edit', $deadline) }}"
                                    class="block border rounded-lg px-2 py-1 text-[10px] font-bold uppercase tracking-tight {{ $statusClass }}">
                                    {{ $deadline->client->name }} · {{ $deadline->type }}
                                </a>
                            @empty
                                <span class="text-[10px] text-gray-300 italic">Sem prazos</span>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
