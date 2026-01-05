@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-semibold text-gray-800 tracking-tight">Clientes</h1>
            <p class="text-xs text-gray-500">Gestão de honorários e documentos</p>
        </div>
        <a href="{{ route('clients.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm hover:bg-indigo-700 transition">
            + <span class="hidden sm:inline ml-1">Novo Cliente</span>
        </a>
    </div>
@endsection

@section('content')
    <div x-data="{
        openDeleteModal: false,
        deleteRoute: '',
        clientName: '',
        confirmDelete(name, route) {
            this.clientName = name;
            this.deleteRoute = route;
            this.openDeleteModal = true;
        }
    }" class="max-w-7xl mx-auto px-4 sm:px-6">

        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

            {{-- MOBILE: Lista de Cards (ESTILO ANTERIOR VOLTOU) --}}
            <div class="block sm:hidden divide-y divide-gray-100">
                @forelse($clients as $client)
                    <div class="p-4 {{ $client->is_active ? 'bg-white' : 'bg-gray-50 opacity-75' }} transition">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <span
                                        class="font-black text-gray-900 uppercase tracking-tight text-sm leading-tight block">
                                        {{ $client->name }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-gray-500 font-mono mt-1">
                                    {{ $client->email ?? 'Sem e-mail' }}
                                </p>
                                @if ($client->fee_value)
                                    <p class="text-[11px] font-bold text-indigo-600 mt-1">
                                        R$ {{ number_format($client->fee_value, 2, ',', '.') }} (Dia {{ $client->due_day }})
                                    </p>
                                @endif
                            </div>

                            {{-- BOTÕES MOBILE ESTILO ORIGINAL --}}
                            <div class="flex gap-2 ml-4">
                                <form action="{{ route('clients.sendDocuments', $client) }}" method="POST"
                                    onsubmit="this.querySelector('button').disabled = true; this.querySelector('button').classList.add('opacity-50')">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center justify-center w-10 h-10 bg-green-50 border border-green-100 rounded-xl text-green-600 shadow-sm active:scale-95 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </button>
                                </form>
                                <a href="{{ route('clients.edit', $client) }}"
                                    class="flex items-center justify-center w-10 h-10 bg-white border border-gray-200 rounded-xl text-indigo-600 shadow-sm active:scale-95 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                </a>
                                <button type="button"
                                    @click="confirmDelete('{{ $client->name }}', '{{ route('clients.destroy', $client) }}')"
                                    class="flex items-center justify-center w-10 h-10 bg-white border border-red-50 rounded-xl text-red-500 shadow-sm active:scale-95 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="p-8 text-center text-gray-400 italic text-sm">Nenhum cliente cadastrado.</p>
                @endforelse
            </div>

            {{-- DESKTOP: Tabela Tradicional --}}
            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase italic">Cliente</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase italic">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase italic">Honorário</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase italic text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($clients as $client)
                            <tr
                                class="hover:bg-gray-50 transition {{ $client->is_active ? '' : 'opacity-60 bg-gray-50' }}">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-800 uppercase text-sm leading-tight">
                                        {{ $client->name }}</div>
                                    <div class="text-xs text-gray-500 font-mono">{{ $client->email ?? 'Sem e-mail' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2 py-1 rounded-full text-[10px] font-black {{ $client->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $client->is_active ? 'ATIVO' : 'INATIVO' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($client->fee_value)
                                        <div class="text-sm font-bold text-gray-700">R$
                                            {{ number_format($client->fee_value, 2, ',', '.') }}</div>
                                        <div class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">Dia
                                            {{ $client->due_day }}</div>
                                    @else
                                        <span class="text-xs text-gray-300 italic">Não definido</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end items-center gap-2">
                                        {{-- Desktop Actions com o mesmo estilo mobile --}}
                                        <form action="{{ route('clients.sendDocuments', $client) }}" method="POST"
                                            onsubmit="this.querySelector('button').disabled = true;">
                                            @csrf
                                            <button type="submit"
                                                class="p-2 bg-green-50 border border-green-100 rounded-xl text-green-600 hover:bg-green-100 transition shadow-sm"
                                                title="Enviar Docs">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v10a2 2 0 002 2z" />
                                                </svg>
                                            </button>
                                        </form>
                                        <a href="{{ route('clients.edit', $client) }}"
                                            class="p-2 bg-white border border-gray-200 rounded-xl text-indigo-600 hover:bg-gray-50 transition shadow-sm"
                                            title="Editar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </a>
                                        <button type="button"
                                            @click="confirmDelete('{{ $client->name }}', '{{ route('clients.destroy', $client) }}')"
                                            class="p-2 bg-white border border-red-50 rounded-xl text-red-500 hover:bg-red-50 transition shadow-sm"
                                            title="Excluir">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $clients->links() }}
        </div>

        {{-- MODAL DE EXCLUSÃO (Mantido) --}}
        {{-- ... --}}
    </div>
@endsection
