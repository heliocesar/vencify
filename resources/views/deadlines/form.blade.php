<div class="space-y-6">
    {{-- Seleção de Cliente --}}
    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">Cliente</label>
        <select name="client_id"
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
            required>
            <option value="">Selecione um cliente</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}"
                    {{ old('client_id', $deadline->client_id ?? '') == $client->id ? 'selected' : '' }}>
                    {{ $client->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Tipo de Obrigação --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Tipo / Obrigação</label>
            <input type="text" name="type"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                value="{{ old('type', $deadline->type ?? '') }}" placeholder="Ex: Simples Nacional" required>
        </div>

        {{-- Data de Vencimento com Alertas Inteligentes --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Data de Vencimento</label>
            <input type="date" name="due_date" id="due_date"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5 transition-all"
                value="{{ old('due_date', isset($deadline) ? $deadline->due_date->format('Y-m-d') : '') }}" required
                onchange="checkDueDate(this)">

            {{-- Container do Alerta --}}
            <div id="date-feedback"
                class="hidden mt-2 flex items-center gap-2 p-2 rounded-md border text-xs font-bold uppercase tracking-tight">
                <span id="feedback-icon"></span>
                <span id="feedback-text"></span>
            </div>
        </div>

        {{-- Responsável --}}
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Responsável</label>
            <select name="user_id"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                <option value="">Sem responsável</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}"
                        {{ old('user_id', $deadline->user_id ?? '') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="flex items-center gap-2 mb-4">
        <input type="checkbox" name="is_recurring" id="is_recurring" value="1"
            {{ old('is_recurring', $deadline->is_recurring ?? false) ? 'checked' : '' }}
            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
        <label for="is_recurring" class="text-sm font-bold text-gray-700">
            Repetir mensalmente (ajusta para próximo dia útil)
        </label>
    </div>

    {{-- Status (Apenas edição) --}}
    @if (isset($deadline))
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Status</label>
            <select name="status"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                <option value="pending" {{ $deadline->status === 'pending' ? 'selected' : '' }}>Pendente</option>
                <option value="done" {{ $deadline->status === 'done' ? 'selected' : '' }}>Concluído</option>
            </select>
        </div>
    @endif

    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">Observações</label>
        <textarea name="notes" rows="3"
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">{{ old('notes', $deadline->notes ?? '') }}</textarea>
    </div>

    {{-- Adicione isso ao seu formulário em deadlines/create.blade.php e edit.blade.php --}}
    <div class="flex text-sm text-gray-600">
        <label class="relative cursor-pointer bg-white rounded-md font-bold text-indigo-600 hover:text-indigo-500">
            <span>Clique para enviar arquivos</span>
            {{-- Mudança aqui: name="files[]" e atributo multiple --}}
            <input name="files[]" type="file" class="sr-only" multiple>
        </label>
    </div>
    <p class="text-xs text-gray-500">Selecione um ou mais PDFs/Imagens (Máx 10MB cada)</p>

    {{-- Adicione este bloco no topo ou logo abaixo do campo de upload no form.blade.php --}}
    @if (isset($deadline) && $deadline->attachments->count() > 0)
        <div class="mt-6">
            <label class="block text-sm font-black text-gray-700 uppercase italic mb-2">Arquivos Atuais</label>
            <div class="grid grid-cols-1 gap-2">
                @foreach ($deadline->attachments as $file)
                    <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-xl">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                            </svg>
                            <span class="text-sm font-medium text-gray-700 truncate max-w-[200px]">
                                {{ $file->original_name }}
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ Storage::url($file->file_path) }}" target="_blank"
                                class="text-xs font-bold text-indigo-600 hover:underline">
                                Visualizar
                            </a>
                            {{-- Aqui poderíamos colocar um botão de excluir anexo no futuro --}}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
    function checkDueDate(input) {
        const feedback = document.getElementById('date-feedback');
        const text = document.getElementById('feedback-text');
        const icon = document.getElementById('feedback-icon');

        // Ajuste para comparar apenas as datas (sem horas)
        const selectedDate = new Date(input.value + 'T00:00:00');
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        // Reseta classes
        feedback.classList.add('hidden');
        input.classList.remove('border-red-500', 'ring-red-200', 'border-orange-500', 'ring-orange-200');

        if (!input.value) return;

        if (selectedDate < today) {
            // ATRASADO
            feedback.className =
                "mt-2 flex items-center gap-2 p-2 rounded-md border text-xs font-bold uppercase bg-red-50 border-red-100 text-red-600";
            text.innerText = "Atenção: Este documento já está vencido!";
            icon.innerHTML = '⚠️';
            input.classList.add('border-red-500', 'ring-red-200');
            feedback.classList.remove('hidden');
        } else if (selectedDate.getTime() === today.getTime()) {
            // VENCE HOJE
            feedback.className =
                "mt-2 flex items-center gap-2 p-2 rounded-md border text-xs font-bold uppercase bg-orange-50 border-orange-100 text-orange-600";
            text.innerText = "Fique atento: Isso vence hoje!";
            icon.innerHTML = '🔔';
            input.classList.add('border-orange-500', 'ring-orange-200');
            feedback.classList.remove('hidden');
        }
    }

    // Inicializa ao carregar (para edições)
    document.addEventListener('DOMContentLoaded', function() {
        const dateInput = document.getElementById('due_date');
        if (dateInput.value) checkDueDate(dateInput);
    });
</script>
