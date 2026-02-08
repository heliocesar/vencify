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

    {{-- Seção: Emissão NF-e --}}
    <div class="bg-emerald-50/50 p-4 rounded-2xl border border-emerald-100 grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="md:col-span-2 flex items-center justify-between gap-3">
            <h4 class="text-xs font-black text-emerald-900 uppercase tracking-widest">Configuração do Emissor (NF-e)</h4>
            <label class="inline-flex items-center gap-2 text-xs font-bold text-emerald-900">
                <input type="checkbox" name="nfe_enabled" value="1"
                    {{ old('nfe_enabled', $client->nfe_enabled ?? false) ? 'checked' : '' }}>
                Ativar emissão para este cliente
            </label>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">UF de emissão</label>
            <select name="nfe_uf"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5">
                <option value="">Selecione</option>
                @php
                    $ufs = ['AC', 'AL', 'AP', 'AM', 'BA', 'CE', 'DF', 'ES', 'GO', 'MA', 'MT', 'MS', 'MG', 'PA', 'PB', 'PR', 'PE', 'PI', 'RJ', 'RN', 'RS', 'RO', 'RR', 'SC', 'SP', 'SE', 'TO'];
                    $selectedUf = old('nfe_uf', $client->nfe_uf ?? '');
                @endphp
                @foreach ($ufs as $uf)
                    <option value="{{ $uf }}" {{ $selectedUf === $uf ? 'selected' : '' }}>{{ $uf }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Ambiente</label>
            <select name="nfe_environment"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5">
                <option value="">Selecione</option>
                <option value="homologacao"
                    {{ old('nfe_environment', $client->nfe_environment ?? '') === 'homologacao' ? 'selected' : '' }}>
                    Homologação
                </option>
                <option value="producao"
                    {{ old('nfe_environment', $client->nfe_environment ?? '') === 'producao' ? 'selected' : '' }}>
                    Produção
                </option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">CRT</label>
            <select name="nfe_crt"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5">
                <option value="">Selecione</option>
                <option value="1" {{ old('nfe_crt', $client->nfe_crt ?? '') === '1' ? 'selected' : '' }}>
                    1 - Simples Nacional
                </option>
                <option value="2" {{ old('nfe_crt', $client->nfe_crt ?? '') === '2' ? 'selected' : '' }}>
                    2 - Simples Nacional (Excesso)
                </option>
                <option value="3" {{ old('nfe_crt', $client->nfe_crt ?? '') === '3' ? 'selected' : '' }}>
                    3 - Regime Normal
                </option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">IE do emitente</label>
            <input type="text" name="nfe_ie" value="{{ old('nfe_ie', $client->nfe_ie ?? '') }}"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5"
                placeholder="Inscrição Estadual">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Regime</label>
            <input type="text" name="nfe_regime" value="{{ old('nfe_regime', $client->nfe_regime ?? '') }}"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5"
                placeholder="Ex: Simples Nacional, Lucro Presumido">
        </div>

        <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Provedor / Integração</label>
            <select name="nfe_provider"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5">
                <option value="">Selecione</option>
                <option value="acbr"
                    {{ old('nfe_provider', $client->nfe_provider ?? '') === 'acbr' ? 'selected' : '' }}>
                    ACBr
                </option>
                <option value="stub"
                    {{ old('nfe_provider', $client->nfe_provider ?? '') === 'stub' ? 'selected' : '' }}>
                    Simulador
                </option>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Série</label>
                <input type="text" name="nfe_series" value="{{ old('nfe_series', $client->nfe_series ?? '') }}"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5"
                    placeholder="1">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Próximo número</label>
                <input type="number" name="nfe_next_number"
                    value="{{ old('nfe_next_number', $client->nfe_next_number ?? '') }}" min="1"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5"
                    placeholder="1">
            </div>
        </div>

        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-bold text-gray-700 mb-1">Endereço do emitente</label>
                <input type="text" name="nfe_address" value="{{ old('nfe_address', $client->nfe_address ?? '') }}"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5"
                    placeholder="Rua/Av">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Número</label>
                <input type="text" name="nfe_number" value="{{ old('nfe_number', $client->nfe_number ?? '') }}"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Bairro</label>
                <input type="text" name="nfe_neighborhood" value="{{ old('nfe_neighborhood', $client->nfe_neighborhood ?? '') }}"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Cidade</label>
                <input type="text" name="nfe_city" value="{{ old('nfe_city', $client->nfe_city ?? '') }}"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Código IBGE</label>
                <input type="text" name="nfe_city_code" value="{{ old('nfe_city_code', $client->nfe_city_code ?? '') }}"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">CEP</label>
                <input type="text" name="nfe_zip" value="{{ old('nfe_zip', $client->nfe_zip ?? '') }}"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5">
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-700 mb-1">Telefone</label>
                <input type="text" name="nfe_phone" value="{{ old('nfe_phone', $client->nfe_phone ?? '') }}"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 bg-white p-2.5">
            </div>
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
