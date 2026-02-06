@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Histórico e Auditoria</h2>
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white border border-gray-200 rounded-2xl p-4 sm:p-6 shadow-sm">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Ação</label>
                    <select name="action"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                        <option value="">Todas</option>
                        <option value="created" {{ ($filters['action'] ?? '') === 'created' ? 'selected' : '' }}>Criado</option>
                        <option value="updated" {{ ($filters['action'] ?? '') === 'updated' ? 'selected' : '' }}>Atualizado</option>
                        <option value="deleted" {{ ($filters['action'] ?? '') === 'deleted' ? 'selected' : '' }}>Removido</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Entidade</label>
                    <select name="model"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                        <option value="">Todas</option>
                        <option value="App\Models\Client" {{ ($filters['model'] ?? '') === 'App\Models\Client' ? 'selected' : '' }}>Clientes</option>
                        <option value="App\Models\Deadline" {{ ($filters['model'] ?? '') === 'App\Models\Deadline' ? 'selected' : '' }}>Vencimentos</option>
                        <option value="App\Models\ClientCertificate" {{ ($filters['model'] ?? '') === 'App\Models\ClientCertificate' ? 'selected' : '' }}>Certificados</option>
                        <option value="App\Models\ClientDocument" {{ ($filters['model'] ?? '') === 'App\Models\ClientDocument' ? 'selected' : '' }}>Documentos</option>
                        <option value="App\Models\DeadlineAttachment" {{ ($filters['model'] ?? '') === 'App\Models\DeadlineAttachment' ? 'selected' : '' }}>Anexos</option>
                        <option value="App\Models\NotificationLog" {{ ($filters['model'] ?? '') === 'App\Models\NotificationLog' ? 'selected' : '' }}>Notificações</option>
                        <option value="App\Models\Office" {{ ($filters['model'] ?? '') === 'App\Models\Office' ? 'selected' : '' }}>Escritórios</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="inline-flex items-center justify-center w-full px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                        Filtrar
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase font-bold">
                        <tr>
                            <th class="px-6 py-4">Data</th>
                            <th class="px-6 py-4">Usuário</th>
                            <th class="px-6 py-4">Ação</th>
                            <th class="px-6 py-4">Entidade</th>
                            <th class="px-6 py-4">Descrição</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($logs as $log)
                            <tr>
                                <td class="px-6 py-4 text-xs font-mono text-gray-600">
                                    {{ $log->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-xs font-bold text-gray-700">
                                    {{ $log->user->name ?? 'Sistema' }}
                                </td>
                                <td class="px-6 py-4 text-xs font-bold uppercase text-indigo-600">
                                    {{ $log->action }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    {{ class_basename($log->auditable_type) }}
                                </td>
                                <td class="px-6 py-4 text-xs text-gray-600">
                                    {{ $log->description }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-400 italic">
                                    Nenhum registro encontrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
@endsection
