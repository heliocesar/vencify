@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <form action="{{ route('offices.store') }}" method="POST">
        @csrf
        
        {{-- BLOCO 1: ESCRITÓRIO --}}
        <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-gray-100 mb-6">
            <h3 class="text-indigo-600 font-black uppercase text-xs tracking-[0.2em] mb-6 italic">1. Dados do Escritório</h3>
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase ml-1">Nome do Escritório</label>
                    <input type="text" name="name" required class="w-full rounded-2xl border-gray-100 bg-gray-50 focus:ring-indigo-500 p-3">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">E-mail de Notificação</label>
                        <input type="email" name="email" required class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">WhatsApp (Fixo)</label>
                        <input type="text" name="whatsapp" placeholder="11999999999" class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3">
                    </div>
                </div>
            </div>
        </div>

        {{-- BLOCO 2: USUÁRIO DONO --}}
        <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-gray-100">
            <h3 class="text-indigo-600 font-black uppercase text-xs tracking-[0.2em] mb-6 italic">2. Primeiro Acesso (Admin)</h3>
            <div class="space-y-4">
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase ml-1">Nome do Contador</label>
                    <input type="text" name="admin_name" required class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3">
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase ml-1">E-mail de Login</label>
                    <input type="email" name="admin_email" required class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3">
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase ml-1">Senha Provisória</label>
                    <input type="password" name="password" required class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3">
                </div>
            </div>

            <button type="submit" class="w-full mt-8 bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-indigo-700 shadow-lg transition active:scale-95">
                Finalizar Cadastro
            </button>
        </div>
    </form>
</div>
@endsection