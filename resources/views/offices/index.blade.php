@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tight">Gestão de Escritórios</h2>
                <p class="text-gray-500 text-sm italic">Controle de parceiros e assinaturas Vencify</p>
            </div>
            <a href="{{ route('offices.create') }}"
                class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold shadow-lg hover:bg-indigo-700 transition">
                + Novo Escritório
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($offices as $office)
                <div class="bg-white rounded-[2.5rem] border border-gray-100 p-6 shadow-xl hover:shadow-2xl transition duration-300 flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center">
                            <span class="text-indigo-600 font-black text-xl">{{ substr($office->name, 0, 1) }}</span>
                        </div>
                        
                        {{-- Status de Atividade Baseado na Data --}}
                        @if($office->expires_at && $office->expires_at->isPast())
                            <span class="bg-red-100 text-red-700 text-[10px] font-black px-3 py-1 rounded-full uppercase">Bloqueado</span>
                        @else
                            <span class="bg-green-100 text-green-700 text-[10px] font-black px-3 py-1 rounded-full uppercase">Ativo</span>
                        @endif
                    </div>

                    <h3 class="text-lg font-bold text-gray-800 mb-1">{{ $office->name }}</h3>
                    <p class="text-gray-400 text-xs mb-4">{{ $office->email }}</p>

                    <div class="grid grid-cols-2 gap-4 border-t pt-4">
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Clientes</p>
                            <p class="text-xl font-black text-indigo-600">{{ $office->clients_count }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">WhatsApp</p>
                            <p class="text-sm font-bold text-gray-700">{{ $office->whatsapp ?? 'N/D' }}</p>
                        </div>
                    </div>

                    {{-- BLOCO DE ASSINATURA IMPLEMENTADO --}}
                    @if($office->expires_at)
                        <div class="mt-6 p-4 rounded-2xl {{ $office->expires_at->isPast() ? 'bg-red-50 border border-red-100' : 'bg-blue-50 border border-blue-100' }}">
                            <div class="flex justify-between items-center text-[10px] font-black uppercase tracking-tight">
                                <span class="text-gray-500">Plano: {{ $office->plan_type }}</span>
                                <span class="{{ $office->expires_at->isPast() ? 'text-red-600' : 'text-blue-600' }}">
                                    Expira em: {{ $office->expires_at->format('d/m/Y') }}
                                </span>
                            </div>
                            
                            {{-- Barra de progresso visual (calculada sobre 60 dias de trial ou 30 de mensal) --}}
                            @php
                                $totalDays = $office->plan_type === 'trial' ? 60 : 30;
                                $daysLeft = now()->startOfDay()->diffInDays($office->expires_at, false);
                                $percent = $daysLeft > 0 ? min(100, ($daysLeft / $totalDays) * 100) : 0;
                            @endphp
                            
                            <div class="w-full bg-gray-200 h-2 rounded-full mt-3 overflow-hidden">
                                <div class="{{ $office->expires_at->isPast() ? 'bg-red-500' : 'bg-indigo-600' }} h-full transition-all duration-500" 
                                     style="width: {{ $percent }}%"></div>
                            </div>

                            @if($daysLeft <= 5 && $daysLeft >= 0)
                                <p class="text-[9px] font-bold text-orange-600 mt-2 uppercase tracking-tighter italic">⚠️ Expira em breve!</p>
                            @endif
                        </div>
                    @endif

                    <div class="mt-auto pt-6 flex gap-2">
                        <a href="{{ route('offices.edit', $office->id) }}"
                            class="flex-1 text-center bg-gray-100 text-gray-600 py-3 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-gray-200 transition">
                            Configurar / Renovar
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection