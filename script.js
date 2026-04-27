// script.js - JavaScript Completo para o Portfólio

// Variável global para armazenar os dados do JSON
let siteData = {};

// ===== FUNÇÃO PARA CARREGAR DADOS DO JSON =====
async function carregarConteudoJSON() {
    try {
        const resposta = await fetch('dados/conteudo.json?t=' + Date.now());
        siteData = await resposta.json();
        
        // Preencher todas as seções com os dados
        preencherHeader();
        preencherHome();
        preencherSobre();
        preencherSkills();
        preencherProjetos();
        preencherContato();
        preencherFooter();
        
        console.log('Conteúdo carregado do JSON');
    } catch (erro) {
        console.error('Erro ao carregar JSON:', erro);
        // Se não conseguir carregar, mantém o conteúdo original do HTML
    }
}

// ===== FUNÇÕES DE PREENCHIMENTO =====
function preencherHeader() {
    if (!siteData.header) return;
    
    document.getElementById('logo-texto').textContent = siteData.header.logo_texto;
    document.getElementById('menu-inicio').textContent = siteData.header.menu.inicio;
    document.getElementById('menu-sobre').textContent = siteData.header.menu.sobre;
    document.getElementById('menu-habilidades').textContent = siteData.header.menu.habilidades;
    document.getElementById('menu-projetos').textContent = siteData.header.menu.projetos;
    document.getElementById('menu-contato').textContent = siteData.header.menu.contato;
    document.getElementById('whatsapp-texto').textContent = siteData.header.botao_whatsapp_texto;
}

function preencherHome() {
    if (!siteData.home) return;
    
    document.getElementById('home-titulo-principal').textContent = siteData.home.titulo_principal;
    document.getElementById('home-titulo-destaque').textContent = siteData.home.titulo_destaque;
    document.getElementById('home-descricao').textContent = siteData.home.descricao;
    document.getElementById('botao-ver-projetos-texto').textContent = siteData.home.botao_primario_texto;
    document.getElementById('botao-iniciar-projeto-texto').textContent = siteData.home.botao_secundario_texto;
    document.getElementById('stat-1-valor').textContent = siteData.home.stat_1_valor;
    document.getElementById('stat-1-label').textContent = siteData.home.stat_1_label;
    document.getElementById('stat-2-valor').textContent = siteData.home.stat_2_valor;
    document.getElementById('stat-2-label').textContent = siteData.home.stat_2_label;
}

function preencherSobre() {
    if (!siteData.sobre) return;
    
    document.getElementById('sobre-subtitle').textContent = siteData.sobre.subtitle;
    document.getElementById('sobre-title-destaque').textContent = siteData.sobre.title_destaque;
    
    const tituloPrincipal = document.getElementById('sobre-titulo-principal');
    if (tituloPrincipal) {
        tituloPrincipal.innerHTML = siteData.sobre.titulo_principal + ' <span class="highlight" id="sobre-titulo-destaque">' + siteData.sobre.titulo_destaque_principal + '</span>';
    }
    
    document.getElementById('sobre-paragrafo-1').innerHTML = siteData.sobre.texto_paragrafo_1;
    document.getElementById('sobre-paragrafo-2').innerHTML = siteData.sobre.texto_paragrafo_2;
    document.getElementById('sobre-paragrafo-3').innerHTML = siteData.sobre.texto_paragrafo_3;
    document.getElementById('feature-1-titulo').textContent = siteData.sobre.feature_1_titulo;
    document.getElementById('feature-1-descricao').textContent = siteData.sobre.feature_1_descricao;
    document.getElementById('feature-2-titulo').textContent = siteData.sobre.feature_2_titulo;
    document.getElementById('feature-2-descricao').textContent = siteData.sobre.feature_2_descricao;
    document.getElementById('sobre-botao-texto').textContent = siteData.sobre.botao_texto;
}

function preencherSkills() {
    if (!siteData.skills) return;
    
    document.getElementById('skills-subtitle').textContent = siteData.skills.subtitle;
    document.getElementById('skills-title-destaque').textContent = siteData.skills.title_destaque;
    document.getElementById('skills-stack-destaque').textContent = siteData.skills.titulo_stack_destaque;
    document.getElementById('skills-descricao').textContent = siteData.skills.descricao;
    
    // Atualizar tecnologias no radar
    const tecnologias = siteData.skills.tecnologias;
    if (tecnologias && tecnologias.length >= 5) {
        const skillSpans = document.querySelectorAll('.skill-point span');
        skillSpans.forEach((span, index) => {
            if (tecnologias[index]) {
                span.textContent = tecnologias[index];
            }
        });
    }
}

