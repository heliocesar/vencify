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
