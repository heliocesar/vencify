@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">Manual do Usuário</h2>
            <p class="text-xs text-gray-500">Guia completo com telas e passo a passo</p>
        </div>
        <a href="{{ route('manual.pdf') }}"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-sm transition">
            Baixar PDF
        </a>
    </div>
@endsection

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h3 class="text-sm font-black uppercase text-indigo-700">1. Acesso ao sistema (primeiro passo)</h3>
            <ol class="list-decimal ml-5 text-sm text-gray-600 space-y-2">
                <li>Abra o navegador e digite a URL do sistema fornecida pelo seu escritório.</li>
                <li>Clique em <strong>Entrar</strong> (canto superior direito).</li>
                <li>Digite seu e-mail e sua senha.</li>
                <li>Clique no botão <strong>Entrar</strong>.</li>
                <li>Você verá a tela principal chamada <strong>Dashboard</strong>.</li>
            </ol>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <div class="max-w-md mx-auto bg-white border border-gray-200 rounded-xl p-4">
                    <div class="text-center text-sm font-black text-indigo-600 mb-4">Vencify</div>
                    <div class="space-y-3">
                        <input type="email" placeholder="E-mail"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-gray-50 p-2.5" disabled>
                        <input type="password" placeholder="Senha"
                            class="w-full rounded-lg border-gray-300 shadow-sm bg-gray-50 p-2.5" disabled>
                        <button type="button"
                            class="w-full inline-flex justify-center px-4 py-2 bg-indigo-600 text-white text-xs font-black uppercase tracking-widest rounded-lg opacity-70 cursor-not-allowed">
                            Entrar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h3 class="text-sm font-black uppercase text-indigo-700">2. Dashboard (o que você vê primeiro)</h3>
            <ol class="list-decimal ml-5 text-sm text-gray-600 space-y-2">
                <li>Observe os cartões com números (ex.: prazos, notas, alertas).</li>
                <li>Se houver alerta em vermelho, ele indica algo urgente.</li>
                <li>Use o menu no topo para acessar outras áreas.</li>
            </ol>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="bg-white border border-gray-200 rounded-xl p-4">
                        <div class="text-xs font-black uppercase text-gray-500">Prazos</div>
                        <div class="text-2xl font-black text-gray-800">18</div>
                        <div class="text-[10px] text-gray-400">Mês atual</div>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-xl p-4">
                        <div class="text-xs font-black uppercase text-gray-500">Notas</div>
                        <div class="text-2xl font-black text-gray-800">6</div>
                        <div class="text-[10px] text-gray-400">Emitidas</div>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-xl p-4">
                        <div class="text-xs font-black uppercase text-gray-500">Alertas</div>
                        <div class="text-2xl font-black text-red-600">2</div>
                        <div class="text-[10px] text-gray-400">Críticos</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h3 class="text-sm font-black uppercase text-indigo-700">3. Clientes (criar, editar e excluir)</h3>
            <ol class="list-decimal ml-5 text-sm text-gray-600 space-y-2">
                <li>No menu superior, clique em <strong>Clientes</strong>.</li>
                <li>Para criar:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Clique em <strong>Novo Cliente</strong>.</li>
                        <li>Preencha nome, e-mail, documento e WhatsApp.</li>
                        <li>Clique em <strong>Salvar</strong>.</li>
                    </ol>
                </li>
                <li>Para editar:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Na lista, clique em <strong>Editar</strong>.</li>
                        <li>Altere o que precisar.</li>
                        <li>Clique em <strong>Salvar</strong>.</li>
                    </ol>
                </li>
                <li>Para excluir:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Na lista, clique em <strong>Excluir</strong>.</li>
                        <li>Confirme a exclusão.</li>
                    </ol>
                </li>
            </ol>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 space-y-4">
                <table class="w-full text-left bg-white border border-gray-200 rounded-xl overflow-hidden">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Cliente</th>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-4 py-3 text-sm font-bold">Empresa Alfa</td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2 py-1 rounded-full bg-green-100 text-green-700 font-black">ATIVO</span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button type="button"
                                    class="px-3 py-1 rounded-lg bg-gray-100 text-gray-500 text-xs font-bold cursor-not-allowed"
                                    disabled>
                                    Editar
                                </button>
                                <button type="button"
                                    class="px-3 py-1 rounded-lg bg-red-50 text-red-500 text-xs font-bold cursor-not-allowed"
                                    disabled>
                                    Excluir
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="bg-white border border-gray-200 rounded-xl p-4 space-y-3">
                    <div class="text-xs font-black uppercase text-gray-500">Formulário de Cliente</div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <input type="text" placeholder="Nome / Razão Social"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                        <input type="text" placeholder="E-mail"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                        <input type="text" placeholder="Documento (CPF/CNPJ)"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                        <input type="text" placeholder="WhatsApp"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h3 class="text-sm font-black uppercase text-indigo-700">4. Configuração NF-e por cliente</h3>
            <ol class="list-decimal ml-5 text-sm text-gray-600 space-y-2">
                <li>Abra o cliente desejado em <strong>Clientes</strong>.</li>
                <li>Role até a seção <strong>Configuração do Emissor (NF-e)</strong>.</li>
                <li>Preencha:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>UF e Ambiente (Homologação/Produção).</li>
                        <li>CRT e IE do emitente.</li>
                        <li>Endereço completo do emitente.</li>
                        <li>Provedor (ACBr).</li>
                    </ol>
                </li>
                <li>Clique em <strong>Salvar</strong>.</li>
            </ol>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <div class="bg-white border border-gray-200 rounded-xl p-4 space-y-3">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <input type="text" placeholder="UF de emissão"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                        <input type="text" placeholder="Ambiente (Homologação/Produção)"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                        <input type="text" placeholder="CRT"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                        <input type="text" placeholder="IE do emitente"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                    </div>
                    <input type="text" placeholder="Endereço do emitente"
                        class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h3 class="text-sm font-black uppercase text-indigo-700">5. Documentos do cliente (adicionar e enviar)</h3>
            <ol class="list-decimal ml-5 text-sm text-gray-600 space-y-2">
                <li>Abra um cliente e procure a seção de documentos.</li>
                <li>Para adicionar:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Digite o nome do documento.</li>
                        <li>Clique para escolher o arquivo (PDF/JPG/PNG).</li>
                        <li>Clique em <strong>Salvar Documento</strong>.</li>
                    </ol>
                </li>
                <li>Para enviar:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Clique em <strong>Enviar Documentos</strong>.</li>
                        <li>O sistema envia para o e-mail do cliente.</li>
                    </ol>
                </li>
            </ol>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <div class="bg-white border border-gray-200 rounded-xl p-4 space-y-3">
                    <input type="text" placeholder="Nome do documento"
                        class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                    <input type="text" placeholder="Arquivo (PDF/JPG/PNG)"
                        class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                    <button type="button"
                        class="inline-flex px-4 py-2 bg-indigo-600 text-white text-xs font-black uppercase tracking-widest rounded-lg opacity-70 cursor-not-allowed">
                        Salvar Documento
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h3 class="text-sm font-black uppercase text-indigo-700">6. Certificados digitais (para emissão NF-e)</h3>
            <ol class="list-decimal ml-5 text-sm text-gray-600 space-y-2">
                <li>Abra o cliente e localize a seção de certificados.</li>
                <li>Preencha nome, tipo (A1/A3) e validade.</li>
                <li>Faça upload do certificado A1 e informe a senha.</li>
                <li>Clique em <strong>Salvar</strong>.</li>
                <li>Quando estiver perto de vencer, o sistema mostra alertas.</li>
            </ol>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <div class="bg-white border border-gray-200 rounded-xl p-4 space-y-3">
                    <input type="text" placeholder="Nome do certificado"
                        class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                    <input type="text" placeholder="Tipo (A1/A3)"
                        class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                    <input type="text" placeholder="Validade"
                        class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                    <input type="password" placeholder="Senha"
                        class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h3 class="text-sm font-black uppercase text-indigo-700">7. Vencimentos (criar, editar e excluir)</h3>
            <ol class="list-decimal ml-5 text-sm text-gray-600 space-y-2">
                <li>No menu, clique em <strong>Vencimentos</strong>.</li>
                <li>Para criar:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Clique em <strong>Novo Vencimento</strong>.</li>
                        <li>Escolha cliente, obrigação e data.</li>
                        <li>Clique em <strong>Salvar</strong>.</li>
                    </ol>
                </li>
                <li>Para editar:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Na lista, clique em <strong>Editar</strong>.</li>
                        <li>Faça ajustes e salve.</li>
                    </ol>
                </li>
                <li>Para excluir:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Clique em <strong>Excluir</strong> e confirme.</li>
                    </ol>
                </li>
            </ol>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <table class="w-full text-left bg-white border border-gray-200 rounded-xl overflow-hidden">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Cliente</th>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Obrigação</th>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase text-center">Data</th>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-4 py-3 text-sm font-bold">Empresa Alfa</td>
                            <td class="px-4 py-3 text-sm">DCTF Mensal</td>
                            <td class="px-4 py-3 text-center text-sm">10/02/2026</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button type="button"
                                    class="px-2 py-1 rounded-md bg-gray-100 text-gray-500 text-xs font-bold cursor-not-allowed"
                                    disabled>
                                    Editar
                                </button>
                                <button type="button"
                                    class="px-2 py-1 rounded-md bg-red-50 text-red-500 text-xs font-bold cursor-not-allowed"
                                    disabled>
                                    Excluir
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h3 class="text-sm font-black uppercase text-indigo-700">8. Notas Fiscais (criar, emitir, baixar e enviar)</h3>
            <ol class="list-decimal ml-5 text-sm text-gray-600 space-y-2">
                <li>No menu, clique em <strong>Notas Fiscais</strong>.</li>
                <li>Para criar:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Clique em <strong>Nova Nota</strong>.</li>
                        <li>Escolha o cliente e preencha número/série/data.</li>
                        <li>Adicione os itens (NCM, CFOP, CST, valores).</li>
                        <li>Preencha dados do destinatário.</li>
                        <li>Se necessário, informe transporte e pagamentos.</li>
                        <li>Marque <strong>Emitir automaticamente</strong> (opcional).</li>
                        <li>Clique em <strong>Salvar nota</strong>.</li>
                    </ol>
                </li>
                <li>Para emitir (se não marcou automático):
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Na lista, clique em <strong>Emitir</strong>.</li>
                        <li>O XML/PDF será gerado automaticamente.</li>
                    </ol>
                </li>
                <li>Para baixar:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Clique em <strong>XML</strong> ou <strong>PDF</strong>.</li>
                    </ol>
                </li>
                <li>Para enviar por e-mail:
                    <ol class="list-decimal ml-5 mt-2 text-sm text-gray-600 space-y-1">
                        <li>Clique em <strong>Enviar</strong>.</li>
                        <li>O sistema envia para o e-mail do cliente.</li>
                    </ol>
                </li>
            </ol>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 space-y-4">
                <div class="bg-white border border-gray-200 rounded-xl p-4 space-y-3">
                    <div class="text-xs font-black uppercase text-gray-500">Formulário da nota</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <input type="text" placeholder="Cliente"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                        <input type="text" placeholder="Número"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                        <input type="text" placeholder="Série"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <input type="text" placeholder="NCM"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                        <input type="text" placeholder="CFOP / CST"
                            class="w-full rounded-lg border-gray-300 bg-gray-50 p-2.5" disabled>
                    </div>
                </div>
                <table class="w-full text-left bg-white border border-gray-200 rounded-xl overflow-hidden">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Cliente</th>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Nota</th>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-4 py-3 text-sm font-bold">Empresa Alfa</td>
                            <td class="px-4 py-3 text-sm">NF 000123</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <button type="button"
                                    class="px-2 py-1 rounded-md bg-emerald-50 text-emerald-700 text-xs font-bold cursor-not-allowed"
                                    disabled>
                                    Emitir
                                </button>
                                <button type="button"
                                    class="px-2 py-1 rounded-md bg-gray-100 text-gray-500 text-xs font-bold cursor-not-allowed"
                                    disabled>
                                    Enviar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
            <h3 class="text-sm font-black uppercase text-indigo-700">9. Auditoria (acompanhar ações)</h3>
            <ol class="list-decimal ml-5 text-sm text-gray-600 space-y-2">
                <li>No menu, clique em <strong>Auditoria</strong>.</li>
                <li>Veja quem fez cada ação e em qual data.</li>
                <li>Use a lista para verificar alterações importantes.</li>
            </ol>
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                <table class="w-full text-left bg-white border border-gray-200 rounded-xl overflow-hidden">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Data</th>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Usuário</th>
                            <th class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Ação</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr>
                            <td class="px-4 py-3 text-sm">06/02/2026 10:12</td>
                            <td class="px-4 py-3 text-sm">Helio</td>
                            <td class="px-4 py-3 text-sm">Criou cliente Empresa Alfa</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
