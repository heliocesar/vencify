<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Manual do Usuário - Vencify</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 12px; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        h2 { font-size: 14px; margin-top: 18px; }
        ol { margin: 6px 0 0 18px; }
        li { margin-bottom: 4px; }
        .subtitle { color: #6b7280; margin-bottom: 10px; }
        .card { border: 1px solid #e5e7eb; padding: 10px; margin-top: 8px; background: #f9fafb; }
        .panel { border: 1px solid #e5e7eb; padding: 8px; background: #ffffff; }
        .muted { color: #6b7280; font-size: 11px; }
        .input { border: 1px solid #d1d5db; padding: 6px; margin-bottom: 6px; background: #f3f4f6; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e5e7eb; padding: 6px; text-align: left; font-size: 11px; }
        th { background: #f3f4f6; text-transform: uppercase; font-size: 10px; color: #6b7280; }
        .badge { display: inline-block; padding: 2px 6px; font-size: 10px; border-radius: 10px; background: #e5e7eb; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-red { background: #fee2e2; color: #991b1b; }
        .actions { text-align: right; white-space: nowrap; }
    </style>
</head>
<body>
    <h1>Manual do Usuário</h1>
    <div class="subtitle">Guia rápido para o uso do Vencify</div>

    <h2>1. Acesso ao sistema</h2>
    <ol>
        <li>Abra o navegador e digite a URL do sistema.</li>
        <li>Clique em Entrar.</li>
        <li>Digite e-mail e senha.</li>
        <li>Clique no botão Entrar.</li>
        <li>Você verá o Dashboard.</li>
    </ol>
    <div class="card">
        <div class="panel">
            <div class="muted">Tela de Login</div>
            <div class="input">E-mail</div>
            <div class="input">Senha</div>
            <div class="input muted">Botão Entrar (desabilitado)</div>
        </div>
    </div>

    <h2>2. Dashboard</h2>
    <ol>
        <li>Veja os indicadores principais (prazos, notas, alertas).</li>
        <li>Use o menu superior para navegar.</li>
    </ol>
    <div class="card">
        <div class="panel">
            <div class="muted">Dashboard</div>
            <table>
                <tr>
                    <th>Prazos</th>
                    <th>Notas</th>
                    <th>Alertas</th>
                </tr>
                <tr>
                    <td><strong>18</strong></td>
                    <td><strong>6</strong></td>
                    <td><strong>2</strong></td>
                </tr>
            </table>
        </div>
    </div>

    <h2>3. Clientes (criar, editar e excluir)</h2>
    <ol>
        <li>Acesse Clientes no menu.</li>
        <li>Para criar: clique em Novo Cliente, preencha e salve.</li>
        <li>Para editar: clique em Editar, altere e salve.</li>
        <li>Para excluir: clique em Excluir e confirme.</li>
    </ol>
    <div class="card">
        <div class="panel">
            <div class="muted">Clientes</div>
            <table>
                <tr>
                    <th>Cliente</th>
                    <th>Status</th>
                    <th class="actions">Ações</th>
                </tr>
                <tr>
                    <td>Empresa Alfa</td>
                    <td><span class="badge badge-green">ATIVO</span></td>
                    <td class="actions">Editar | Excluir</td>
                </tr>
            </table>
        </div>
    </div>

    <h2>4. Configuração NF-e por cliente</h2>
    <ol>
        <li>Abra o cliente e vá até Configuração do Emissor (NF-e).</li>
        <li>Preencha UF, ambiente, CRT, IE e endereço completo.</li>
        <li>Selecione ACBr como provedor e salve.</li>
    </ol>
    <div class="card">
        <div class="panel">
            <div class="muted">Configuração NF-e</div>
            <div class="input">UF de emissão</div>
            <div class="input">Ambiente (Homologação/Produção)</div>
            <div class="input">CRT</div>
            <div class="input">IE do emitente</div>
            <div class="input">Endereço do emitente</div>
        </div>
    </div>

    <h2>5. Documentos do cliente</h2>
    <ol>
        <li>Abra o cliente e localize Documentos.</li>
        <li>Digite o nome do documento.</li>
        <li>Escolha o arquivo e salve.</li>
        <li>Clique em Enviar Documentos para mandar por e-mail.</li>
    </ol>
    <div class="card">
        <div class="panel">
            <div class="muted">Documentos do Cliente</div>
            <div class="input">Nome do documento</div>
            <div class="input">Arquivo (PDF/JPG/PNG)</div>
            <div class="input muted">Botão Salvar Documento (desabilitado)</div>
        </div>
    </div>

    <h2>6. Certificados digitais</h2>
    <ol>
        <li>Abra o cliente e vá até Certificados.</li>
        <li>Informe nome, tipo (A1/A3) e validade.</li>
        <li>Envie o arquivo A1 e informe a senha.</li>
        <li>Salve e acompanhe os alertas de vencimento.</li>
    </ol>
    <div class="card">
        <div class="panel">
            <div class="muted">Certificados</div>
            <div class="input">Nome do certificado</div>
            <div class="input">Tipo (A1/A3)</div>
            <div class="input">Validade</div>
            <div class="input">Senha</div>
        </div>
    </div>

    <h2>7. Vencimentos (criar, editar e excluir)</h2>
    <ol>
        <li>Acesse Vencimentos no menu.</li>
        <li>Para criar: clique em Novo Vencimento, preencha e salve.</li>
        <li>Para editar: clique em Editar e salve.</li>
        <li>Para excluir: clique em Excluir e confirme.</li>
    </ol>
    <div class="card">
        <div class="panel">
            <div class="muted">Vencimentos</div>
            <table>
                <tr>
                    <th>Cliente</th>
                    <th>Obrigação</th>
                    <th>Data</th>
                    <th class="actions">Ações</th>
                </tr>
                <tr>
                    <td>Empresa Alfa</td>
                    <td>DCTF Mensal</td>
                    <td>10/02/2026</td>
                    <td class="actions">Editar | Excluir</td>
                </tr>
            </table>
        </div>
    </div>

    <h2>8. Notas fiscais (criar, emitir, baixar e enviar)</h2>
    <ol>
        <li>Clique em Nova Nota.</li>
        <li>Preencha cliente, número, série, itens e destinatário.</li>
        <li>Marque Emitir automaticamente (opcional).</li>
        <li>Na lista, use Emitir, XML, PDF e Enviar.</li>
    </ol>
    <div class="card">
        <div class="panel">
            <div class="muted">Notas Fiscais</div>
            <div class="input">Cliente</div>
            <div class="input">Número / Série</div>
            <div class="input">Itens (NCM, CFOP, CST)</div>
            <div class="input">Destinatário</div>
            <table>
                <tr>
                    <th>Cliente</th>
                    <th>Nota</th>
                    <th class="actions">Ações</th>
                </tr>
                <tr>
                    <td>Empresa Alfa</td>
                    <td>NF 000123</td>
                    <td class="actions">Emitir | XML | PDF | Enviar</td>
                </tr>
            </table>
        </div>
    </div>

    <h2>9. Auditoria</h2>
    <ol>
        <li>Acesse Auditoria no menu.</li>
        <li>Veja quem fez cada ação e quando.</li>
    </ol>
    <div class="card">
        <div class="panel">
            <div class="muted">Auditoria</div>
            <table>
                <tr>
                    <th>Data</th>
                    <th>Usuário</th>
                    <th>Ação</th>
                </tr>
                <tr>
                    <td>06/02/2026 10:12</td>
                    <td>Helio</td>
                    <td>Criou cliente Empresa Alfa</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
