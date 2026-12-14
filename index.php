<?php
$ano = date("Y");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONECREW ARCHIVE | Início</title>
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
        <a href="index.php" class="active">INÍCIO</a>
        <a href="conecrew.php#historia">HISTÓRIA</a>
        <a href="conecrew.php#integrantes">DIRETORIA</a>
        <a href="conecrew.php#discos">DISCOGRAFIA</a>
        <a href="conecrew.php#galeria">GALERIA</a>
    </nav>

    <div class="mini-tv-box">
        <div class="mini-tv-screen smpte-mini">
            <span class="tv-tag">NO SIGNAL</span>
        </div>
    </div>
</header>

<main>
    <!-- HERO SECTION DA HOME NA ESTÉTICA CRT + SMPTE -->
    <section class="hero-section">
        <div class="neon-ambient-left"></div>
        <div class="neon-ambient-right"></div>

        <div class="hero-container">
            <!-- COLUNA ESQUERDA -->
            <div class="hero-text-content">
                <p class="hero-tag">CONECREW TV • TRANSMISSÃO 001 // DESDE 2006</p>
                <h1 class="hero-title">
                    <span class="title-a">CONE</span>
                    <span class="title-main">CREW.</span>
                </h1>
                <p class="hero-description">
                    Transmitindo direto do Rio de Janeiro. Rap, rua, atitude e um arquivo independente feito para celebrar a história do grupo.
                </p>

                <div class="hero-actions" style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="conecrew.php" class="crt-btn" style="background: var(--cyan); color: #000;">
                        ABRIR ARQUIVO COMPLETO ↗
                    </a>
                    <button id="toggleInterferenceBtn" class="crt-btn" type="button">
                        LIGAR INTERFERÊNCIA
                    </button>
                </div>
            </div>

            <!-- COLUNA DIREITA: MONITOR CRT RETRO + TECLADO + VHS -->
            <div class="hero-crt-setup">
                <div class="vhs-stack vhs-left">
                    <div class="vhs-tape tape-magenta"><span>RIO 2006</span></div>
                    <div class="vhs-tape tape-cyan"><span>REAL RAP</span></div>
                    <div class="vhs-tape tape-yellow"><span>ISSUE 001</span></div>
                </div>

                <div class="crt-computer">
                    <div class="crt-monitor-casing">
                        <div class="crt-grooves"></div>
                        <div class="crt-bezel">
                            <div class="crt-screen" id="homeCrtScreen">
                                <!-- Barras de Cor SMPTE -->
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

                                <!-- Foto da Crew com efeito CRT -->
                                <img src="https://images.virgula.me/2023/01/dsc07990.jpg" alt="ConeCrewDiretoria" class="crt-crew-photo">

                                <!-- Texto sobreposto na tela -->
                                <div class="crt-screen-overlay-text">
                                    <span>TRANSMITINDO DO RJ</span>
                                    <strong>RAP • RUA • ATITUDE</strong>
                                </div>

                                <div class="crt-scanlines"></div>
                                <div class="crt-glow"></div>
                            </div>
                        </div>
                        <div class="crt-brand-badge">CONECREW // TRINITRON-88</div>
                    </div>

                    <div class="crt-base-unit">
                        <div class="base-vents"></div>
                        <div class="floppy-slot">
                            <span class="led-green"></span>
                        </div>
                    </div>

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

                <div class="vhs-stack vhs-right">
                    <div class="vhs-tape tape-blue"><span>ATAQUE</span></div>
                    <div class="vhs-tape tape-red"><span>BONDE</span></div>
                    <div class="vhs-tape tape-green"><span>C.O.N.E</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAIXA DE INTRODUÇÃO -->
    <section class="smpte-intro-strip">
        <span class="strip-badge">O QUE É ISSO?</span>
        <p>
            Um arquivo de fã dedicado à <strong>ConeCrewDiretoria</strong>, feito para celebrar a música, a estética e a história do grupo.
        </p>
    </section>

    <!-- CARDS DE NAVEGAÇÃO DA HOME -->
    <section class="paper-section">
        <div class="section-heading">
            <span class="section-index">00 — EXPLORAR O SISTEMA</span>
            <h2>ACESSE OS<br><em>ARQUIVOS.</em></h2>
        </div>

        <div class="member-grid">
            <!-- Card 01 -->
            <article class="member-card">
                <div class="member-number">FILE_01 // ORIGEM</div>
                <div class="member-photo">
                    <img src="https://images.virgula.me/2023/01/dsc07990.jpg" alt="História ConeCrew">
                    <span class="photo-overlay">RIO DE JANEIRO // 2006</span>
                </div>
                <div class="member-info">
                    <h3>DA RUA PRO MUNDO.</h3>
                    <p class="home-card-desc">Conheça a caminhada que começou no Rio de Janeiro e ganhou espaço no rap nacional.</p>
                    <a href="conecrew.php#historia" class="album-open">LER A HISTÓRIA ↗</a>
                </div>
            </article>

            <!-- Card 02 -->
            <article class="member-card">
                <div class="member-number">FILE_02 // SOM NA CAIXA</div>
                <div class="member-photo smpte-card-cover">
                    <div class="cassette-badge">
                        <strong>CC</strong>
                        <span>MIXTAPE VOL. 01</span>
                    </div>
                    <span class="photo-overlay">AUDIO_ARCHIVE // MP3</span>
                </div>
                <div class="member-info">
                    <h3>DISCOGRAFIA DA DIRETORIA.</h3>
                    <p class="home-card-desc">Dos primeiros projetos underground até os lançamentos mais recentes.</p>
                    <a href="conecrew.php#discos" class="album-open">EXPLORAR DISCOS ↗</a>
                </div>
            </article>

            <!-- Card 03 -->
            <article class="member-card">
                <div class="member-number">FILE_03 // QUEM É QUEM</div>
                <div class="member-photo">
                    <img src="https://midias.correiobraziliense.com.br/_midias/jpg/2023/01/26/conecrew_01_foto_sergio_blazer-27328335.jpg" alt="Integrantes ConeCrew">
                    <span class="photo-overlay">SEIS NOMES // UMA CREW</span>
                </div>
                <div class="member-info">
                    <h3>SEIS NOMES. UMA CREW.</h3>
                    <p class="home-card-desc">Conheça os MCs e o produtor que formam a ConeCrewDiretoria.</p>
                    <a href="conecrew.php#integrantes" class="album-open">CONHECER A CREW ↗</a>
                </div>
            </article>
        </div>
    </section>

    <!-- CITAÇÃO FINAL -->
    <section class="dark-section quote-section">
        <span class="section-index">TRANSMISSÃO ENCERRADA // ISSUE Nº 001</span>
        <blockquote class="retro-quote">
            “O RAP É MEMÓRIA.<br>
            <em>A RUA NÃO ESQUECE.”</em>
        </blockquote>
    </section>
</main>

<footer class="site-footer">
    <a class="footer-logo" href="index.php">CONECREW®</a>
    <p>ARQUIVO DE FÃ • NÃO OFICIAL • <?= $ano ?></p>
    <a href="conecrew.php">ABRIR ARQUIVO ↗</a>
</footer>

<script>
const btnInterference = document.getElementById('toggleInterferenceBtn');
const homeScreen = document.getElementById('homeCrtScreen');

if (btnInterference && homeScreen) {
    btnInterference.addEventListener('click', () => {
        const active = homeScreen.classList.toggle('show-smpte-only');
        btnInterference.textContent = active ? 'DESLIGAR INTERFERÊNCIA' : 'LIGAR INTERFERÊNCIA';
    });
}
</script>

</body>
</html>