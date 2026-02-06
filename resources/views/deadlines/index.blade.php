@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Vencimentos</h2>
        <div class="flex gap-2">
            <a href="{{ route('deadlines.calendar') }}"
                class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                Agenda
            </a>
            <a href="{{ route('deadlines.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-sm transition">
                + <span class="hidden sm:inline ml-1">Novo Vencimento</span>
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div x-data="{
        openDeleteModal: false,
        deleteRoute: '',
        deadlineInfo: '',
        confirmDelete(info, route) {
            this.deadlineInfo = info;
            this.deleteRoute = route;
            this.openDeleteModal = true;
        }
    }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">

            {{-- VERSÃO MOBILE: CARDS --}}
            <div class="block sm:hidden divide-y divide-gray-100">
                @forelse($deadlines as $deadline)
                    @php
                        $diff = now()->startOfDay()->diffInDays($deadline->due_date, false);
                        $isDone = $deadline->status === 'done';

                        $cardClass = $isDone
                            ? 'bg-green-50/50'
                            : ($diff <= 0
                                ? 'bg-red-50'
                                : ($diff <= 3
                                    ? 'bg-yellow-50'
                                    : 'bg-white'));
                        $badgeClass = $isDone
                            ? 'bg-green-200 text-green-800'
                            : ($diff <= 0
                                ? 'bg-red-200 text-red-800'
                                : ($diff <= 3
                                    ? 'bg-yellow-200 text-yellow-800'
                                    : 'bg-gray-100 text-gray-800'));
                    @endphp

                    <div class="p-4 {{ $cardClass }} flex flex-col gap-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-black uppercase text-sm leading-tight">{{ $deadline->client->name }}</h4>
                                <p class="text-[11px] opacity-70 mt-1 font-medium">{{ $deadline->type }}</p>
                            </div>
                            <span
                                class="inline-flex px-2 py-1 rounded-md text-[10px] font-black uppercase shadow-sm {{ $badgeClass }}">
                                @if ($isDone)
                                    Concluído
                                @elseif($diff < 0)
                                    Atrasado {{ abs($diff) }}d
                                @elseif($diff == 0)
                                    Hoje
                                @else
                                    Faltam {{ $diff }}d
                                @endif
                            </span>
                        </div>

                        <div class="flex items-center justify-between mt-2 pt-3 border-t border-black/5">
                            <span class="text-xs font-bold font-mono">
                                📅 {{ $deadline->due_date->format('d/m/Y') }}
                            </span>

                            <div class="flex gap-2">
                                <a href="{{ route('deadlines.edit', $deadline) }}"
                                    class="flex items-center justify-center w-10 h-10 bg-white border border-gray-200 rounded-xl text-indigo-600 shadow-sm active:scale-95 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </a>

                                <button type="button"
                                    @click="confirmDelete('{{ $deadline->client->name }} - {{ $deadline->type }}', '{{ route('deadlines.destroy', $deadline) }}')"
                                    class="flex items-center justify-center w-10 h-10 bg-white border border-red-100 rounded-xl text-red-500 shadow-sm active:scale-95 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-gray-400 italic">Nenhum registro encontrado.</div>
                @endforelse
            </div>

            {{-- VERSÃO DESKTOP: TABELA --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Cliente</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Obrigação</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center">Data Limite</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center">Status / Prazo</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($deadlines as $deadline)
                            @php
                                $diff = now()->startOfDay()->diffInDays($deadline->due_date, false);
                                $isDone = $deadline->status === 'done';
                                $rowClass = 'bg-white hover:bg-gray-50';
                                $badgeClass = 'bg-gray-100 text-gray-800';
                                $statusText = 'Faltam ' . $diff . ' dias';

                                if (!$isDone) {
                                    if ($diff <= 0) {
                                        $rowClass = 'bg-red-50 hover:bg-red-100 text-red-900';
                                        $badgeClass = 'bg-red-200 text-red-800';
                                        $statusText = $diff == 0 ? 'Vence Hoje' : 'Atrasado ' . abs($diff) . 'd';
                                    } elseif ($diff <= 3) {
                                        $rowClass = 'bg-yellow-50 hover:bg-yellow-100 text-yellow-900';
                                        $badgeClass = 'bg-yellow-200 text-yellow-800';
                                        $statusText = 'Em ' . $diff . ' dias';
                                    }
                                } else {
                                    $rowClass = 'bg-green-50/30 hover:bg-green-50 text-green-900';
                                    $badgeClass = 'bg-green-200 text-green-800';
                                    $statusText = 'Concluído';
                                }
                            @endphp
                            <tr class="{{ $rowClass }} transition-colors">
                                <td class="px-6 py-4 font-bold uppercase tracking-tight text-sm">
                                    {{ $deadline->client->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $deadline->type }}</td>
                                <td class="px-6 py-4 text-center font-mono text-sm">
                                    {{ $deadline->due_date->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase {{ $badgeClass }}">
                                        {{ $statusText }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-3 text-sm">
                                        <a href="{{ route('deadlines.edit', $deadline) }}"
                                            class="font-bold text-indigo-600 hover:text-indigo-900">Editar</a>
                                        <button type="button"
                                            @click="confirmDelete('{{ $deadline->client->name }} ({{ $deadline->type }})', '{{ route('deadlines.destroy', $deadline) }}')"
                                            class="text-gray-400 hover:text-red-600 transition-colors">
                                            Excluir
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINAÇÃO --}}
        <div class="mt-4">
            {{ $deadlines->links() }}
        </div>

        {{-- MODAL DE CONFIRMAÇÃO DE EXCLUSÃO --}}
        <div x-show="openDeleteModal" class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="openDeleteModal = false"></div>

            <div class="flex items-center justify-center min-h-screen p-4 text-center">
                <div x-show="openDeleteModal" x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">

                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                                <h3 class="text-lg leading-6 font-black text-gray-900 uppercase italic tracking-tight">
                                    Excluir Vencimento?</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Você está removendo: <span class="font-bold text-gray-800"
                                            x-text="deadlineInfo"></span>.
                                        Esta ação é permanente.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                        <form :action="deleteRoute" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-bold text-white hover:bg-red-700 focus:outline-none sm:text-sm transition-all uppercase tracking-widest">
                                Confirmar
                            </button>
                        </form>
                        <button type="button" @click="openDeleteModal = false"
                            class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-bold text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:text-sm transition-all uppercase tracking-widest">
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
@endsection