function preencherProjetos() {
    if (!siteData.projetos || !siteData.projetos.lista) return;
    
    document.getElementById('projetos-subtitle').textContent = siteData.projetos.subtitle;
    document.getElementById('projetos-title-destaque').textContent = siteData.projetos.title_destaque;
    document.getElementById('projetos-descricao').textContent = siteData.projetos.descricao;
    
    // Gerar os cards de projetos dinamicamente
    const projectsGrid = document.getElementById('projects-grid');
    if (!projectsGrid) return;
    
    projectsGrid.innerHTML = '';
    
    siteData.projetos.lista.forEach((projeto, index) => {
        const projectCard = document.createElement('div');
        projectCard.className = 'project-card hidden';
        projectCard.setAttribute('data-category', index % 2 === 0 ? 'frontend' : 'fullstack');
        
        projectCard.innerHTML = `
            <div class="project-image">
                <div class="project-badge">${projeto.badge}</div>
                <img src="${projeto.imagem}" alt="${projeto.titulo}">
                <div class="project-overlay">
                    <a href="${projeto.link}" target="_blank" class="project-link">
                        <i class="fas fa-external-link-alt"></i>
                    </a>
                </div>
            </div>
            <div class="project-content">
                <h3 class="project-title">${projeto.titulo}</h3>
                <p class="project-description">${projeto.descricao}</p>
                <div class="project-tech">
                    ${projeto.tecnologias.map(tech => `<span>${tech}</span>`).join('')}
                </div>
                <div class="project-status">
                    <span class="status-dot ${projeto.status_classe}"></span>
                    <span>${projeto.status}</span>
                </div>
                <div class="project-btns">
                    <a href="${projeto.link}" target="_blank" class="btn btn-small">
                        <i class="fas fa-eye"></i> Ver Site
                    </a>
                </div>
            </div>
        `;
        
        projectsGrid.appendChild(projectCard);
    });
}

function preencherContato() {
    if (!siteData.contato) return;
    
    document.getElementById('contato-subtitle').textContent = siteData.contato.subtitle;
    document.getElementById('contato-title-destaque').textContent = siteData.contato.title_destaque;
    document.getElementById('contato-descricao').textContent = siteData.contato.descricao;
    document.getElementById('whatsapp-titulo').textContent = siteData.contato.whatsapp_titulo;
    document.getElementById('whatsapp-descricao').textContent = siteData.contato.whatsapp_descricao;
    document.getElementById('whatsapp-numero').textContent = siteData.contato.whatsapp_numero;
    document.getElementById('whatsapp-link').href = siteData.contato.whatsapp_link;
    document.getElementById('email-titulo').textContent = siteData.contato.email_titulo;
    document.getElementById('email-descricao').textContent = siteData.contato.email_descricao;
    document.getElementById('email-endereco').textContent = siteData.contato.email_endereco;
    document.getElementById('email-link').href = 'mailto:' + siteData.contato.email_endereco;
}

function preencherFooter() {
    if (!siteData.footer) return;
    
    document.getElementById('footer-logo-texto').textContent = siteData.footer.logo_texto;
    document.getElementById('footer-descricao').textContent = siteData.footer.descricao;
    document.getElementById('footer-links-titulo').textContent = siteData.footer.links_rapidos_titulo;
    document.getElementById('footer-tech-titulo').textContent = siteData.footer.tecnologias_titulo;
    document.getElementById('footer-copyright').innerHTML = `&copy; ${siteData.footer.copyright}`;
}

// ===== OBSERVADOR DE INTERSEÇÃO =====
const myObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
        } else {
            entry.target.classList.remove('show');
        }
    });
}, {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
});

// ===== INICIALIZAÇÃO PRINCIPAL =====
document.addEventListener('DOMContentLoaded', async function() {
    // Primeiro, carregar os dados do JSON
    await carregarConteudoJSON();
    
    // Depois de carregar os dados, configurar o resto do site
    configurarSite();
});

