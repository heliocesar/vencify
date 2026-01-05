@extends('layouts.app')

@section('header')
    <h2 class="font-bold text-xl text-gray-800 leading-tight">Editar Vencimento</h2>
@endsection

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-100">
            <form action="{{ route('deadlines.update', $deadline) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                @include('deadlines.form')

                <div class="mt-8 flex items-center justify-end gap-4 border-t pt-6">
                    <a href="{{ route('deadlines.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium">
                        Voltar
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 bg-indigo-600 text-white rounded-lg font-bold shadow-md hover:bg-indigo-700 transition">
                        Atualizar Vencimento
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
