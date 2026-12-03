@php
    $name = "Yago Brito";
    $email = "yc.brito10@gmail.com";
    $github = "https://github.com/yagonis";
    $linkedin = "linkedin.com/in/yagobrito";

    $projects = [
        [
            'title' => 'Projeto de Gerenciamento de Estoques',
            'description' => 'Uma ideia de sistema para registrar solicitações, acompanhar o atendimento e organizar prioridades em um só lugar.',
            'type' => 'chamados',
            'label' => 'Chamados',
            'preview' => [
                ['id' => '#024', 'subject' => 'Acesso ao sistema', 'status' => 'Em atendimento', 'tone' => 'progress'],
                ['id' => '#025', 'subject' => 'Atualização cadastral', 'status' => 'Aberto', 'tone' => 'open'],
                ['id' => '#023', 'subject' => 'Dúvida sobre o portal', 'status' => 'Resolvido', 'tone' => 'resolved'],
            ],
            'tags' => ['Laravel', 'Blade', 'SQLite'],
            'image' => null,
            'image_alt' => null,
            'url' => null,
        ],
        [
            'title' => 'Painel de atividades',
            'description' => 'Uma ideia de painel para visualizar o andamento das tarefas e identificar rapidamente o que precisa de atenção.',
            'type' => 'painel',
            'label' => 'Atividades da semana',
            'preview' => [],
            'tags' => ['PHP', 'Tailwind CSS'],
            'image' => null,
            'image_alt' => null,
            'url' => null,
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portfólio de desenvolvimento web com apresentação, projetos em Laravel e canais de contato.">
    <title>{{ $name ? $name . ' | Portfólio' : 'Portfólio de desenvolvimento web' }}</title>
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="portfolio">
    <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

    <header class="site-header shell">
        <a class="brand" href="#inicio">
            <span class="brand-mark" aria-hidden="true">&lt;/&gt;</span>
            {{ $name ?? 'Portfólio' }}
        </a>
        <nav aria-label="Navegação principal">
            <a href="#inicio">Sobre</a>
            <a href="#projetos">Projetos</a>
            <a href="#tecnologias">Tecnologias</a>
            <a href="#contato">Contato</a>
        </nav>
    </header>

    <main id="conteudo" tabindex="-1">
        <section class="hero shell" id="inicio" aria-labelledby="titulo">
            <div class="hero-copy">
                <p class="section-label">{{ $name ? $name . ' · Analista desenvolvedor Junior ' : 'Analista desenvolvedor Junior' }}</p>
                <h1 id="titulo">Aplicações web com <em>Laravel.</em></h1>
                <p class="hero-description">Este portfólio reúne ideias de aplicações que usam PHP, Laravel e Blade para organizar informações e simplificar tarefas do dia a dia.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#projetos">Ver projetos</a>
                    <a class="button button-secondary" href="#contato">Contato</a>
                </div>
            </div>
            <div class="code-window" aria-hidden="true">
                <div class="code-header"><span class="window-dots"><i></i><i></i><i></i></span><span>routes/web.php</span></div>
                <div class="code-body">
                    <div><span class="line-number">1</span><code><span class="syntax-pink">&lt;?php</span></code></div>
                    <div><span class="line-number">2</span></div>
                    <div><span class="line-number">3</span><code><span class="syntax-pink">use</span> Illuminate\Support\Facades\Route;</code></div>
                    <div><span class="line-number">4</span></div>
                    <div><span class="line-number">5</span><code><span class="syntax-lilac">Route</span>::<span class="syntax-blue">view</span>(<span class="syntax-green">'/'</span>, <span class="syntax-green">'welcome'</span>);</code></div>
                </div>
            </div>
        </section>

        <section class="projects shell" id="projetos" aria-labelledby="titulo-projetos">
            <div class="section-heading">
                <h2 id="titulo-projetos">Projetos</h2>
            </div>
            <div class="project-grid">
                @foreach ($projects as $project)
                    <article class="project-card">
                        @if ($project['image'])
                            <div class="project-visual project-visual-image">
                                <img src="{{ asset($project['image']) }}"
                                     alt="{{ $project['image_alt'] ?: 'Captura de tela de ' . $project['title'] }}"
                                     loading="lazy" decoding="async">
                            </div>
                        @else
                            <div class="project-visual project-visual-{{ $project['type'] }}" aria-hidden="true">
                                @if ($project['type'] === 'chamados')
                                    <div class="ticket-window">
                                        <div class="ticket-toolbar">
                                            <span class="window-dots"><i></i><i></i><i></i></span>
                                        </div>
                                        <div class="ticket-workspace">
                                            <div class="ticket-sidebar">
                                                <span class="ticket-sidebar-active">Fila</span>
                                                <span class="ticket-sidebar-line"></span>
                                                <span class="ticket-sidebar-line"></span>
                                            </div>
                                            <div class="ticket-queue">
                                                <strong>{{ $project['label'] }}</strong>
                                                <ul>
                                                    @foreach ($project['preview'] as $ticket)
                                                        <li @class(['ticket-row', 'ticket-row-selected' => $loop->first])>
                                                            <span class="ticket-id">{{ $ticket['id'] }}</span>
                                                            <span class="ticket-subject">{{ $ticket['subject'] }}</span>
                                                            <span class="ticket-status ticket-status-{{ $ticket['tone'] }}">{{ $ticket['status'] }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ticket-detail">
                                        <span class="ticket-id">{{ $project['preview'][0]['id'] }}</span>
                                        <strong>Prioridade alta</strong>
                                        <span class="ticket-priority"><i></i> Acesso bloqueado</span>
                                    </div>
                                @else
                                    <div class="preview-window">
                                        <div class="preview-header"><span class="window-dots"><i></i><i></i><i></i></span></div>
                                        <div class="preview-body">
                                            <strong>{{ $project['label'] }}</strong>
                                            <div class="preview-chart"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                        <div class="project-info">
                            <h3>{{ $project['title'] }}</h3>
                            <p>{{ $project['description'] }}</p>
                            <ul class="tags" aria-label="Tecnologias sugeridas">
                                @foreach ($project['tags'] as $tag)
                                    <li>{{ $tag }}</li>
                                @endforeach
                            </ul>
                            @if ($project['url'])
                                <a class="project-link" href="{{ $project['url'] }}">Ver {{ $project['title'] }}</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="tecnologias" id="tecnologias" aria-labelledby="titulo-tecnologia">


        </section>

        <section class="contact shell" id="contato" aria-labelledby="titulo-contato">
            <div class="contact-panel">
                <div>
                    <h2 id="titulo-contato">Contato</h2>
                    @if ($email || $github || $linkedin)
                        <p>Entre em contato ou acompanhe meus projetos.</p>
                    @else
                        <p>Os canais de contato serão publicados aqui.</p>
                    @endif
                </div>
                @if ($email || $github || $linkedin)
                    <div class="contact-links">
                        @if ($email)
                            <a class="button button-primary" href="mailto:{{ $email }}">Enviar e-mail</a>
                        @endif
                        @if ($github)
                            <a class="button button-secondary" href="{{ $github }}">GitHub</a>
                        @endif
                        @if ($linkedin)
                            <a class="button button-secondary" href="{{ $linkedin }}">LinkedIn</a>
                        @endif
                    </div>
                @endif
            </div>
        </section>
    </main>

    <footer class="site-footer shell">
        <span>{{ $name ?? 'Portfólio' }}</span>
        <a href="#inicio">Voltar ao início</a>
    </footer>
</body>
</html>