function configurarSite() {
    // ===== OBSERVADOR DE INTERSEÇÃO =====
    const elements = document.querySelectorAll('.hidden, .hidden-blurless');
    elements.forEach((element) => myObserver.observe(element));

    // ===== PRELOADER =====
    const preloader = document.querySelector('.preloader');
    
    if (preloader) {
        if (document.readyState === 'complete') {
            setTimeout(() => {
                preloader.classList.add('fade-out');
                setTimeout(() => {
                    preloader.style.display = 'none';
                }, 500);
            }, 500);
        } else {
            window.addEventListener('load', () => {
                setTimeout(() => {
                    preloader.classList.add('fade-out');
                    setTimeout(() => {
                        preloader.style.display = 'none';
                    }, 500);
                }, 1000);
            });
        }
    }

    // ===== PARTICLES.JS BACKGROUND =====
    if (typeof particlesJS !== 'undefined') {
        try {
            particlesJS('particles-js', {
                particles: {
                    number: { value: 80, density: { enable: true, value_area: 800 } },
                    color: { value: "#00eaff" },
                    shape: { type: "circle" },
                    opacity: { value: 0.3, random: true },
                    size: { value: 3, random: true },
                    line_linked: {
                        enable: true,
                        distance: 150,
                        color: "#00eaff",
                        opacity: 0.1,
                        width: 1
                    },
                    move: {
                        enable: true,
                        speed: 2,
                        direction: "none",
                        random: true,
                        straight: false,
                        out_mode: "out",
                        bounce: false
                    }
                },
                interactivity: {
                    detect_on: "canvas",
                    events: {
                        onhover: { enable: true, mode: "repulse" },
                        onclick: { enable: true, mode: "push" },
                        resize: true
                    }
                },
                retina_detect: true
            });
        } catch (error) {
            console.log('Particles.js não pôde ser inicializado:', error);
        }
    }

    // ===== MOBILE MENU TOGGLE =====
    const navToggle = document.getElementById('nav-toggle');
    const navMenu = document.getElementById('nav-menu');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }
    
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (navMenu) {
                navMenu.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (navMenu && navMenu.classList.contains('active') && 
            !e.target.closest('#nav-menu') && 
            !e.target.closest('#nav-toggle')) {
            navMenu.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    });

    // ===== ACTIVE NAV LINK ON SCROLL =====
    const sections = document.querySelectorAll('section[id]');
    
    function scrollActive() {
        const scrollY = window.pageYOffset;
        
        sections.forEach(section => {
            const sectionHeight = section.offsetHeight;
            const sectionTop = section.offsetTop - 100;
            const sectionId = section.getAttribute('id');
            const navLink = document.querySelector(`.nav-link[href*="#${sectionId}"]`);
            
            if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
                navLink?.classList.add('active');
            } else {
                navLink?.classList.remove('active');
            }
        });
    }
    
    window.addEventListener('scroll', scrollActive);
    scrollActive();

    // ===== BACK TO TOP BUTTON =====
    const backToTop = document.getElementById('back-to-top');
    
    if (backToTop) {
        function toggleBackToTop() {
            if (window.scrollY > 500) {
                backToTop.classList.add('active');
            } else {
                backToTop.classList.remove('active');
            }
        }
        
        window.addEventListener('scroll', toggleBackToTop);
        
        backToTop.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        toggleBackToTop();
    }

    // ===== SMOOTH SCROLL PARA LINKS INTERNOS =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            
            if (href === '#' || href === '') return;
            
            e.preventDefault();
            
            const targetElement = document.querySelector(href);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });

    // ===== PARALLAX EFFECT =====
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const parallaxElements = document.querySelectorAll('.floating-card');
        
        parallaxElements.forEach((element, index) => {
            const speed = 0.05 * (index + 1);
            const yPos = -(scrolled * speed);
            element.style.transform = `translateY(${yPos}px)`;
        });
    });

    console.log('Site configurado com sucesso!');
}

// ===== POLYFILLS E TRATAMENTO DE ERROS =====
window.addEventListener('error', function(e) {
    console.error('Erro detectado:', e.error);
    if (e.message.includes('particlesJS')) {
        console.log('Particles.js falhou, continuando sem efeitos de partículas');
    }
});

if (!window.requestAnimationFrame) {
    window.requestAnimationFrame = function(callback) {
        return setTimeout(callback, 1000 / 60);
    };
}

if (window.NodeList && !NodeList.prototype.forEach) {
    NodeList.prototype.forEach = function(callback, thisArg) {
        var i, len = this.length;
        for (i = 0; i < len; i++) {
            callback.call(thisArg, this[i], i, this);
        }
    };
}