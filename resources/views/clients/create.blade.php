@extends('layouts.app')

@section('header')
    <h2 class="font-bold text-xl text-gray-800 leading-tight">Novo Cliente</h2>
@endsection

@section('content')
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white shadow-xl rounded-2xl border border-gray-100 overflow-hidden">
            <div class="p-8">
                <form action="{{ route('clients.store') }}" method="POST">
                    @csrf
                    @include('clients.form')

                    <div class="mt-8 flex items-center justify-end gap-4 border-t pt-6">
                        <a href="{{ route('clients.index') }}"
                            class="text-sm text-gray-500 hover:text-gray-700 font-medium transition">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="px-8 py-2.5 bg-indigo-600 text-white rounded-xl font-bold shadow-lg hover:bg-indigo-700 transition transform hover:-translate-y-0.5">
                            Salvar Cliente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
