<?php
$integrantes = [
    ["Ari", "MC / VOCAL", "img/ari.jpg"],
    ["Batoré", "MC / VOCAL", "img/batoré.jpg"],
    ["Cert", "MC / VOCAL", "img/cert.jpg"],
    ["Maomé", "MC / VOCAL", "img/maomé.jpg"],
    ["Papatinho", "BEATMAKER / PRODUTOR", "img/papatinho.jpg"],
    ["Rany Money", "MC / VOCAL", "img/ranymoney.jpg"]
];

$albuns = [
    ["2007", "Ataque Lírico"],
    ["2011", "Com os Neurônios Evoluindo"],
    ["2014", "Bonde da Madrugada — Pt. 1"],
    ["2017", "Bonde da Madrugada 2"],
    ["2025", "C.O.N.E"]
];

$musicas = [
    ["01", "Chama os Mulekes", "https://www.youtube.com/results?search_query=ConeCrew+Chama+os+Mulekes"],
    ["02", "Chefe de Quadrilha", "https://www.youtube.com/results?search_query=ConeCrew+Chefe+de+Quadrilha"],
    ["03", "Rap, Cerva, Erva e Muita Larica", "https://www.youtube.com/results?search_query=ConeCrew+Rap+Cerva+Erva"],
    ["04", "Cleopatra", "https://www.youtube.com/results?search_query=ConeCrew+Cleopatra"],
    ["05", "Dadinho é o CRLH", "https://www.youtube.com/results?search_query=ConeCrew+Dadinho"],
    ["06", "Bug do Milênio", "https://www.youtube.com/results?search_query=ConeCrew+Bug+do+Milenio"]
];

$ano = date("Y");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONECREW ARCHIVE | A Diretoria</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Special+Elite&family=Oswald:wght@400;500;700&family=Space+Grotesk:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- BARRA SUPERIOR SMPTE COLOR BARS -->
<div class="smpte-ticker">
    <span>RAP NACIONAL • RIO DE JANEIRO • CULTURA DE RUA • UNDERGROUND • SIGNAL 1988</span>
</div>

<!-- CABEÇALHO -->
<header class="site-header">
    <a class="brand" href="index.php">
        CONE<span>CREW</span>
        <small>ARQUIVO NÃO OFICIAL // VHS_SYSTEM</small>
    </a>

    <nav class="main-nav">
        <a href="index.php">INÍCIO</a>
        <a href="#historia">HISTÓRIA</a>
        <a href="#integrantes" class="active">DIRETORIA</a>
        <a href="#discos">DISCOGRAFIA</a>
        <a href="#galeria">GALERIA</a>
    </nav>

    <div class="mini-tv-box">
        <div class="mini-tv-screen smpte-mini">
            <span class="tv-tag">NO SIGNAL</span>
        </div>
    </div>
</header>

