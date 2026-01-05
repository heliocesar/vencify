@php
    $documentValue = old('document', $client->document ?? '');
    $formattedDocument = $documentValue;

    if (!empty($documentValue)) {
        $doc = preg_replace('/[^0-9]/', '', $documentValue);
        if (strlen($doc) === 11) {
            $formattedDocument = preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', "$1.$2.$3-$4", $doc);
        } elseif (strlen($doc) === 14) {
            $formattedDocument = preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', "$1.$2.$3/$4-$5", $doc);
        }
    }
@endphp

<div class="space-y-6">
    {{-- Seção: Informações Básicas --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="md:col-span-2">
            <label class="block text-sm font-bold text-gray-700 mb-1">Nome Completo / Razão Social</label>
            <input type="text" name="name"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                value="{{ old('name', $client->name ?? '') }}" placeholder="Digite o nome do cliente" required>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">E-mail de Contato</label>
            <input type="email" name="email"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                value="{{ old('email', $client->email ?? '') }}" placeholder="exemplo@email.com">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">WhatsApp</label>
            <input type="text" name="whatsapp" id="whatsapp_input" oninput="maskPhone(this)"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                value="{{ old('whatsapp', $client->whatsapp ?? '') }}" placeholder="(00) 00000-0000">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Documento (CPF/CNPJ)</label>
            <input type="text" name="document" id="doc_input" oninput="maskDocument(this)" maxlength="18"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                value="{{ $formattedDocument }}" placeholder="000.000.000-00">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Status do Cliente</label>
            <select name="is_active"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                <option value="1" {{ old('is_active', $client->is_active ?? 1) == 1 ? 'selected' : '' }}>✅ Ativo
                </option>
                <option value="0" {{ old('is_active', $client->is_active ?? 1) == 0 ? 'selected' : '' }}>❌ Inativo
                </option>
            </select>
        </div>
    </div>

    {{-- Seção: Financeiro --}}
    <div class="bg-indigo-50/50 p-4 rounded-2xl border border-indigo-100 grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="md:col-span-2">
            <h4 class="text-xs font-black text-indigo-900 uppercase tracking-widest">Configuração de Honorários</h4>
        </div>
        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Valor Mensal (R$)</label>
            <input type="number" step="0.01" name="fee_value"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5"
                value="{{ old('fee_value', $client->fee_value ?? '') }}" placeholder="0.00">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Dia do Vencimento</label>
            <input type="number" name="due_day" min="1" max="31"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5"
                value="{{ old('due_day', $client->due_day ?? '') }}" placeholder="Ex: 10">
        </div>
    </div>

    <div>
        <label class="block text-sm font-bold text-gray-700 mb-1">Observações Internas</label>
        <textarea name="notes" rows="3"
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
            placeholder="Informações fiscais, regime de tributação, etc...">{{ old('notes', $client->notes ?? '') }}</textarea>
    </div>
</div>

<script>
    function maskDocument(i) {
        let v = i.value.replace(/\D/g, '');
        if (v.length <= 11) {
            i.value = v.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/g, "\$1.\$2.\$3-\$4");
        } else {
            i.value = v.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/, "$1.$2.$3/$4-$5");
        }
    }

    function maskPhone(i) {
        let v = i.value.replace(/\D/g, '');
        if (v.length > 10) {
            v = v.replace(/^(\d{2})(\d{5})(\d{4}).*/, "($1) $2-$3");
        } else if (v.length > 5) {
            v = v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, "($1) $2-$3");
        } else if (v.length > 2) {
            v = v.replace(/^(\d{2})(\d{0,5})/, "($1) $2");
        }
        i.value = v;
    }
</script>
