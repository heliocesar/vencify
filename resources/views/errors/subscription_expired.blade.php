@extends('layouts.guest') {{-- Usa o layout de login para ser uma página limpa --}}

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-gray-50 px-4">
    <div class="max-w-md w-full bg-white rounded-[2.5rem] p-10 shadow-2xl border border-red-100 text-center">
        <div class="w-20 h-20 bg-red-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m0 0v2m0-2h2m-2 0h-2m8-3V7a4 4 0 00-8 0v4M5 11h14a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2z"/>
            </svg>
        </div>

        <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tight mb-2">Acesso Suspenso</h2>
        <p class="text-gray-500 text-sm mb-8 italic">Parece que o período de assinatura ou teste do seu escritório chegou ao fim.</p>

        <div class="bg-gray-50 rounded-2xl p-4 mb-8">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Escritório</p>
            <p class="font-bold text-gray-700">{{ auth()->user()->office->name }}</p>
        </div>

        <div class="space-y-4">
            <a href="https://wa.me/55{{ preg_replace('/\D/', '', '65999276045') }}?text=Olá! Meu acesso ao Vencify expirou e gostaria de renovar." 
               class="block w-full bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-indigo-700 shadow-lg transition active:scale-95">
                Renovar Agora
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs font-bold text-gray-400 uppercase hover:text-gray-600 transition">
                    Sair da conta
                </button>
            </form>
        </div>
    </div>
    
    <p class="mt-8 text-gray-400 text-[10px] uppercase font-bold tracking-[0.3em]">Vencify Control System</p>
</div>
@endsection