@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto px-4 py-8">
        <div class="bg-white rounded-[2.5rem] p-8 shadow-xl border border-gray-100">
            <h3 class="text-indigo-600 font-black uppercase text-xs tracking-[0.2em] mb-6 italic">Segurança da Conta</h3>

            <form action="{{ route('profile.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">Senha Atual</label>
                        <input type="password" name="current_password" required
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3">
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">Nova Senha</label>
                        <input type="password" name="password" required
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3">
                    </div>

                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase ml-1">Confirmar Nova Senha</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full rounded-2xl border-gray-100 bg-gray-50 p-3">
                    </div>
                </div>

                <button type="submit"
                    class="w-full mt-8 bg-indigo-600 text-white py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-indigo-700 transition">
                    Atualizar Senha
                </button>
            </form>
        </div>
    </div>
@endsection