<main>
    <!-- HERO SECTION: ESTÉTICA CRT + SMPTE + AMBIENTE NEON VHS -->
    <section class="hero-section">
        <div class="neon-ambient-left"></div>
        <div class="neon-ambient-right"></div>

        <div class="hero-container">
            <!-- COLUNA ESQUERDA: TEXTOS -->
            <div class="hero-text-content">
                <p class="hero-tag">CH-03 // CONECREWDIRETORIA // ARQUIVO 001</p>
                <h1 class="hero-title">
                    <span class="title-a">A</span>
                    <span class="title-main">DIRETORIA.</span>
                </h1>
                <p class="hero-description">
                    Rap carioca, identidade própria e uma história que atravessa gerações.
                </p>

                <div class="hero-actions">
                    <button id="toggleSignalBtn" class="crt-btn" type="button">
                        ALTERNAR SINAL (SMPTE / CREW)
                    </button>
                </div>
            </div>

            <!-- COLUNA DIREITA: MONITOR CRT RETRO + BASE + TECLADO + FITAS VHS -->
            <div class="hero-crt-setup">
                
                <!-- Pilha de fitas VHS esquerda (decorativo CSS) -->
                <div class="vhs-stack vhs-left">
                    <div class="vhs-tape tape-magenta"><span>RIO 2006</span></div>
                    <div class="vhs-tape tape-cyan"><span>UNDERGROUND</span></div>
                    <div class="vhs-tape tape-yellow"><span>CONE_01</span></div>
                </div>

                <!-- O MONITOR CRT COMPUTADOR VINTAGE -->
                <div class="crt-computer">
                    <!-- Carcaça superior do monitor -->
                    <div class="crt-monitor-casing">
                        <div class="crt-grooves"></div>
                        <div class="crt-bezel">
                            <div class="crt-screen" id="crtScreen">
                                <!-- Camada 1: Barras de Cor SMPTE -->
                                <div class="smpte-bars">
                                    <div class="bar b-white"></div>
                                    <div class="bar b-yellow"></div>
                                    <div class="bar b-cyan"></div>
                                    <div class="bar b-green"></div>
                                    <div class="bar b-magenta"></div>
                                    <div class="bar b-red"></div>
                                    <div class="bar b-blue"></div>
                                    <div class="smpte-bottom">
                                        <div class="sub s-blue"></div>
                                        <div class="sub s-black"></div>
                                        <div class="sub s-magenta"></div>
                                        <div class="sub s-black"></div>
                                        <div class="sub s-cyan"></div>
                                        <div class="sub s-black"></div>
                                        <div class="sub s-white"></div>
                                    </div>
                                </div>

                                <!-- Camada 2: Foto do Grupo com filtro CRT -->
                                <img src="https://images.virgula.me/2023/01/dsc07990.jpg" alt="ConeCrewDiretoria" class="crt-crew-photo">

                                <!-- Camada 3: Linhas de interferência horizontais e brilho CRT -->
                                <div class="crt-scanlines"></div>
                                <div class="crt-glow"></div>
                            </div>
                        </div>
                        <div class="crt-brand-badge">CONECREW // TRINITRON-88</div>
                    </div>

                    <!-- Base / Unidade de Disk Drive & VHS -->
                    <div class="crt-base-unit">
                        <div class="base-vents"></div>
                        <div class="floppy-slot">
                            <span class="led-green"></span>
                        </div>
                    </div>

                    <!-- Teclado Mecânico Vintage na frente -->
                    <div class="crt-keyboard">
                        <div class="key-row">
                            <span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                        </div>
                        <div class="key-row">
                            <span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span>
                        </div>
                        <div class="key-row space-row">
                            <span></span><span class="spacebar"></span><span></span>
                        </div>
                    </div>
                </div>

                <!-- Pilha de fitas VHS direita -->
                <div class="vhs-stack vhs-right">
                    <div class="vhs-tape tape-blue"><span>ATAQUE</span></div>
                    <div class="vhs-tape tape-red"><span>BONDE</span></div>
                    <div class="vhs-tape tape-green"><span>C.O.N.E</span></div>
                </div>

            </div>
        </div>
    </section>

    <!-- HISTÓRIA -->
    <section id="historia" class="paper-section">
        <div class="section-heading">
            <span class="section-index">01 — A CAMINHADA</span>
            <h2>DO UNDERGROUND<br><em>AO BRASIL.</em></h2>
        </div>

        <div class="history-layout">
            <div class="history-copy">
                <p class="dropcap">
                    A ConeCrewDiretoria é um grupo de rap formado no Rio de Janeiro em 2006. A formação conhecida reúne os MCs Ari, Batoré, Cert, Maomé e Rany Money, com Papatinho na produção musical.
                </p>
                <p>
                    A crew conquistou espaço na cena do rap nacional por meio de músicas, vídeos, apresentações e projetos independentes.
                </p>
                <p>
                    Sua trajetória está ligada à cena underground carioca e a uma geração que acompanhou o crescimento do rap pela internet, pelos CDs compartilhados e pelos shows.
                </p>
                <p>
                    Entre seus trabalhos estão Ataque Lírico, Com os Neurônios Evoluindo e Bonde da Madrugada.
                </p>
                <a class="stamp-button" href="https://www.youtube.com/@ConeCrewDiretoriaTV" target="_blank" rel="noopener noreferrer">
                    CANAL NO YOUTUBE ↗
                </a>
            </div>

            <figure class="history-photo">
                <img src="img/coneboys.jpg" alt="ConeCrewDiretoria">
                <figcaption>NA ESTRADA // MEMÓRIA DA CREW</figcaption>
            </figure>
        </div>

        <div class="timeline">
            <article><span>2006</span><p>Início da caminhada da ConeCrewDiretoria.</p></article>
            <article><span>2007</span><p>Lançamento de Ataque Lírico.</p></article>
            <article><span>2011</span><p>Com os Neurônios Evoluindo.</p></article>
            <article><span>2014</span><p>Bonde da Madrugada — Pt. 1.</p></article>
            <article><span>2017</span><p>Bonde da Madrugada 2.</p></article>
            <article><span>2025</span><p>Lançamento de C.O.N.E.</p></article>
        </div>
    </section>

    <!-- INTEGRANTES -->
    <section id="integrantes" class="dark-section members-section">
        <div class="section-heading light-heading">
            <span class="section-index">02 — QUEM FAZ PARTE</span>
            <h2>OS NOMES DA<br><em>DIRETORIA.</em></h2>
            <p class="section-intro">Conheça os integrantes que fazem parte da história da crew.</p>
        </div>

        <div class="member-grid">
            <?php foreach ($integrantes as $i => $pessoa): ?>
                <article class="member-card">
                    <div class="member-number">MEMBER_FILE_00<?= $i + 1 ?></div>
                    <div class="member-photo">
                        <img src="<?= htmlspecialchars($pessoa[2]) ?>" alt="Foto de <?= htmlspecialchars($pessoa[0]) ?>" loading="lazy" onerror="this.style.display='none'; this.parentElement.classList.add('image-error');">
                        <span class="photo-overlay">SIGNAL DETECTED // 00<?= $i + 1 ?></span>
                    </div>
                    <div class="member-info">
                        <h3><?= htmlspecialchars($pessoa[0]) ?></h3>
                        <span><?= htmlspecialchars($pessoa[1]) ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="small-note">CONECREW ARCHIVE // REGISTROS VISUAIS DOS INTEGRANTES</p>
    </section>

    <!-- DISCOGRAFIA -->
    <section id="discos" class="paper-section">
        <div class="section-heading">
            <span class="section-index">03 — ACERVO SONORO</span>
            <h2>DISCOS QUE<br><em>CONTAM HISTÓRIA.</em></h2>
        </div>

        <div class="album-grid">
            <?php foreach ($albuns as $i => $album): ?>
                <a class="album-card" href="https://www.youtube.com/results?search_query=ConeCrew+<?= urlencode($album[1]) ?>" target="_blank" rel="noopener noreferrer">
                    <div class="album-cover cover-<?= $i + 1 ?>">
                        <span class="cover-top">CONECREW DIRETORIA</span>
                        <strong><?= htmlspecialchars($album[0]) ?></strong>
                        <small>RAP / HIP-HOP</small>
                        <i>✳</i>
                    </div>
                    <span class="album-year"><?= htmlspecialchars($album[0]) ?></span>
                    <h3><?= htmlspecialchars($album[1]) ?></h3>
                    <span class="album-open">OUVIR / PESQUISAR ↗</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- MÚSICAS -->
    <section class="track-section">
        <div class="section-heading light-heading">
            <span class="section-index">04 — PLAYLIST DO ARQUIVO</span>
            <h2>APERTE O<br><em>PLAY.</em></h2>
            <p class="section-intro">Uma seleção de faixas para revisitar diferentes momentos da ConeCrewDiretoria.</p>
        </div>

        <div class="track-list">
            <?php foreach ($musicas as $musica): ?>
                <a class="track-row" href="<?= htmlspecialchars($musica[2]) ?>" target="_blank" rel="noopener noreferrer">
                    <span class="track-number"><?= htmlspecialchars($musica[0]) ?></span>
                    <strong><?= htmlspecialchars($musica[1]) ?></strong>
                    <span class="track-play">OUVIR / VER ↗</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- GALERIA -->
    <section id="galeria" class="paper-section gallery-section">
        <div class="section-heading">
            <span class="section-index">05 — MEMÓRIA VISUAL</span>
            <h2>STREET<br><em>ARCHIVE.</em></h2>
        </div>

        <div class="photo-grid">
            <figure class="photo-large">
                <img src="https://images.virgula.me/2023/01/dsc07990.jpg" alt="ConeCrewDiretoria">
                <figcaption>REUNIÃO DA CREW</figcaption>
            </figure>
            <figure>
                <img src="https://www.correiodopovo.com.br/image/contentid/policy%3A1.1243414%3A1678540920/image/image.JPG?%24p%24f%24q%24w=a05503f&f=4x3&q=0.9&w=900" alt="ConeCrewDiretoria">
                <figcaption>RETRATO // DIRETORIA</figcaption>
            </figure>
            <figure>
                <img src="https://midias.correiobraziliense.com.br/_midias/jpg/2023/01/26/conecrew_01_foto_sergio_blazer-27328335.jpg" alt="ConeCrewDiretoria">
                <figcaption>REGISTRO // CREW</figcaption>
            </figure>
            <figure>
                <img src="https://1.bp.blogspot.com/-F_5l1erOIV4/UMlB5IANTMI/AAAAAAAAC6E/tQM-hv3oCGY/s1600/cone%2Bcrew.jpg" alt="ConeCrewDiretoria">
                <figcaption>AO VIVO // RAP NACIONAL</figcaption>
            </figure>
            <figure>
                <img src="https://s2-g1.glbimg.com/EyYCNEmjZ_JVT356sOrClaTnY4U%3D/i.s3.glbimg.com/v1/AUTH_59edd422c0c84a879bd37670ae4f538a/internal_photos/bs/2023/z/i/58XrbNRGGmhravHfrfiA/cone-lyzaoliv-4202.jpg" alt="ConeCrewDiretoria">
                <figcaption>FOTO DE DIVULGAÇÃO</figcaption>
            </figure>
        </div>
    </section>
</main>

<footer class="site-footer">
    <a class="footer-logo" href="index.php">CONECREW®</a>
    <p>ARQUIVO DE FÃ • NÃO OFICIAL • <?= $ano ?></p>
    <a href="index.php">VOLTAR AO INÍCIO ↑</a>
</footer>

<script>
// Botão interativo para alternar entre o Sinal Colorido SMPTE e a Foto da Banda no Monitor CRT
const toggleBtn = document.getElementById('toggleSignalBtn');
const crtScreen = document.getElementById('crtScreen');

if (toggleBtn && crtScreen) {
    toggleBtn.addEventListener('click', () => {
        crtScreen.classList.toggle('show-smpte-only');
    });
}
</script>

</body>
</html>