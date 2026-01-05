@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-8">
        <div class="mb-6">
            <a href="{{ route('offices.index') }}"
                class="text-indigo-600 text-sm font-bold uppercase tracking-widest flex items-center gap-2">
                ← Voltar para a lista
            </a>
        </div>

        <form action="{{ route('offices.update', $office->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- BLOCO 1: DADOS DE CONTATO --}}
            <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-gray-100 mb-6">
                <h3 class="text-indigo-600 font-black uppercase text-xs tracking-[0.2em] mb-6 italic">
                    Configurar Escritório: {{ $office->name }}
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">Nome Comercial</label>
                        <input type="text" name="name" value="{{ $office->name }}" required
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 focus:ring-indigo-500 p-3">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold text-gray-500 uppercase ml-1">E-mail para Alertas</label>
                            <input type="email" name="email" value="{{ $office->email }}" required
                                class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3">
                        </div>

                        <div>
                            <label class="text-xs font-bold text-gray-500 uppercase ml-1">WhatsApp de Destino</label>
                            <input type="text" name="whatsapp" value="{{ $office->whatsapp }}" placeholder="11999999999"
                                class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3">
                        </div>
                    </div>
                </div>
            </div>

            {{-- BLOCO 2: ASSINATURA E STATUS --}}
            <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-gray-100">
                <h3 class="text-indigo-600 font-black uppercase text-xs tracking-[0.2em] mb-6 italic">
                    Assinatura e Status
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Tipo de Plano --}}
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">Plano Atual</label>
                        <select name="plan_type"
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3 font-bold text-gray-700">
                            <option value="trial" {{ $office->plan_type == 'trial' ? 'selected' : '' }}>Trial (60 dias)
                            </option>
                            <option value="mensal" {{ $office->plan_type == 'mensal' ? 'selected' : '' }}>Mensal (R$ 20,90)
                            </option>
                            <option value="semestral" {{ $office->plan_type == 'semestral' ? 'selected' : '' }}>Semestral
                                (R$ 19,90/mês)</option>
                            <option value="anual" {{ $office->plan_type == 'anual' ? 'selected' : '' }}>Anual (R$
                                17,90/mês)</option>
                        </select>
                    </div>

                    {{-- Status da Conta --}}
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">Acesso ao Sistema</label>
                        <select name="is_active"
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3 font-bold text-gray-700">
                            <option value="1" {{ $office->is_active ? 'selected' : '' }}>Liberado</option>
                            <option value="0" {{ !$office->is_active ? 'selected' : '' }}>Bloqueado Manualmente
                            </option>
                        </select>
                    </div>
                </div>

                {{-- ÁREA DE RENOVAÇÃO --}}
                <div class="mt-6 p-4 bg-indigo-50 rounded-2xl border border-indigo-100">
                    <label class="flex items-center cursor-pointer group">
                        <input type="checkbox" name="renew" value="1"
                            class="w-6 h-6 text-indigo-600 rounded-lg border-gray-300 focus:ring-indigo-500">
                        <span
                            class="ml-3 font-black text-xs text-indigo-700 uppercase tracking-widest group-hover:text-indigo-900 transition">
                            Renovar Assinatura
                        </span>
                    </label>
                    <p class="text-[10px] text-indigo-400 mt-2 ml-9 italic">
                        Ao marcar, adicionaremos o tempo do plano selecionado à validade atual.
                    </p>
                    <div class="mt-3 ml-9 inline-block bg-white px-3 py-1 rounded-full border border-indigo-100">
                        <span class="text-[10px] font-bold text-indigo-600 uppercase">Expiração Atual:</span>
                        <span class="text-[10px] font-black text-gray-700 uppercase">
                            {{ $office->expires_at ? $office->expires_at->format('d/m/Y') : 'Vitalício' }}
                        </span>
                    </div>
                </div>

                <button type="submit"
                    class="w-full mt-8 bg-indigo-600 text-white py-4 rounded-3xl font-black uppercase tracking-[0.2em] hover:bg-indigo-700 shadow-xl shadow-indigo-100 transition active:scale-[0.98]">
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>
@endsection
