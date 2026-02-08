@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Notas Fiscais</h2>
        <a href="{{ route('invoices.create') }}"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-sm transition">
            + <span class="hidden sm:inline ml-1">Nova Nota</span>
        </a>
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('partials.alerts')

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-200">
            <div class="block sm:hidden divide-y divide-gray-100">
                @forelse($invoices as $invoice)
                    <div class="p-4 flex flex-col gap-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-black uppercase text-sm leading-tight">{{ $invoice->client->name }}</h4>
                                <p class="text-[11px] opacity-70 mt-1 font-medium">NF {{ $invoice->number }}</p>
                            </div>
                            <span
                                class="inline-flex px-2 py-1 rounded-md text-[10px] font-black uppercase shadow-sm bg-gray-100 text-gray-700">
                                {{ $invoice->issued_at->format('d/m/Y') }}
                            </span>
                        </div>

                        <div class="flex flex-wrap gap-2 text-xs">
                            @if ($invoice->xml_path)
                                <a href="{{ route('invoices.download', [$invoice, 'xml']) }}"
                                    class="px-2 py-1 rounded-md bg-indigo-50 text-indigo-700 font-bold">Baixar XML</a>
                            @endif
                            @if ($invoice->pdf_path)
                                <a href="{{ route('invoices.download', [$invoice, 'pdf']) }}"
                                    class="px-2 py-1 rounded-md bg-gray-50 text-gray-700 font-bold">Baixar PDF</a>
                            @endif
                            @if (!$invoice->xml_path)
                                <form method="POST" action="{{ route('invoices.issue', $invoice) }}">
                                    @csrf
                                    <button type="submit"
                                        class="px-2 py-1 rounded-md bg-emerald-50 text-emerald-700 font-bold">
                                        Emitir
                                    </button>
                                </form>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('invoices.send', $invoice) }}">
                            @csrf
                            <button type="submit"
                                class="w-full inline-flex justify-center px-4 py-2 bg-emerald-600 text-white text-xs font-black uppercase tracking-widest rounded-lg hover:bg-emerald-700 transition">
                                Enviar por e-mail
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-10 text-center text-gray-400 italic">Nenhum registro encontrado.</div>
                @endforelse
            </div>

            <div class="hidden sm:block overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Cliente</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Nota</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center">Emissão</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">Arquivos</th>
                            <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($invoices as $invoice)
                            <tr class="bg-white hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-bold uppercase tracking-tight text-sm">
                                    {{ $invoice->client->name }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    NF {{ $invoice->number }}
                                    @if ($invoice->series)
                                        <span class="text-[10px] text-gray-400 font-bold">Série {{ $invoice->series }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center font-mono text-sm">
                                    {{ $invoice->issued_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2 text-xs">
                                        @if ($invoice->xml_path)
                                            <a href="{{ route('invoices.download', [$invoice, 'xml']) }}"
                                                class="px-2 py-1 rounded-md bg-indigo-50 text-indigo-700 font-bold">XML</a>
                                        @endif
                                        @if ($invoice->pdf_path)
                                            <a href="{{ route('invoices.download', [$invoice, 'pdf']) }}"
                                                class="px-2 py-1 rounded-md bg-gray-50 text-gray-700 font-bold">PDF</a>
                                        @endif
                                        @if (!$invoice->xml_path)
                                            <form method="POST" action="{{ route('invoices.issue', $invoice) }}">
                                                @csrf
                                                <button type="submit"
                                                    class="px-2 py-1 rounded-md bg-emerald-50 text-emerald-700 font-bold">
                                                    Emitir
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form method="POST" action="{{ route('invoices.send', $invoice) }}">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-black uppercase tracking-widest hover:bg-emerald-700 transition">
                                            Enviar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $invoices->links() }}
        </div>
    </div>
@endsection
