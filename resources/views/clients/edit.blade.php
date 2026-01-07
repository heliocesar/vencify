{{-- resources/views/clients/edit.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-8 space-y-6">

        {{-- CARD 1: DADOS CADASTRAIS --}}
        <div class="bg-white shadow-xl rounded-2xl border border-gray-100 p-8">
            <form action="{{ route('clients.update', $client) }}" method="POST">
                @csrf @method('PUT')
                @include('clients.form')

                <div class="mt-8 flex justify-end border-t pt-6">
                    <button type="submit"
                        class="px-8 py-2.5 bg-indigo-600 text-white rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition">
                        Atualizar Dados
                    </button>
                </div>
            </form>
        </div>

        {{-- CARD 2: DRIVE DE DOCUMENTOS (Apenas Edição) --}}
        <div class="bg-white shadow-xl rounded-2xl border border-gray-100 p-8">
            <h3 class="text-lg font-black text-gray-800 uppercase mb-4">📂 Drive do Cliente</h3>

            {{-- Lista de Arquivos --}}
            <div class="space-y-3 mb-6">
                @forelse($client->documents as $doc)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-100">
                        <span class="text-sm font-bold text-gray-700">{{ $doc->name }}</span>
                        <a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                            class="text-indigo-600 font-bold text-xs uppercase">Visualizar</a>
                    </div>
                @empty
                    <p class="text-sm text-gray-400 italic">Nenhum documento arquivado.</p>
                @endforelse
            </div>

            {{-- Formulário de Upload (SEPARADO) --}}
            <form action="{{ route('clients.documents.store', $client) }}" method="POST" enctype="multipart/form-data"
                class="bg-indigo-50 p-4 rounded-2xl">
                @csrf
                <p class="text-[10px] font-black text-indigo-400 uppercase mb-3">Novo Upload</p>
                <div class="flex flex-col sm:flex-row gap-4 items-end">
                    {{-- Campo Nome do Documento --}}
                    <div class="flex-1 w-full">
                        <label class="block text-[10px] font-black text-indigo-400 uppercase mb-1 ml-1">Nome do
                            Arquivo</label>
                        <input type="text" name="doc_name" placeholder="Ex: Contrato Social"
                            class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                            required>
                    </div>

                    {{-- Campo File Personalizado --}}
                    <div class="flex-1 w-full" x-data="{ fileName: '' }">
                        <label class="block text-[10px] font-black text-indigo-400 uppercase mb-1 ml-1">Selecionar
                            Documento</label>
                        <div
                            class="relative flex items-center justify-center h-[42px] px-4 bg-white border-2 border-dashed border-indigo-200 rounded-xl hover:border-indigo-400 transition-colors cursor-pointer group">
                            <input type="file" name="file" class="absolute inset-0 opacity-0 cursor-pointer"
                                @change="fileName = $event.target.files[0].name" required>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-indigo-500 group-hover:scale-110 transition-transform"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                <span class="text-xs font-medium text-gray-500 truncate max-w-[150px]"
                                    x-text="fileName ? fileName : 'Clique para anexar'"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Botão Upload --}}
                    <button type="submit"
                        class="w-full sm:w-auto h-[42px] bg-indigo-600 text-white px-8 rounded-xl font-bold text-xs uppercase hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 flex items-center justify-center gap-2">
                        <span>Upload</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- CARD 3: CERTIFICADOS DIGITAIS --}}
        <div class="bg-white shadow-xl rounded-2xl border border-gray-100 p-8 mt-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-black text-gray-800 uppercase text-indigo-600">🔑 Controle de Certificados</h3>
                <span class="text-[10px] bg-indigo-100 text-indigo-700 px-2 py-1 rounded-md font-bold uppercase">e-CPF /
                    e-CNPJ</span>
            </div>

            {{-- LISTAGEM DE CERTIFICADOS --}}
            <div class="grid grid-cols-1 gap-4 mb-8">
                @forelse($client->certificates as $cert)
                    @php
                        $isExpired = $cert->expires_at->isPast();
                        $isClose = now()->diffInDays($cert->expires_at) <= 15;
                        // Traduz o Carbon para PT-BR manualmente caso o locale global não esteja setado
                        $diferenca = $cert->expires_at->locale('pt_BR')->diffForHumans();
                    @endphp

                    <div
                        class="border {{ $isExpired ? 'border-red-200 bg-red-50' : ($isClose ? 'border-orange-200 bg-orange-50' : 'border-gray-100 bg-gray-50') }} rounded-2xl p-4 flex flex-wrap md:flex-nowrap justify-between items-center gap-4">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-white rounded-xl shadow-sm">
                                <svg class="w-6 h-6 {{ $isExpired ? 'text-red-500' : ($isClose ? 'text-orange-500' : 'text-indigo-500') }}"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-sm font-black text-gray-800 uppercase">
                                    {{ $cert->name }}
                                    <span
                                        class="ml-2 text-[10px] bg-gray-200 px-1.5 py-0.5 rounded text-gray-600">{{ $cert->type }}</span>
                                </h4>
                                <p
                                    class="text-xs {{ $isExpired ? 'text-red-600 font-bold' : ($isClose ? 'text-orange-600 font-bold' : 'text-gray-500') }}">
                                    Vencimento: {{ $cert->expires_at->format('d/m/Y') }}
                                    <span class="italic">({{ $diferenca }})</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 w-full md:w-auto justify-end">
                            @if ($cert->password)
                                <div class="px-3 py-1 bg-white border rounded-lg text-xs font-mono text-gray-600 select-all"
                                    title="Senha do certificado">
                                    Senha: {{ $cert->password }}
                                </div>
                            @endif

                            @if ($cert->file_path)
                                <a href="{{ Storage::url($cert->file_path) }}" download
                                    class="p-2 text-indigo-600 hover:bg-indigo-100 rounded-lg transition"
                                    title="Baixar Arquivo">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                </a>
                            @endif

                            <form action="{{ route('clients.certificates.destroy', $cert) }}" method="POST"
                                onsubmit="return confirm('Tem certeza que deseja excluir este certificado?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-red-500 hover:bg-red-100 rounded-lg transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                        <div class="mt-2 flex items-center gap-2">
                            @if ($cert->last_alert_viewed_at)
                                <span class="flex items-center gap-1 text-[10px] text-green-600 font-bold uppercase">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Visualizado pelo cliente em: {{ $cert->last_alert_viewed_at->format('d/m/Y H:i') }}
                                </span>
                            @else
                                <span class="text-[10px] text-gray-400 font-bold uppercase italic">
                                    Aguardando visualização do cliente
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div
                        class="text-center py-6 border-2 border-dashed border-gray-100 rounded-2xl text-gray-400 text-sm italic">
                        Nenhum certificado registrado para este cliente.
                    </div>
                @endforelse
            </div>

            {{-- FORMULÁRIO --}}
            <form action="{{ route('clients.certificates.store', $client) }}" method="POST"
                enctype="multipart/form-data" class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="lg:col-span-2">
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 ml-1">Descrição (ex: e-CNPJ
                            Loja)</label>
                        <input type="text" name="name"
                            class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-500" required>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 ml-1">Tipo de
                            Certificado</label>
                        <select name="type" class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-500">
                            <option value="A1">A1 (Arquivo Digital)</option>
                            <option value="A3">A3 (Cartão ou Token)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 ml-1">Data de
                            Vencimento</label>
                        <input type="date" name="expires_at"
                            class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-500" required>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 ml-1">Senha do
                            Certificado</label>
                        <input type="text" name="password"
                            class="w-full rounded-xl border-gray-200 text-sm focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-gray-400 uppercase mb-1 ml-1">Anexar Arquivo (.pfx,
                            .p12)</label>
                        <input type="file" name="certificate_file"
                            class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-bold text-xs uppercase hover:bg-indigo-700 transition shadow-lg">
                        Salvar Certificado
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Script de Máscara (Mova para o final da página ou layout) --}}
    <script>
        function maskDocument(i) {
            let v = i.value.replace(/\D/g, '');
            if (v.length <= 11) {
                i.value = v.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/g, "\$1.\$2.\$3-\$4");
            } else {
                i.value = v.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, "$1.$2.$3/$4-$5");
            }
        }
    </script>
@endsection
