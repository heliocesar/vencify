@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Nova Nota Fiscal</h2>
        <a href="{{ route('invoices.index') }}"
            class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
            Voltar
        </a>
    </div>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('partials.alerts')

        <form action="{{ route('invoices.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-white shadow-sm rounded-xl border border-gray-200 p-6 space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Cliente</label>
                <select name="client_id" required
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                    <option value="">Selecione</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Número</label>
                    <input type="text" name="number" value="{{ old('number') }}" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                        placeholder="000123">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Série</label>
                    <input type="text" name="series" value="{{ old('series') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                        placeholder="1">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Emissão</label>
                    <input type="date" name="issued_at" value="{{ old('issued_at', now()->format('Y-m-d')) }}" required
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Chave de acesso</label>
                    <input type="text" name="access_key" value="{{ old('access_key') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                        placeholder="Opcional">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Valor total</label>
                    <input type="number" step="0.01" name="total_value" value="{{ old('total_value') }}"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                        placeholder="0,00">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">XML da Nota</label>
                    <input type="file" name="xml_file" accept=".xml"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                    <p class="text-[10px] text-gray-400 mt-1">Obrigatório para envio ao cliente.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">PDF da Nota</label>
                    <input type="file" name="pdf_file" accept=".pdf"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5">
                </div>
            </div>

            <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 p-4">
                <label class="inline-flex items-center gap-2 text-xs font-bold text-emerald-900">
                    <input type="checkbox" name="issue_automatic" value="1"
                        {{ old('issue_automatic') ? 'checked' : '' }}>
                    Emitir automaticamente (usa configuração NF-e do cliente)
                </label>
                <p class="text-[10px] text-emerald-800 mt-2">
                    Se marcado, o XML será gerado automaticamente e o upload não será obrigatório.
                </p>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Observações</label>
                <textarea name="notes" rows="3"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-gray-50 p-2.5"
                    placeholder="Opcional">{{ old('notes') }}</textarea>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 space-y-4">
                <h3 class="text-xs font-black uppercase text-slate-600">Destinatário (NF-e)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Nome / Razão Social</label>
                        <input type="text" name="recipient_name" value="{{ old('recipient_name') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">CPF/CNPJ</label>
                        <input type="text" name="recipient_document" value="{{ old('recipient_document') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Inscrição Estadual</label>
                        <input type="text" name="recipient_ie" value="{{ old('recipient_ie') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">E-mail</label>
                        <input type="email" name="recipient_email" value="{{ old('recipient_email') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Telefone</label>
                        <input type="text" name="recipient_phone" value="{{ old('recipient_phone') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Endereço</label>
                        <input type="text" name="recipient_address" value="{{ old('recipient_address') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Número</label>
                        <input type="text" name="recipient_number" value="{{ old('recipient_number') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Bairro</label>
                        <input type="text" name="recipient_neighborhood" value="{{ old('recipient_neighborhood') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Cidade</label>
                        <input type="text" name="recipient_city" value="{{ old('recipient_city') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Código IBGE</label>
                        <input type="text" name="recipient_city_code" value="{{ old('recipient_city_code') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">UF</label>
                        <input type="text" name="recipient_state" maxlength="2" value="{{ old('recipient_state') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">CEP</label>
                        <input type="text" name="recipient_zip" value="{{ old('recipient_zip') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 bg-white p-2.5">
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-indigo-100 bg-indigo-50/60 p-4 space-y-4" x-data="invoiceItems()">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-black uppercase text-indigo-700">Itens da NF-e</h3>
                    <button type="button" @click="addItem()"
                        class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-black uppercase tracking-widest hover:bg-indigo-700 transition">
                        Adicionar Item
                    </button>
                </div>

                <template x-for="(item, index) in items" :key="index">
                    <div class="rounded-lg border border-indigo-100 bg-white p-4 grid grid-cols-1 md:grid-cols-6 gap-3">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Descrição</label>
                            <input type="text" :name="`items[${index}][description]`" x-model="item.description" required
                                class="w-full rounded-md border-gray-300 shadow-sm bg-gray-50 p-2">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">NCM</label>
                            <input type="text" :name="`items[${index}][ncm]`" x-model="item.ncm"
                                class="w-full rounded-md border-gray-300 shadow-sm bg-gray-50 p-2">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">CFOP</label>
                            <input type="text" :name="`items[${index}][cfop]`" x-model="item.cfop"
                                class="w-full rounded-md border-gray-300 shadow-sm bg-gray-50 p-2">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">CST</label>
                            <input type="text" :name="`items[${index}][cst]`" x-model="item.cst"
                                class="w-full rounded-md border-gray-300 shadow-sm bg-gray-50 p-2">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Unidade</label>
                            <input type="text" :name="`items[${index}][ucom]`" x-model="item.ucom"
                                class="w-full rounded-md border-gray-300 shadow-sm bg-gray-50 p-2" placeholder="UN">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Qtd</label>
                            <input type="number" step="0.0001" :name="`items[${index}][quantity]`"
                                x-model.number="item.quantity" @input="recalc(index)"
                                class="w-full rounded-md border-gray-300 shadow-sm bg-gray-50 p-2">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Vlr Unit.</label>
                            <input type="number" step="0.0001" :name="`items[${index}][unit_value]`"
                                x-model.number="item.unit_value" @input="recalc(index)"
                                class="w-full rounded-md border-gray-300 shadow-sm bg-gray-50 p-2">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Total</label>
                            <input type="number" step="0.01" :name="`items[${index}][total_value]`"
                                x-model.number="item.total_value" readonly
                                class="w-full rounded-md border-gray-200 shadow-sm bg-gray-100 p-2">
                        </div>
                        <div class="md:col-span-6 grid grid-cols-2 md:grid-cols-6 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">vBC</label>
                                <input type="number" step="0.01" :name="`items[${index}][vbc]`"
                                    x-model.number="item.vbc" class="w-full rounded-md border-gray-300 bg-gray-50 p-2">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">% ICMS</label>
                                <input type="number" step="0.0001" :name="`items[${index}][picms]`"
                                    x-model.number="item.picms" class="w-full rounded-md border-gray-300 bg-gray-50 p-2">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">vICMS</label>
                                <input type="number" step="0.01" :name="`items[${index}][vicms]`"
                                    x-model.number="item.vicms" class="w-full rounded-md border-gray-300 bg-gray-50 p-2">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">% PIS</label>
                                <input type="number" step="0.0001" :name="`items[${index}][ppis]`"
                                    x-model.number="item.ppis" class="w-full rounded-md border-gray-300 bg-gray-50 p-2">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">vPIS</label>
                                <input type="number" step="0.01" :name="`items[${index}][vpis]`"
                                    x-model.number="item.vpis" class="w-full rounded-md border-gray-300 bg-gray-50 p-2">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">% COFINS</label>
                                <input type="number" step="0.0001" :name="`items[${index}][pcofins]`"
                                    x-model.number="item.pcofins" class="w-full rounded-md border-gray-300 bg-gray-50 p-2">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">vCOFINS</label>
                                <input type="number" step="0.01" :name="`items[${index}][vcofins]`"
                                    x-model.number="item.vcofins" class="w-full rounded-md border-gray-300 bg-gray-50 p-2">
                            </div>
                        </div>
                        <div class="md:col-span-6 flex justify-end">
                            <button type="button" @click="removeItem(index)"
                                class="text-xs font-bold text-red-600">Remover</button>
                        </div>
                    </div>
                </template>
            </div>

            <div class="rounded-xl border border-amber-100 bg-amber-50/60 p-4 space-y-4">
                <h3 class="text-xs font-black uppercase text-amber-700">Transporte</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Modalidade Frete</label>
                        <select name="freight_mode"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                            <option value="">Selecione</option>
                            <option value="0">0 - Emitente</option>
                            <option value="1">1 - Destinatário</option>
                            <option value="2">2 - Terceiros</option>
                            <option value="9">9 - Sem frete</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Transportadora</label>
                        <input type="text" name="carrier_name" value="{{ old('carrier_name') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">CNPJ/CPF</label>
                        <input type="text" name="carrier_document" value="{{ old('carrier_document') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">IE</label>
                        <input type="text" name="carrier_ie" value="{{ old('carrier_ie') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Endereço</label>
                        <input type="text" name="carrier_address" value="{{ old('carrier_address') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Cidade</label>
                        <input type="text" name="carrier_city" value="{{ old('carrier_city') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">UF</label>
                        <input type="text" name="carrier_state" maxlength="2" value="{{ old('carrier_state') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Placa</label>
                        <input type="text" name="carrier_plate" value="{{ old('carrier_plate') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">UF Placa</label>
                        <input type="text" name="carrier_plate_uf" maxlength="2" value="{{ old('carrier_plate_uf') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">RNTC</label>
                        <input type="text" name="carrier_rntc" value="{{ old('carrier_rntc') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Qtd Volumes</label>
                        <input type="number" name="volume_qty" value="{{ old('volume_qty') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Espécie</label>
                        <input type="text" name="volume_species" value="{{ old('volume_species') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Marca</label>
                        <input type="text" name="volume_brand" value="{{ old('volume_brand') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Numeração</label>
                        <input type="text" name="volume_number" value="{{ old('volume_number') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Peso Bruto</label>
                        <input type="number" step="0.001" name="volume_weight" value="{{ old('volume_weight') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-white p-2.5">
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-sky-100 bg-sky-50/60 p-4 space-y-4" x-data="invoicePayments()">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-black uppercase text-sky-700">Pagamentos</h3>
                    <button type="button" @click="addPayment()"
                        class="px-3 py-1.5 rounded-lg bg-sky-600 text-white text-xs font-black uppercase tracking-widest hover:bg-sky-700 transition">
                        Adicionar Pagamento
                    </button>
                </div>

                <template x-for="(payment, index) in payments" :key="index">
                    <div class="rounded-lg border border-sky-100 bg-white p-4 grid grid-cols-1 md:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Método</label>
                            <select :name="`payments[${index}][method]`" x-model="payment.method"
                                class="w-full rounded-md border-gray-300 shadow-sm bg-gray-50 p-2">
                                <option value="">Selecione</option>
                                <option value="01">01 - Dinheiro</option>
                                <option value="03">03 - Cartão Crédito</option>
                                <option value="04">04 - Cartão Débito</option>
                                <option value="15">15 - Boleto</option>
                                <option value="90">90 - Sem pagamento</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Valor</label>
                            <input type="number" step="0.01" :name="`payments[${index}][value]`"
                                x-model.number="payment.value" class="w-full rounded-md border-gray-300 bg-gray-50 p-2">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-bold uppercase text-gray-500 mb-1">Detalhe</label>
                            <input type="text" :name="`payments[${index}][detail]`" x-model="payment.detail"
                                class="w-full rounded-md border-gray-300 bg-gray-50 p-2">
                        </div>
                        <div class="md:col-span-4 flex justify-end">
                            <button type="button" @click="removePayment(index)"
                                class="text-xs font-bold text-red-600">Remover</button>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="inline-flex justify-center px-5 py-3 bg-indigo-600 text-white text-xs font-black uppercase tracking-widest rounded-lg hover:bg-indigo-700 transition">
                    Salvar nota
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        function invoiceItems() {
            return {
                items: [{
                    description: '',
                    ncm: '',
                    cfop: '',
                    cst: '',
                    ucom: 'UN',
                    quantity: 1,
                    unit_value: 0,
                    total_value: 0,
                    vbc: null,
                    picms: null,
                    vicms: null,
                    ppis: null,
                    vpis: null,
                    pcofins: null,
                    vcofins: null
                }],
                addItem() {
                    this.items.push({
                        description: '',
                        ncm: '',
                        cfop: '',
                        cst: '',
                        ucom: 'UN',
                        quantity: 1,
                        unit_value: 0,
                        total_value: 0,
                        vbc: null,
                        picms: null,
                        vicms: null,
                        ppis: null,
                        vpis: null,
                        pcofins: null,
                        vcofins: null
                    });
                },
                removeItem(index) {
                    if (this.items.length === 1) return;
                    this.items.splice(index, 1);
                },
                recalc(index) {
                    const item = this.items[index];
                    const total = (item.quantity || 0) * (item.unit_value || 0);
                    item.total_value = Math.round(total * 100) / 100;
                }
            }
        }

        function invoicePayments() {
            return {
                payments: [],
                addPayment() {
                    this.payments.push({
                        method: '',
                        value: 0,
                        detail: ''
                    });
                },
                removePayment(index) {
                    if (this.payments.length === 1) return;
                    this.payments.splice(index, 1);
                }
            }
        }
    </script>
@endpush
