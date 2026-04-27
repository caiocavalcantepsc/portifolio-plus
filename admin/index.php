<?php
session_start();
if(!isset($_SESSION['logado'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Painel de Controle - Portfólio</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos extras para o painel completo */
        .secao {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .secao h2 {
            margin-top: 0;
            color: #667eea;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        .secao h3 {
            color: #764ba2;
            margin: 15px 0 10px 0;
        }
        .produto-item {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .btn-adicionar {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px 0;
        }
        .btn-remover {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-primary {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin-top: 20px;
        }
        .btn-primary:hover {
            background: #5a67d8;
        }
        .campo {
            margin-bottom: 15px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #333;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        textarea {
            min-height: 80px;
            resize: vertical;
        }
        .mensagem {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 12px 20px;
            border-radius: 5px;
            display: none;
            z-index: 1000;
        }
        .sucesso {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .erro {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .tecnologia-item {
            background: #e9ecef;
            padding: 5px 10px;
            border-radius: 15px;
            display: inline-block;
            margin: 5px;
        }
        .lista-tecnologias {
            margin: 10px 0;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .logout {
            text-align: right;
            margin-bottom: 20px;
        }
        .logout a {
            color: #dc3545;
            text-decoration: none;
        }
        hr {
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Painel de Controle - Portfólio</h1>
        
        <div class="logout">
            <a href="logout.php">🚪 Sair</a>
        </div>

        <form id="form-editor">
            <!-- ===== SEÇÃO HEADER ===== -->
            <div class="secao">
                <h2>📌 Cabeçalho / Menu</h2>
                
                <div class="campo">
                    <label>Logo Texto:</label>
                    <input type="text" id="header_logo_texto">
                </div>
                
                <div class="campo">
                    <label>Menu - Início:</label>
                    <input type="text" id="menu_inicio">
                </div>
                
                <div class="campo">
                    <label>Menu - Sobre:</label>
                    <input type="text" id="menu_sobre">
                </div>
                
                <div class="campo">
                    <label>Menu - Habilidades:</label>
                    <input type="text" id="menu_habilidades">
                </div>
                
                <div class="campo">
                    <label>Menu - Projetos:</label>
                    <input type="text" id="menu_projetos">
                </div>
                
                <div class="campo">
                    <label>Menu - Contato:</label>
                    <input type="text" id="menu_contato">
                </div>
                
                <div class="campo">
                    <label>Botão WhatsApp - Texto:</label>
                    <input type="text" id="botao_whatsapp_texto">
                </div>
            </div>

            <!-- ===== SEÇÃO HOME ===== -->
            <div class="secao">
                <h2>🏠 Home / Início</h2>
                
                <div class="campo">
                    <label>Título Principal (antes do destaque):</label>
                    <input type="text" id="home_titulo_principal">
                </div>
                
                <div class="campo">
                    <label>Título em Destaque:</label>
                    <input type="text" id="home_titulo_destaque">
                </div>
                
                <div class="campo">
                    <label>Descrição:</label>
                    <textarea id="home_descricao"></textarea>
                </div>
                
                <div class="campo">
                    <label>Botão "Ver Projetos":</label>
                    <input type="text" id="botao_primario_texto">
                </div>
                
                <div class="campo">
                    <label>Botão "Iniciar Projeto":</label>
                    <input type="text" id="botao_secundario_texto">
                </div>
                
                <h3>Estatísticas:</h3>
                <div class="campo">
                    <label>Stat 1 - Valor:</label>
                    <input type="text" id="stat_1_valor">
                </div>
                <div class="campo">
                    <label>Stat 1 - Label:</label>
                    <input type="text" id="stat_1_label">
                </div>
                <div class="campo">
                    <label>Stat 2 - Valor:</label>
                    <input type="text" id="stat_2_valor">
                </div>
                <div class="campo">
                    <label>Stat 2 - Label:</label>
                    <input type="text" id="stat_2_label">
                </div>
            </div>

            <!-- ===== SEÇÃO SOBRE ===== -->
            <div class="secao">
                <h2>👤 Sobre Mim</h2>
                
                <div class="campo">
                    <label>Subtítulo (Quem sou eu):</label>
                    <input type="text" id="sobre_subtitle">
                </div>
                
                <div class="campo">
                    <label>Título em Destaque "Mim":</label>
                    <input type="text" id="sobre_title_destaque">
                </div>
                
                <div class="campo">
                    <label>Título Principal (antes do destaque):</label>
                    <input type="text" id="sobre_titulo_principal">
                </div>
                
                <div class="campo">
                    <label>Título em Destaque Principal:</label>
                    <input type="text" id="sobre_titulo_destaque_principal">
                </div>
                
                <div class="campo">
                    <label>Parágrafo 1:</label>
                    <textarea id="sobre_texto_paragrafo_1"></textarea>
                </div>
                
                <div class="campo">
                    <label>Parágrafo 2:</label>
                    <textarea id="sobre_texto_paragrafo_2"></textarea>
                </div>
                
                <div class="campo">
                    <label>Parágrafo 3:</label>
                    <textarea id="sobre_texto_paragrafo_3"></textarea>
                </div>
                
                <h3>Features:</h3>
                <div class="campo">
                    <label>Feature 1 - Título:</label>
                    <input type="text" id="feature_1_titulo">
                </div>
                <div class="campo">
                    <label>Feature 1 - Descrição:</label>
                    <input type="text" id="feature_1_descricao">
                </div>
                <div class="campo">
                    <label>Feature 2 - Título:</label>
                    <input type="text" id="feature_2_titulo">
                </div>
                <div class="campo">
                    <label>Feature 2 - Descrição:</label>
                    <input type="text" id="feature_2_descricao">
                </div>
                
                <div class="campo">
                    <label>Botão "Vamos conversar":</label>
                    <input type="text" id="sobre_botao_texto">
                </div>
            </div>

            <!-- ===== SEÇÃO SKILLS ===== -->
            <div class="secao">
                <h2>⚙️ Habilidades / Skills</h2>
                
                <div class="campo">
                    <label>Subtítulo:</label>
                    <input type="text" id="skills_subtitle">
                </div>
                
                <div class="campo">
                    <label>Título em Destaque "Habilidades":</label>
                    <input type="text" id="skills_title_destaque">
                </div>
                
                <div class="campo">
                    <label>Stack Tecnológica - Destaque:</label>
                    <input type="text" id="skills_stack_destaque">
                </div>
                
                <div class="campo">
                    <label>Descrição:</label>
                    <textarea id="skills_descricao"></textarea>
                </div>
                
                <h3>Tecnologias (separar por vírgula):</h3>
                <div class="campo">
                    <label>Ex: Python/Flask, CSS/Bootstrap, HTML, JavaScript, Git/Github</label>
                    <input type="text" id="skills_tecnologias" placeholder="tecnologia1, tecnologia2, tecnologia3">
                </div>
            </div>

            <!-- ===== SEÇÃO PROJETOS ===== -->
            <div class="secao">
                <h2>📁 Projetos</h2>
                
                <div class="campo">
                    <label>Subtítulo (Meu Trabalho):</label>
                    <input type="text" id="projetos_subtitle">
                </div>
                
                <div class="campo">
                    <label>Título em Destaque "Recentes":</label>
                    <input type="text" id="projetos_title_destaque">
                </div>
                
                <div class="campo">
                    <label>Descrição:</label>
                    <textarea id="projetos_descricao"></textarea>
                </div>
                
                <h3>Lista de Projetos:</h3>
                <div id="lista-projetos"></div>
                <button type="button" class="btn-adicionar" onclick="adicionarProjeto()">+ Adicionar Projeto</button>
            </div>

            <!-- ===== SEÇÃO CONTATO ===== -->
            <div class="secao">
                <h2>📞 Contato</h2>
                
                <div class="campo">
                    <label>Subtítulo:</label>
                    <input type="text" id="contato_subtitle">
                </div>
                
                <div class="campo">
                    <label>Título em Destaque "Contato":</label>
                    <input type="text" id="contato_title_destaque">
                </div>
                
                <div class="campo">
                    <label>Descrição:</label>
                    <textarea id="contato_descricao"></textarea>
                </div>
                
                <div class="campo">
                    <label>WhatsApp - Título:</label>
                    <input type="text" id="whatsapp_titulo">
                </div>
                
                <div class="campo">
                    <label>WhatsApp - Descrição:</label>
                    <input type="text" id="whatsapp_descricao">
                </div>
                
                <div class="campo">
                    <label>WhatsApp - Número:</label>
                    <input type="text" id="whatsapp_numero">
                </div>
                
                <div class="campo">
                    <label>WhatsApp - Link:</label>
                    <input type="text" id="whatsapp_link">
                </div>
                
                <div class="campo">
                    <label>Email - Título:</label>
                    <input type="text" id="email_titulo">
                </div>
                
                <div class="campo">
                    <label>Email - Descrição:</label>
                    <input type="text" id="email_descricao">
                </div>
                
                <div class="campo">
                    <label>Email - Endereço:</label>
                    <input type="email" id="email_endereco">
                </div>
            </div>

            <!-- ===== SEÇÃO FOOTER ===== -->
            <div class="secao">
                <h2>📌 Rodapé / Footer</h2>
                
                <div class="campo">
                    <label>Logo Texto:</label>
                    <input type="text" id="footer_logo_texto">
                </div>
                
                <div class="campo">
                    <label>Descrição:</label>
                    <textarea id="footer_descricao"></textarea>
                </div>
                
                <div class="campo">
                    <label>Links Rápidos - Título:</label>
                    <input type="text" id="footer_links_titulo">
                </div>
                
                <div class="campo">
                    <label>Tecnologias - Título:</label>
                    <input type="text" id="footer_tech_titulo">
                </div>
                
                <div class="campo">
                    <label>Copyright (ex: 2025 Caio Cavalcante...):</label>
                    <input type="text" id="footer_copyright">
                </div>
            </div>

            <button type="submit" class="btn-primary">💾 SALVAR TODAS AS ALTERAÇÕES</button>
        </form>
    </div>

    <div id="mensagem" class="mensagem"></div>

    <script>
        let projetos = [];

        // ===== CARREGAR DADOS DO JSON =====
        async function carregarDados() {
            try {
                const resposta = await fetch('../dados/conteudo.json?t=' + Date.now());
                const dados = await resposta.json();
                
                // Header
                document.getElementById('header_logo_texto').value = dados.header?.logo_texto || '';
                document.getElementById('menu_inicio').value = dados.header?.menu?.inicio || '';
                document.getElementById('menu_sobre').value = dados.header?.menu?.sobre || '';
                document.getElementById('menu_habilidades').value = dados.header?.menu?.habilidades || '';
                document.getElementById('menu_projetos').value = dados.header?.menu?.projetos || '';
                document.getElementById('menu_contato').value = dados.header?.menu?.contato || '';
                document.getElementById('botao_whatsapp_texto').value = dados.header?.botao_whatsapp_texto || '';
                
                // Home
                document.getElementById('home_titulo_principal').value = dados.home?.titulo_principal || '';
                document.getElementById('home_titulo_destaque').value = dados.home?.titulo_destaque || '';
                document.getElementById('home_descricao').value = dados.home?.descricao || '';
                document.getElementById('botao_primario_texto').value = dados.home?.botao_primario_texto || '';
                document.getElementById('botao_secundario_texto').value = dados.home?.botao_secundario_texto || '';
                document.getElementById('stat_1_valor').value = dados.home?.stat_1_valor || '';
                document.getElementById('stat_1_label').value = dados.home?.stat_1_label || '';
                document.getElementById('stat_2_valor').value = dados.home?.stat_2_valor || '';
                document.getElementById('stat_2_label').value = dados.home?.stat_2_label || '';
                
                // Sobre
                document.getElementById('sobre_subtitle').value = dados.sobre?.subtitle || '';
                document.getElementById('sobre_title_destaque').value = dados.sobre?.title_destaque || '';
                document.getElementById('sobre_titulo_principal').value = dados.sobre?.titulo_principal || '';
                document.getElementById('sobre_titulo_destaque_principal').value = dados.sobre?.titulo_destaque_principal || '';
                document.getElementById('sobre_texto_paragrafo_1').value = dados.sobre?.texto_paragrafo_1?.replace(/<[^>]*>/g, '') || '';
                document.getElementById('sobre_texto_paragrafo_2').value = dados.sobre?.texto_paragrafo_2 || '';
                document.getElementById('sobre_texto_paragrafo_3').value = dados.sobre?.texto_paragrafo_3 || '';
                document.getElementById('feature_1_titulo').value = dados.sobre?.feature_1_titulo || '';
                document.getElementById('feature_1_descricao').value = dados.sobre?.feature_1_descricao || '';
                document.getElementById('feature_2_titulo').value = dados.sobre?.feature_2_titulo || '';
                document.getElementById('feature_2_descricao').value = dados.sobre?.feature_2_descricao || '';
                document.getElementById('sobre_botao_texto').value = dados.sobre?.botao_texto || '';
                
                // Skills
                document.getElementById('skills_subtitle').value = dados.skills?.subtitle || '';
                document.getElementById('skills_title_destaque').value = dados.skills?.title_destaque || '';
                document.getElementById('skills_stack_destaque').value = dados.skills?.titulo_stack_destaque || '';
                document.getElementById('skills_descricao').value = dados.skills?.descricao || '';
                document.getElementById('skills_tecnologias').value = dados.skills?.tecnologias?.join(', ') || '';
                
                // Projetos
                document.getElementById('projetos_subtitle').value = dados.projetos?.subtitle || '';
                document.getElementById('projetos_title_destaque').value = dados.projetos?.title_destaque || '';
                document.getElementById('projetos_descricao').value = dados.projetos?.descricao || '';
                projetos = dados.projetos?.lista || [];
                renderizarProjetos();
                
                // Contato
                document.getElementById('contato_subtitle').value = dados.contato?.subtitle || '';
                document.getElementById('contato_title_destaque').value = dados.contato?.title_destaque || '';
                document.getElementById('contato_descricao').value = dados.contato?.descricao || '';
                document.getElementById('whatsapp_titulo').value = dados.contato?.whatsapp_titulo || '';
                document.getElementById('whatsapp_descricao').value = dados.contato?.whatsapp_descricao || '';
                document.getElementById('whatsapp_numero').value = dados.contato?.whatsapp_numero || '';
                document.getElementById('whatsapp_link').value = dados.contato?.whatsapp_link || '';
                document.getElementById('email_titulo').value = dados.contato?.email_titulo || '';
                document.getElementById('email_descricao').value = dados.contato?.email_descricao || '';
                document.getElementById('email_endereco').value = dados.contato?.email_endereco || '';
                
                // Footer
                document.getElementById('footer_logo_texto').value = dados.footer?.logo_texto || '';
                document.getElementById('footer_descricao').value = dados.footer?.descricao || '';
                document.getElementById('footer_links_titulo').value = dados.footer?.links_rapidos_titulo || '';
                document.getElementById('footer_tech_titulo').value = dados.footer?.tecnologias_titulo || '';
                document.getElementById('footer_copyright').value = dados.footer?.copyright || '';
                
            } catch (erro) {
                console.error('Erro ao carregar dados:', erro);
                mostrarMensagem('Erro ao carregar dados', 'erro');
            }
        }

        // ===== RENDERIZAR PROJETOS =====
        function renderizarProjetos() {
            const container = document.getElementById('lista-projetos');
            container.innerHTML = '';
            
            projetos.forEach((projeto, index) => {
                const div = document.createElement('div');
                div.className = 'produto-item';
                div.innerHTML = `
                    <strong>Projeto ${index + 1}</strong><br><br>
                    <label>Badge:</label>
                    <input type="text" id="proj-badge-${index}" value="${escapeHtml(projeto.badge)}"><br><br>
                    <label>Imagem (caminho):</label>
                    <input type="text" id="proj-imagem-${index}" value="${escapeHtml(projeto.imagem)}"><br><br>
                    <label>Link do projeto:</label>
                    <input type="text" id="proj-link-${index}" value="${escapeHtml(projeto.link)}"><br><br>
                    <label>Título:</label>
                    <input type="text" id="proj-titulo-${index}" value="${escapeHtml(projeto.titulo)}"><br><br>
                    <label>Descrição:</label>
                    <textarea id="proj-desc-${index}">${escapeHtml(projeto.descricao)}</textarea><br><br>
                    <label>Tecnologias (separar por vírgula):</label>
                    <input type="text" id="proj-tech-${index}" value="${projeto.tecnologias.join(', ')}"><br><br>
                    <label>Status:</label>
                    <input type="text" id="proj-status-${index}" value="${escapeHtml(projeto.status)}"><br><br>
                    <label>Classe do status (online/developing):</label>
                    <input type="text" id="proj-status-classe-${index}" value="${escapeHtml(projeto.status_classe)}">
                    <button type="button" class="btn-remover" onclick="removerProjeto(${index})">Remover Projeto</button>
                `;
                container.appendChild(div);
            });
        }

        // ===== ADICIONAR PROJETO =====
        function adicionarProjeto() {
            projetos.push({
                badge: 'Novo Projeto',
                imagem: 'media/novo-projeto.png',
                link: 'https://exemplo.com',
                titulo: 'Título do Projeto',
                descricao: 'Descrição do projeto...',
                tecnologias: ['HTML5', 'CSS3', 'JavaScript'],
                status: 'Finalizado',
                status_classe: 'online'
            });
            renderizarProjetos();
        }

        // ===== REMOVER PROJETO =====
        function removerProjeto(index) {
            if(confirm('Tem certeza que deseja remover este projeto?')) {
                projetos.splice(index, 1);
                renderizarProjetos();
            }
        }

        // ===== COLETAR DADOS =====
        function coletarDados() {
            // Coletar projetos atualizados
            const projetosAtualizados = [];
            for(let i = 0; i < projetos.length; i++) {
                const techInput = document.getElementById(`proj-tech-${i}`);
                const tecnologias = techInput ? techInput.value.split(',').map(t => t.trim()) : [];
                
                projetosAtualizados.push({
                    badge: document.getElementById(`proj-badge-${i}`)?.value || '',
                    imagem: document.getElementById(`proj-imagem-${i}`)?.value || '',
                    link: document.getElementById(`proj-link-${i}`)?.value || '',
                    titulo: document.getElementById(`proj-titulo-${i}`)?.value || '',
                    descricao: document.getElementById(`proj-desc-${i}`)?.value || '',
                    tecnologias: tecnologias,
                    status: document.getElementById(`proj-status-${i}`)?.value || '',
                    status_classe: document.getElementById(`proj-status-classe-${i}`)?.value || ''
                });
            }
            
            // Coletar tecnologias das skills
            const skillsTecnologias = document.getElementById('skills_tecnologias').value.split(',').map(t => t.trim()).filter(t => t);
            
            return {
                header: {
                    logo_texto: document.getElementById('header_logo_texto').value,
                    menu: {
                        inicio: document.getElementById('menu_inicio').value,
                        sobre: document.getElementById('menu_sobre').value,
                        habilidades: document.getElementById('menu_habilidades').value,
                        projetos: document.getElementById('menu_projetos').value,
                        contato: document.getElementById('menu_contato').value
                    },
                    botao_whatsapp_texto: document.getElementById('botao_whatsapp_texto').value
                },
                home: {
                    titulo_principal: document.getElementById('home_titulo_principal').value,
                    titulo_destaque: document.getElementById('home_titulo_destaque').value,
                    descricao: document.getElementById('home_descricao').value,
                    botao_primario_texto: document.getElementById('botao_primario_texto').value,
                    botao_secundario_texto: document.getElementById('botao_secundario_texto').value,
                    stat_1_valor: document.getElementById('stat_1_valor').value,
                    stat_1_label: document.getElementById('stat_1_label').value,
                    stat_2_valor: document.getElementById('stat_2_valor').value,
                    stat_2_label: document.getElementById('stat_2_label').value
                },
                sobre: {
                    subtitle: document.getElementById('sobre_subtitle').value,
                    title_destaque: document.getElementById('sobre_title_destaque').value,
                    titulo_principal: document.getElementById('sobre_titulo_principal').value,
                    titulo_destaque_principal: document.getElementById('sobre_titulo_destaque_principal').value,
                    texto_paragrafo_1: document.getElementById('sobre_texto_paragrafo_1').value,
                    texto_paragrafo_2: document.getElementById('sobre_texto_paragrafo_2').value,
                    texto_paragrafo_3: document.getElementById('sobre_texto_paragrafo_3').value,
                    feature_1_titulo: document.getElementById('feature_1_titulo').value,
                    feature_1_descricao: document.getElementById('feature_1_descricao').value,
                    feature_2_titulo: document.getElementById('feature_2_titulo').value,
                    feature_2_descricao: document.getElementById('feature_2_descricao').value,
                    botao_texto: document.getElementById('sobre_botao_texto').value
                },
                skills: {
                    subtitle: document.getElementById('skills_subtitle').value,
                    title_destaque: document.getElementById('skills_title_destaque').value,
                    titulo_stack_destaque: document.getElementById('skills_stack_destaque').value,
                    descricao: document.getElementById('skills_descricao').value,
                    tecnologias: skillsTecnologias
                },
                projetos: {
                    subtitle: document.getElementById('projetos_subtitle').value,
                    title_destaque: document.getElementById('projetos_title_destaque').value,
                    descricao: document.getElementById('projetos_descricao').value,
                    lista: projetosAtualizados
                },
                contato: {
                    subtitle: document.getElementById('contato_subtitle').value,
                    title_destaque: document.getElementById('contato_title_destaque').value,
                    descricao: document.getElementById('contato_descricao').value,
                    whatsapp_titulo: document.getElementById('whatsapp_titulo').value,
                    whatsapp_descricao: document.getElementById('whatsapp_descricao').value,
                    whatsapp_numero: document.getElementById('whatsapp_numero').value,
                    whatsapp_link: document.getElementById('whatsapp_link').value,
                    email_titulo: document.getElementById('email_titulo').value,
                    email_descricao: document.getElementById('email_descricao').value,
                    email_endereco: document.getElementById('email_endereco').value
                },
                footer: {
                    logo_texto: document.getElementById('footer_logo_texto').value,
                    descricao: document.getElementById('footer_descricao').value,
                    links_rapidos_titulo: document.getElementById('footer_links_titulo').value,
                    tecnologias_titulo: document.getElementById('footer_tech_titulo').value,
                    copyright: document.getElementById('footer_copyright').value
                }
            };
        }

        // ===== SALVAR DADOS =====
        async function salvarDados(evento) {
            evento.preventDefault();
            
            const dados = coletarDados();
            
            try {
                const resposta = await fetch('salvar.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(dados)
                });
                
                const resultado = await resposta.json();
                
                if(resultado.sucesso) {
                    mostrarMensagem('✅ Conteúdo salvo com sucesso!', 'sucesso');
                } else {
                    mostrarMensagem('❌ Erro ao salvar', 'erro');
                }
            } catch(erro) {
                mostrarMensagem('❌ Erro de conexão', 'erro');
                console.error(erro);
            }
        }

        // ===== FUNÇÕES AUXILIARES =====
        function mostrarMensagem(msg, tipo) {
            const msgDiv = document.getElementById('mensagem');
            msgDiv.textContent = msg;
            msgDiv.className = `mensagem ${tipo}`;
            msgDiv.style.display = 'block';
            setTimeout(() => {
                msgDiv.style.display = 'none';
            }, 3000);
        }

        function escapeHtml(texto) {
            if (!texto) return '';
            const div = document.createElement('div');
            div.textContent = texto;
            return div.innerHTML;
        }

        // ===== INICIALIZAR =====
        document.getElementById('form-editor').addEventListener('submit', salvarDados);
        carregarDados();
    </script>
</body>
</html>