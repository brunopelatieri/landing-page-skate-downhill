<?php
/* Matheus Gatolini — Atleta Profissional de Skate Downhill — Landing Page v1.0 */
$canonical   = 'https://www.matheusgatoliniskate.com.br/';
$ogImage     = $canonical . 'public/images/skate_downhill_Matheus_Gatolini_og.webp';
$heroDesktop = 'public/images/skate_downhill_Matheus_Gatolini_hero.webp';
$heroMobile  = 'public/images/skate_downhill_Matheus_Gatolini_hero_mobile.webp';
$ogSite      = 'Profissional Brasileiro do Skate Downhill Matheus Gatolini';
$athleteWpp  = '5519997724787';   // Matheus Gatolini
$brunoWpp    = '5519992496598';   // Bruno Goulart

function wa_link(string $phone, string $text): string {
  return 'https://api.whatsapp.com/send/?phone=' . $phone . '&text=' . rawurlencode($text) . '&type=phone_number&app_absent=0';
}

function wpp_icon(int $size = 20, string $class = ''): string {
  $classAttr = $class !== '' ? ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"' : '';
  return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor"'
    . $classAttr . ' aria-hidden="true">'
    . '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>'
    . '</svg>';
}
function instagram_icon(int $size = 20, string $class = ''): string {
  $classAttr = $class !== '' ? ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"' : '';
  return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor"'
    . $classAttr . ' aria-hidden="true">'
    . '<path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 11-2.881.001 1.44 1.44 0 012.881-.001z"/>'
    . '</svg>';
}
function youtube_icon(int $size = 20, string $class = ''): string {
  $classAttr = $class !== '' ? ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"' : '';
  return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor"'
    . $classAttr . ' aria-hidden="true">'
    . '<path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>'
    . '</svg>';
}
function tiktok_icon(int $size = 20, string $class = ''): string {
  $classAttr = $class !== '' ? ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"' : '';
  return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor"'
    . $classAttr . ' aria-hidden="true">'
    . '<path d="M16.6 5.82s.51.5 0 0A4.278 4.278 0 0115.54 3h-3.09v12.4a2.59 2.59 0 11-2.59-2.6c.18 0 .35.02.51.05V9.79a5.4 5.4 0 00-.51-.03 5.78 5.78 0 105.78 5.78V8.16a6.95 6.95 0 004.06 1.3V6.21a4.28 4.28 0 01-3.1-.39z"/>'
    . '</svg>';
}
function github_icon(int $size = 20, string $class = ''): string {
  $classAttr = $class !== '' ? ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"' : '';
  return '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="currentColor"'
    . $classAttr . ' aria-hidden="true">'
    . '<path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.686.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12z"/>'
    . '</svg>';
}

/* ─── Trajetória ─── */
$timeline = [
  ['2016', 'Limeira', 'Primeira corrida disputada — o início de uma trajetória que não parou mais entre etapas paulistas, brasileiras e mundiais.'],
  ['2018', '5º lugar', 'Circuito Paulista Júnior — primeiro resultado de destaque em competição oficial.'],
  ['2022', '3º colocado', 'Circuito Brasileiro Amador — confirmação de que o talento vinha junto com consistência.'],
  ['2022', 'Vice-campeão', 'Campeonato Paulista Amador — disputando o topo do pódio estadual.'],
  ['2024', 'Vice-campeão', 'Campeonato Brasileiro Amador — um passo do título nacional.'],
  ['2024', 'Atleta federado', 'Passa a correr profissionalmente, representando o estado de São Paulo, com a meta de integrar a Seleção Brasileira nos jogos pré-olímpicos.'],
  ['2024', '4º lugar — Peru 🇵🇪', 'Primeira corrida internacional da carreira, na etapa sul-americana — a estreia fora do Brasil.'],
  ['2024', 'Gatolini Signature', 'Lançamento do shape assinado em parceria com a Alma Boards.'],
];

/* ─── Estilos de Downhill ─── */
$estilos = [
  ['Downhill Speed', 'Speedboard', 'Foco puro em atingir a maior velocidade possível em descidas íngremes. É o homem contra a ladeira, sem freio — só linha, postura e nervos de aço.', 'zap'],
  ['Downhill Slide', 'Controle Técnico', 'Foco em controlar a velocidade e fazer curvas através de derrapagens (slides) controladas. É onde a borracha encontra o asfalto e vira fumaça.', 'wind'],
];

/* ─── Patrocinadores premium ─── */
$patrocinadores = [
  [
    'nome' => 'Essência Urbana',
    'tag'  => 'Patrocinador Oficial',
    'desc' => 'Marca parceira oficial de Matheus Gatolini, presente em cada temporada da carreira do atleta.',
    'site' => 'https://www.e-urban019.com.br/',
    'insta'=> 'https://www.instagram.com/essenciaurbana019',
    'img'  => 'public/images/skate_downhill_Matheus_Gatolini_essenciaurbana_logo.webp',
  ],
  [
    'nome' => 'Alma Boards',
    'tag'  => 'Patrocinador Oficial',
    'desc' => 'Fabricante do shape assinado Gatolini Signature — a prancha que carrega o nome do atleta em cada etapa do circuito.',
    'site' => 'https://almaboards.com.br/',
    'insta'=> 'https://www.instagram.com/almaboards',
    'img'  => 'public/images/skate_downhill_Matheus_Gatolini_almaboards_logo.webp',
  ],
  [
    'nome' => 'Bruno Goulart',
    'tag'  => 'Apoiador Digital',
    'desc' => 'Entusiasta de esportes radicais e criador do site oficial do Matheus. AI Automation Specialist & Full Stack Developer — do MVP ao deploy em produção.',
    'img'  => 'public/images/skate_downhill_Matheus_Gatolini_brunogoulart_logo.webp',
    'logo_bg' => false,
    'links' => [
      ['href' => 'https://brunogoulart.com.br/', 'label' => 'Site', 'type' => 'globe'],
      ['href' => 'https://github.com/brunopelatieri/', 'label' => 'GitHub', 'type' => 'github'],
      ['href' => 'https://www.youtube.com/@brunopelatieri', 'label' => 'YouTube', 'type' => 'youtube'],
    ],
    'modal' => true,
  ],
];

$brunoModalHtml = '<p>Quem me acompanha no <a href="https://www.youtube.com/@brunopelatieri" target="_blank" rel="noopener noreferrer" class="text-electric underline hover:text-electric-dark">YouTube</a> e no <a href="https://www.tiktok.com/@brunopelatieri" target="_blank" rel="noopener noreferrer" class="text-electric underline hover:text-electric-dark">TikTok</a> sabe que minha paixão é pedalar, nadar e mergulhar. Mas, como entusiasta de esportes radicais, eu não podia deixar de apoiar o Skate Downhill.</p>
<p class="mt-4">Como amigo e apoiador, construí e mantenho o site oficial do <strong>Matheus Gatolini</strong>, ajudando a levar o nome de Águas de Lindoia e do Brasil para o mundo. Ele garante a alta performance no asfalto, e eu cuido para que a estrutura digital dele voe tão rápido quanto.</p>
<div class="mt-5 pt-5 border-t border-white/10">
  <p class="text-electric font-display uppercase text-sm tracking-widest mb-2">Nos Bastidores</p>
  <p class="text-sm text-gray-300 leading-relaxed"><strong class="text-chalk">Sou Bruno Goulart, AI Automation Specialist &amp; Full Stack Developer.</strong> Uno a robustez de 18+ anos de engenharia à inteligência de LLMs, automação com n8n e arquitetura full-stack — do MVP ao deploy em produção.</p>
</div>';
?>
<!DOCTYPE html>
<html lang="pt-BR" prefix="og: https://ogp.me/ns#">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- ═══════════════════════════════════════════════════
     SEO — META TAGS
     ═══════════════════════════════════════════════════ -->
<title>Matheus Gatolini | Atleta Profissional de Skate Downhill no Brasil</title>
<meta name="description"
  content="Matheus Gatolini é um dos poucos atletas federados de Skate Downhill do Brasil. Mais de 50 eventos disputados, vice-campeão brasileiro amador e em busca da Seleção Brasileira pré-olímpica. Conheça a trajetória e patrocine um talento raro.">
<meta name="keywords"
  content="skate downhill brasil, atleta skate downhill, Matheus Gatolini, downhill speedboard, downhill slide, patrocínio esportivo skate, atleta federado skate downhill, skate downhill São Paulo, patrocinador esporte radical Brasil, Águas de Lindoia skate">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta name="author" content="Matheus Gatolini">
<link rel="canonical" href="<?= $canonical ?>">

<!-- Geo tags (Águas de Lindoia, SP) -->
<meta name="geo.region"    content="BR-SP">
<meta name="geo.placename" content="Águas de Lindoia, São Paulo">
<meta name="geo.position"  content="-22.4769;-46.6325">
<meta name="ICBM"          content="-22.4769, -46.6325">

<!-- Open Graph -->
<meta property="og:locale"        content="pt_BR">
<meta property="og:type"          content="website">
<meta property="og:site_name"     content="<?= htmlspecialchars($ogSite) ?>">
<meta property="og:title"         content="Matheus Gatolini | Atleta Profissional de Skate Downhill">
<meta property="og:description"   content="Mais de 50 eventos, atleta federado desde 2024 e rumo à Seleção Brasileira pré-olímpica. Conheça a trajetória de Matheus Gatolini no asfalto.">
<meta property="og:url"           content="<?= $canonical ?>">
<meta property="og:image"         content="<?= $ogImage ?>">
<meta property="og:image:secure_url" content="<?= $ogImage ?>">
<meta property="og:image:width"   content="1200">
<meta property="og:image:height"  content="630">
<meta property="og:image:alt"     content="Matheus Gatolini, atleta profissional de Skate Downhill, em descida de asfalto">

<!-- Twitter Card -->
<meta name="twitter:card"         content="summary_large_image">
<meta name="twitter:title"        content="Matheus Gatolini | Atleta Profissional de Skate Downhill">
<meta name="twitter:description"  content="Mais de 50 eventos, atleta federado desde 2024 e rumo à Seleção Brasileira pré-olímpica.">
<meta name="twitter:image"        content="<?= $ogImage ?>">
<meta name="twitter:image:alt"    content="Matheus Gatolini, atleta profissional de Skate Downhill, em descida de asfalto">

<!-- Schema Person (atleta) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Matheus Gatolini",
  "jobTitle": "Atleta Profissional de Skate Downhill",
  "nationality": "Brasileiro",
  "url": "<?= $canonical ?>",
  "image": "<?= $ogImage ?>",
  "sameAs": [
    "https://www.instagram.com/gatolini_/",
    "https://www.youtube.com/watch?v=8c8RXA7mJRU"
  ],
  "address": {
    "@type": "PostalAddress",
    "addressLocality": "Águas de Lindoia",
    "addressRegion": "SP",
    "addressCountry": "BR"
  }
}
</script>

<!-- Preload hero — mesmas URLs do <picture> (evita aviso de recurso não usado) -->
<link rel="preload" as="image" type="image/webp"
      href="<?= $heroDesktop ?>"
      imagesrcset="<?= $heroMobile ?> 768w, <?= $heroDesktop ?> 2560w"
      imagesizes="100vw">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Rajdhani:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        fontFamily: {
          display: ['Anton','sans-serif'],
          body: ['Rajdhani','sans-serif'],
          mono: ['"Space Mono"','monospace'],
        },
        colors: {
          burn: '#E5593E', 'burn-dark': '#B24530', 'burn-light': '#EA7D68',
          caution: '#E3C94B',
          electric: '#18B9CD', 'electric-dark': '#118593',
          tidepurple: '#361D7A', 'tidepurple-light': '#7B5CE0',
          asphalt: '#0C0B10', 'asphalt-800': '#1E1A2E', 'asphalt-700': '#2A2440',
          chalk: '#F4F3F0',
        }
      }
    }
  }
</script>

<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

<style>
  *{box-sizing:border-box}
  html{overflow-x:hidden}
  body{font-family:'Rajdhani',sans-serif;background:#0C0B10;color:#F4F3F0;overflow-x:hidden}
  h1,h2,h3{font-family:'Anton',sans-serif;letter-spacing:.01em;overflow-wrap:break-word;hyphens:none}
  .font-mono-num{font-family:'Space Mono',monospace}

  /* Asphalt grain texture, layered on dark sections */
  .grain::before{
    content:"";position:absolute;inset:0;pointer-events:none;opacity:.5;
    background-image:radial-gradient(rgba(255,255,255,.045) 1px, transparent 1px);
    background-size:3px 3px;
  }

  /* Hero */
  .hero-section{
    position:relative;min-height:100vh;min-height:100dvh;
    background-color:#0C0B10;
    overflow:hidden;
  }
  .hero-bg{
    position:absolute;inset:0;z-index:0;pointer-events:none;
  }
  .hero-bg img{
    width:100%;height:100%;object-fit:cover;object-position:top center;
  }
  @media(min-width:769px){
    .hero-bg img{object-position:center}
  }
  .hero-section::before{
    content:"";position:absolute;inset:0;
    background:linear-gradient(180deg, rgba(12,11,16,.55) 0%, rgba(12,11,16,.85) 78%, #0C0B10 100%);
    z-index:1;pointer-events:none;
  }
  .hero-section > *:not(.hero-bg){position:relative;z-index:2}

  /* Reveal on scroll */
  .reveal{opacity:0;transform:translateY(26px);transition:opacity .7s ease,transform .7s ease}
  .reveal.visible{opacity:1;transform:none}

  /* Top ticker */
  .ticker-text{animation:ticker 22s linear infinite}
  @keyframes ticker{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
  @media(min-width:768px){.ticker-text{animation:none}}

  /* WhatsApp pulse */
  @keyframes pulse-burn{0%,100%{box-shadow:0 0 0 0 rgba(229,89,62,.45)}70%{box-shadow:0 0 0 14px rgba(229,89,62,0)}}
  #btn-float-wpp{animation:pulse-burn 2.5s infinite}
  #btn-float-wpp.fab-hide{opacity:0;pointer-events:none}
  @media(max-width:767px){
    #btn-float-wpp.lifted{bottom:92px}
  }

  /* Live dot */
  @keyframes blink{0%,100%{opacity:1}50%{opacity:.25}}
  .live-dot{animation:blink 1.6s ease-in-out infinite}

  /* Skid-line signature — animated asphalt trail in the timeline */
  .skid-line{stroke-dasharray:3400;stroke-dashoffset:3400;transition:stroke-dashoffset 2.4s cubic-bezier(.2,.7,.2,1)}
  .skid-line.visible{stroke-dashoffset:0}

  /* Sponsor caution-tape ribbon */
  .tape-ribbon{
    background-color:#E3C94B;
    background-image:repeating-linear-gradient(45deg, rgba(12,11,16,.18) 0 14px, transparent 14px 28px);
  }

  /* Sticky CTA mobile — reserve space so it never covers footer content */
  @media(max-width:767px){
    body{padding-bottom:88px}
  }

  /* Scroll margin for anchors */
  [id]{scroll-margin-top:64px}

  .img-placeholder{
    background:linear-gradient(135deg,#1E1A2E 0%,#0C0B10 100%);
    display:flex;align-items:center;justify-content:center;
    color:#5a5a5e;font-size:.7rem;text-align:center;padding:8px;
  }

  .sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}

  /* Modal Bruno */
  #bruno-modal{display:none}
  #bruno-modal.is-open{display:flex}

  /* Footer — touch targets + safe area (notch/home indicator) */
  .footer-social-link{
    min-width:44px;min-height:44px;
    display:inline-flex;align-items:center;justify-content:center;
  }
  footer{
    padding-bottom:max(2rem, env(safe-area-inset-bottom, 0px));
  }
  @media(max-width:767px){
    footer{padding-bottom:max(6rem, calc(5.5rem + env(safe-area-inset-bottom, 0px)))}
  }
</style>
</head>

<body class="font-body">

<!-- ════════════════════════════════════════
     S0 — TICKER DE TELEMETRIA (sticky)
     ════════════════════════════════════════ -->
<a href="#apoio"
   class="sticky top-0 z-50 block bg-asphalt-800 border-b border-white/5 text-chalk
          py-2 text-center overflow-hidden hover:bg-asphalt-700 transition-colors duration-200"
   aria-label="Ir para a seção de patrocínio">
  <span class="font-mono-num text-[11px] md:text-xs tracking-wide inline-flex items-center gap-2 px-4">
    <span class="ticker-text inline-block whitespace-nowrap">
      <span class="inline-block w-1.5 h-1.5 rounded-full bg-electric live-dot mr-2"></span>
      ÁGUAS DE LINDÓIA · SP · ATLETA FEDERADO DESDE 2024 · TEMPORADA 2025 EM BUSCA DE PATROCÍNIO · CLIQUE E FALE COM A EQUIPE &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <span class="inline-block w-1.5 h-1.5 rounded-full bg-electric live-dot mr-2"></span>
      ÁGUAS DE LINDÓIA · SP · ATLETA FEDERADO DESDE 2024 · TEMPORADA 2025 EM BUSCA DE PATROCÍNIO · CLIQUE E FALE COM A EQUIPE
    </span>
  </span>
</a>

<!-- ════════════════════════════════════════
     S1 — HERO
     ════════════════════════════════════════ -->
<section class="hero-section flex flex-col" aria-label="Apresentação de Matheus Gatolini" id="topo">

  <picture class="hero-bg" aria-hidden="true">
    <source media="(max-width: 768px)" srcset="<?= $heroMobile ?>" type="image/webp">
    <img src="<?= $heroDesktop ?>" alt="" width="2560" height="1440"
         fetchpriority="high" decoding="async">
  </picture>

  <!-- Navbar mínima -->
  <div class="flex  justify-end md:justify-between px-2 py-2 relative z-10">
    <img src="public/images/skate_downhill_Matheus_Gatolini_logo.webp"
         alt="Logo Matheus Gatolini — atleta profissional de Skate Downhill"
         class="h-24 md:h-36 w-auto"
         onerror="this.style.display='none'">
    <nav class="hidden md:flex gap-8 text-sm font-semibold uppercase tracking-wide text-gray-300">
      <a href="#esporte" class="hover:text-electric transition-colors">O Esporte</a>
      <a href="#trajetoria" class="hover:text-electric transition-colors">Trajetória</a>
      <a href="#apoio" class="hover:text-electric transition-colors">Patrocínio</a>
    </nav>
    <a href="<?= wa_link($athleteWpp, 'Olá! Vi o site do Matheus Gatolini e quero conversar sobre patrocínio.') ?>"
       target="_blank" rel="noopener noreferrer"
       class="hidden md:flex gap-2  text-chalk font-display
              uppercase text-sm px-5 py-2.5 rounded-full
               transition-colors duration-200 tracking-wide">
      <?= wpp_icon(16, 'flex-shrink-0') ?>
      Falar Agora
    </a>
  </div>

  <!-- Hero content -->
  <div class="flex-1 flex items-center px-6 md:px-16 lg:px-24 pb-16 relative z-10">
    <div class="max-w-3xl mt-48 md:mt-24">

      <h1 class="font-display text-chalk uppercase leading-[0.95] mb-6"
          style="font-size:clamp(2.8rem,8vw,6rem)">
        MATHEUS<br><span class="text-electric">GATOLINI</span>
      </h1>

      <p class="text-gray-300 text-lg md:text-xl mb-8 max-w-xl leading-relaxed">
        Um dos poucos atletas federados de Skate Downhill do Brasil — descendo ladeiras,
        somando títulos e disputando espaço num país que respira futebol.
        Sua marca pode ser a próxima a apostar nessa raridade.
      </p>

      <div class="flex flex-wrap gap-4">
        <a href="<?= wa_link($athleteWpp, 'Olá! Vi o site do Matheus Gatolini e quero conversar sobre patrocínio.') ?>"
           target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center gap-3 bg-burn text-chalk font-display
                  uppercase text-lg md:text-xl px-8 md:px-10 py-4 md:py-5 rounded-xl
                  shadow-[0_8px_32px_rgba(229,89,62,0.35)]
                  hover:bg-burn-dark hover:shadow-[0_8px_40px_rgba(229,89,62,0.55)]
                  transition-all duration-200 tracking-wide">
          <?= wpp_icon(24, 'flex-shrink-0') ?>
          Quero Patrocinar
        </a>
        <a href="#trajetoria"
           class="inline-flex items-center gap-2 border border-white/25 text-chalk font-display
                  uppercase text-lg px-8 py-4 md:py-5 rounded-xl
                  hover:border-electric hover:text-electric transition-all duration-200 tracking-wide">
          Ver Trajetória
        </a>
      </div>

      <!-- Telemetria — números reais -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-12 max-w-xl">
        <?php
        $hero_stats = [
          ['2016','Primeiro Campeonato'],
          ['+50','Eventos Disputados'],
          ['2024','Atleta Federado BR'],
          ['4º · PERU','1ª Corrida Internacional'],
        ];
        foreach($hero_stats as $hs): ?>
        <div class="border-l-2 border-electric/60 pl-3">
          <p class="font-mono-num text-chalk font-bold text-sm md:text-base leading-none"><?= $hs[0] ?></p>
          <p class="text-gray-400 text-[11px] uppercase tracking-wide mt-1"><?= $hs[1] ?></p>
        </div>
        <?php endforeach; ?>
      </div>

    </div>
  </div>

  <div class="flex justify-center pb-8 animate-bounce relative z-10">
    <span data-lucide="chevrons-down" class="w-6 h-6 text-electric/70"></span>
  </div>
</section>

<!-- ════════════════════════════════════════
     S2 — O ESPORTE
     ════════════════════════════════════════ -->
<section class="bg-asphalt py-20 md:py-28 relative overflow-hidden grain" id="esporte" aria-label="O esporte do Skate Downhill">
  <div class="max-w-5xl mx-auto px-6 relative">

    <div class="mb-14 reveal">
      <p class="text-electric font-display uppercase tracking-widest text-sm mb-2">O Esporte</p>
      <h2 class="font-display uppercase text-chalk leading-tight" style="font-size:clamp(2rem,5vw,3.4rem)">
        DUAS FORMAS DE<br class="md:hidden"> DOMINAR O ASFALTO
      </h2>
      <p class="text-gray-400 mt-4 text-lg max-w-2xl">
        O Skate Downhill praticado no asfalto se divide em duas disciplinas — e Matheus Gatolini
        compete nas duas frentes.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
      <?php foreach($estilos as $e): [$nome,$sub,$desc,$icon] = $e; ?>
      <div class="reveal bg-asphalt-800 border border-white/5 rounded-2xl p-8 hover:border-electric/40 transition-colors duration-300">
        <div class="w-12 h-12 rounded-full bg-electric/15 flex items-center justify-center mb-5">
          <span data-lucide="<?= $icon ?>" class="w-6 h-6 text-electric"></span>
        </div>
        <h3 class="font-display uppercase text-chalk text-2xl mb-1"><?= $nome ?></h3>
        <p class="text-electric text-xs font-bold uppercase tracking-widest mb-4"><?= $sub ?></p>
        <p class="text-gray-400 leading-relaxed"><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════
     S3 — POR QUE PATROCINAR (escassez)
     ════════════════════════════════════════ -->
<section class="bg-asphalt-800 py-20 md:py-28" aria-label="Por que patrocinar Matheus Gatolini" id="raridade">
  <div class="max-w-5xl mx-auto px-6">

    <div class="mb-12 reveal">
      <p class="text-electric font-display uppercase tracking-widest text-sm mb-2">Por Que Patrocinar</p>
      <h2 class="font-display uppercase text-chalk leading-tight" style="font-size:clamp(2rem,5vw,3.4rem)">
        NO PAÍS DO FUTEBOL,<br>ELE CORRE SOZINHO
      </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-12">
      <div class="lg:col-span-2 reveal">
        <p class="text-gray-300 text-lg leading-relaxed mb-5">
          O Brasil é, antes de tudo, o país do futebol. Investimento, patrocínio e atenção esportiva
          se concentram quase inteiramente em um único esporte — e isso faz da nova geração de atletas
          de esportes radicais uma raridade real, não uma figura de marketing.
        </p>
        <p class="text-gray-300 text-lg leading-relaxed mb-5">
          Matheus Gatolini é um dos poucos atletas <strong class="text-chalk">federados</strong> de
          Skate Downhill do país, correndo profissionalmente pelo estado de São Paulo desde 2024 com um
          objetivo claro: entrar na Seleção Brasileira para os jogos pré-olímpicos. Em 2024 ele também
          deu o primeiro passo fora do Brasil, disputando sua primeira etapa internacional no Peru, e
          lançou seu próprio shape assinado em parceria com a Alma Boards.
        </p>
        <p class="text-gray-300 text-lg leading-relaxed">
          Para uma marca, isso significa uma coisa simples: chegar primeiro a uma categoria que o
          mercado brasileiro ainda não saturou — associando-se a um atleta com trajetória comprovada,
          antes que o resto do mercado perceba o tamanho da oportunidade.
        </p>
      </div>

      <div class="reveal bg-asphalt rounded-2xl border border-white/5 p-7">
        <p class="text-electric font-display uppercase text-sm tracking-widest mb-5">Performance Não É Acaso</p>
        <ul class="space-y-5">
          <?php
          $pilares = [
            ['dumbbell','Fortalecimento','Preparo físico direcionado para resistir ao impacto e à exigência de cada descida.'],
            ['scale','Equilíbrio','Controle corporal fino, essencial para manter a linha em alta velocidade.'],
            ['move','Coordenação','Resposta rápida entre leitura da pista e movimento do corpo — décimos que decidem uma corrida.'],
          ];
          foreach($pilares as $p): [$icon,$t,$d] = $p; ?>
          <li class="flex gap-3">
            <span data-lucide="<?= $icon ?>" class="w-5 h-5 text-electric flex-shrink-0 mt-0.5"></span>
            <div>
              <p class="text-chalk font-semibold text-sm"><?= $t ?></p>
              <p class="text-gray-400 text-sm leading-snug mt-0.5"><?= $d ?></p>
            </div>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════
     S4 — TRAJETÓRIA (linha de asfalto)
     ════════════════════════════════════════ -->
<section class="bg-asphalt py-20 md:py-28 relative" id="trajetoria" aria-label="Trajetória de Matheus Gatolini">
  <div class="max-w-3xl mx-auto px-6">

    <div class="mb-14 reveal text-center">
      <p class="text-electric font-display uppercase tracking-widest text-sm mb-2">Trajetória</p>
      <h2 class="font-display uppercase text-chalk leading-tight" style="font-size:clamp(2rem,5vw,3.4rem)">
        DA PRIMEIRA DESCIDA<br>À SELEÇÃO BRASILEIRA
      </h2>
      <p class="text-gray-400 mt-4 text-lg">Limeira, 2016. O começo de uma trajetória que já soma mais de 50 etapas em todo o Brasil.</p>
    </div>

    <div class="relative">
      <!-- Linha de asfalto animada -->
      <svg class="absolute left-[7px] top-0 h-full w-10 pointer-events-none" viewBox="0 0 40 1680" preserveAspectRatio="none" aria-hidden="true">
        <path id="skidPath" class="skid-line" d="M20,0 C40,40 0,80 20,120 C40,160 0,200 20,240 C40,280 0,320 20,360 C40,400 0,440 20,480 C40,520 0,560 20,600 C40,640 0,680 20,720 C40,760 0,800 20,840 C40,880 0,920 20,960 C40,1000 0,1040 20,1080 C40,1120 0,1160 20,1200 C40,1240 0,1280 20,1320 C40,1360 0,1400 20,1440 C40,1480 0,1520 20,1560 C40,1600 0,1640 20,1680"
              fill="none" stroke="#18B9CD" stroke-width="3" stroke-linecap="round"/>
      </svg>

      <ol class="space-y-9 relative">
        <?php foreach($timeline as $i => $t): [$ano,$titulo,$desc] = $t; $isProduto = ($titulo === 'Gatolini Signature'); ?>
        <li class="reveal flex gap-6 pl-1">
          <div class="flex-shrink-0 w-8 h-8 rounded-full <?= $isProduto ? 'bg-caution' : 'bg-electric' ?> flex items-center justify-center mt-1 ring-4 ring-asphalt">
            <span class="w-2 h-2 rounded-full bg-asphalt"></span>
          </div>
          <div>
            <p class="font-mono-num <?= $isProduto ? 'text-caution' : 'text-electric' ?> text-sm font-bold"><?= $ano ?><?= $isProduto ? ' · LANÇAMENTO' : '' ?></p>
            <h3 class="font-display uppercase text-chalk text-xl md:text-2xl mt-0.5"><?= $titulo ?></h3>
            <p class="text-gray-400 mt-1 leading-relaxed"><?= $desc ?></p>
          </div>
        </li>
        <?php endforeach; ?>
      </ol>
    </div>

    <div class="reveal text-center mt-16 border-t border-white/10 pt-10">
      <p class="font-mono-num text-electric font-bold" style="font-size:clamp(2.4rem,6vw,3.8rem)">+50</p>
      <p class="text-gray-400 uppercase tracking-widest text-sm mt-1">eventos disputados em todo o Brasil — e contando.</p>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════
     S5 — PATROCINADORES
     ════════════════════════════════════════ -->
<section class="bg-asphalt-800 py-20 md:py-28" id="apoio" aria-label="Patrocinadores oficiais">
  <div class="max-w-5xl mx-auto px-6">

    <div class="mb-12 reveal text-center">
      <p class="text-electric font-display uppercase tracking-widest text-sm mb-2">Apoio Oficial</p>
      <h2 class="font-display uppercase text-chalk leading-tight" style="font-size:clamp(2rem,5vw,3.4rem)">
        PATROCINADORES QUE<br>JÁ ENTENDERAM A LARGADA
      </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
      <?php foreach($patrocinadores as $p): ?>
      <div class="reveal bg-asphalt rounded-2xl border border-white/5 overflow-hidden hover:border-tidepurple-light/50 transition-colors duration-300">
        <div class="tape-ribbon py-1.5 px-5">
          <p class="text-asphalt text-[11px] font-bold uppercase tracking-widest" style="text-shadow:0 1px 0 rgba(255,255,255,.25)"><?= $p['tag'] ?></p>
        </div>
        <div class="p-7 flex flex-col gap-4 h-full">
          <div class="flex items-center min-h-[3.5rem]">
            <?php if (!empty($p['img'])): ?>
            <div class="<?= !empty($p['logo_bg']) ? 'bg-chalk rounded-xl px-4 py-2 inline-flex items-center' : 'inline-flex items-center' ?>">
              <img src="<?= $p['img'] ?>" alt="Logo <?= htmlspecialchars($p['nome']) ?> — apoio a Matheus Gatolini"
                   class="w-auto object-contain block"
                   loading="lazy"
                   onerror="this.outerHTML='<p class=&quot;font-display uppercase text-chalk text-2xl&quot;><?= htmlspecialchars($p['nome']) ?></p>'">
            </div>
            <?php else: ?>
            <p class="font-display uppercase text-chalk text-2xl"><?= htmlspecialchars($p['nome']) ?></p>
            <?php endif; ?>
          </div>
          <p class="text-gray-400 leading-relaxed text-sm flex-1"><?= $p['desc'] ?></p>
          <div class="flex flex-wrap gap-4 mt-1 -ml-1">
            <?php if (!empty($p['links'])): ?>
              <?php foreach ($p['links'] as $link): ?>
              <a href="<?= $link['href'] ?>" target="_blank" rel="noopener noreferrer"
                 class="text-sm font-semibold text-chalk hover:text-tidepurple-light transition-colors inline-flex items-center gap-1.5 py-2.5 px-1">
                <?php if ($link['type'] === 'globe'): ?>
                <span data-lucide="globe" class="w-4 h-4"></span>
                <?php elseif ($link['type'] === 'github'): ?>
                <?= github_icon(16) ?>
                <?php elseif ($link['type'] === 'youtube'): ?>
                <?= youtube_icon(16) ?>
                <?php endif; ?>
                <?= htmlspecialchars($link['label']) ?>
              </a>
              <?php endforeach; ?>
              <?php if (!empty($p['modal'])): ?>
              <button type="button"
                      class="bruno-open-card text-sm font-semibold text-electric hover:text-electric-dark transition-colors inline-flex items-center gap-1.5 py-2.5 px-1">
                <span data-lucide="zap" class="w-4 h-4"></span>
                Saiba Mais
              </button>
              <?php endif; ?>
            <?php else: ?>
            <a href="<?= $p['site'] ?>" target="_blank" rel="noopener noreferrer"
               class="text-sm font-semibold text-chalk hover:text-tidepurple-light transition-colors inline-flex items-center gap-1.5 py-2.5 px-1">
              <span data-lucide="globe" class="w-4 h-4"></span> Site
            </a>
            <a href="<?= $p['insta'] ?>" target="_blank" rel="noopener noreferrer"
               class="text-sm font-semibold text-chalk hover:text-tidepurple-light transition-colors inline-flex items-center gap-1.5 py-2.5 px-1">
              <?= instagram_icon(16) ?> Instagram
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>

      <!-- Box 4 — Cota disponível -->
      <div class="reveal bg-asphalt rounded-2xl border border-burn/30 overflow-hidden hover:border-burn/50 transition-colors duration-300">
        <div class="tape-ribbon py-1.5 px-5">
          <p class="text-asphalt text-[11px] font-bold uppercase tracking-widest" style="text-shadow:0 1px 0 rgba(255,255,255,.25)">Cota Disponível</p>
        </div>
        <div class="p-7 flex flex-col gap-4 text-center md:text-left">
          <h3 class="font-display uppercase text-chalk text-2xl md:text-3xl">SUA MARCA PODE ESTAR AQUI</h3>
          <p class="text-gray-400 leading-relaxed text-sm flex-1">
            Cotas de patrocínio para a temporada 2025 — visibilidade em uniforme, etapas e conteúdo digital
            de um atleta federado em ascensão.
          </p>
          <div class="mt-auto text-center py-5 md:py-24">
            <a href="<?= wa_link($athleteWpp, 'Olá! Quero conversar sobre cotas de patrocínio para o Matheus Gatolini.') ?>"
               target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-3 bg-burn text-chalk font-display uppercase
                      text-sm md:text-base px-6 py-3.5 rounded-xl hover:bg-burn-dark transition-colors duration-200 tracking-wide">
              <?= wpp_icon(20, 'flex-shrink-0') ?>
              Falar Sobre Patrocínio
            </a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════
     S6 — MÍDIA
     ════════════════════════════════════════ -->
<section class="bg-asphalt py-20 md:py-28" id="midia" aria-label="Mídia e redes sociais">
  <div class="max-w-5xl mx-auto px-6">

    <div class="mb-12 reveal text-center">
      <p class="text-electric font-display uppercase tracking-widest text-sm mb-2">Acompanhe de Perto</p>
      <h2 class="font-display uppercase text-chalk leading-tight" style="font-size:clamp(2rem,5vw,3.4rem)">
        VELOCIDADE TAMBÉM<br>SE VÊ DE PERTO
      </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
      <div class="reveal lg:col-span-2 rounded-2xl overflow-hidden border border-white/5 aspect-video bg-asphalt-800">
        <iframe class="w-full h-full" src="https://www.youtube.com/embed/8c8RXA7mJRU"
                title="Matheus Gatolini — Skate Downhill" loading="lazy"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen></iframe>
      </div>

      <div class="reveal flex flex-col gap-4">
        <a href="https://www.instagram.com/gatolini_/" target="_blank" rel="noopener noreferrer"
           class="flex-1 bg-asphalt-800 rounded-2xl border border-white/5 p-6 flex flex-col justify-center
                  hover:border-electric/40 transition-colors duration-300">
          <span class="text-electric mb-2"><?= instagram_icon(28) ?></span>
          <p class="text-chalk font-semibold">@gatolini_</p>
          <p class="text-gray-400 text-sm mt-1">Bastidores, treinos e etapas direto do asfalto.</p>
        </a>
        <div class="bg-asphalt-800 rounded-2xl border border-white/5 p-6">
          <p class="text-gray-400 text-sm">
            Reconhecido pela comunidade competitiva do skate nacional —
            <a href="https://www.instagram.com/cbskskate/" target="_blank" rel="noopener noreferrer" class="text-electric hover:text-electric-dark py-2.5 inline-block">@cbskskate</a>.
          </p>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ════════════════════════════════════════
     S7 — CONTATO FINAL
     ════════════════════════════════════════ -->
<section class="bg-burn py-16 md:py-20" aria-label="Fale com a equipe de Matheus Gatolini" id="contato">
  <div class="max-w-4xl mx-auto px-6 text-center reveal">
    <h2 class="font-display uppercase text-asphalt leading-tight mb-4" style="font-size:clamp(2rem,5vw,3.2rem)">
      ESCASSEZ TEM DATA DE VALIDADE
    </h2>
    <p class="text-asphalt/80 text-lg max-w-xl mx-auto mb-8">
      Cada temporada sem patrocinador é uma temporada que a concorrência pode aproveitar para chegar primeiro.
      Fale agora com a equipe de Matheus Gatolini.
    </p>
    <a href="<?= wa_link($athleteWpp, 'Olá! Vi o site do Matheus Gatolini e quero conversar sobre patrocínio.') ?>"
       target="_blank" rel="noopener noreferrer"
       class="inline-flex items-center gap-3 bg-asphalt text-chalk font-display uppercase
              text-lg md:text-xl px-10 py-5 rounded-xl shadow-[0_8px_32px_rgba(0,0,0,0.3)]
              hover:bg-asphalt-800 transition-all duration-200 tracking-wide">
      <?= wpp_icon(24, 'flex-shrink-0') ?>
      Falar no WhatsApp
    </a>
  </div>
</section>

<!-- ════════════════════════════════════════
     FOOTER
     ════════════════════════════════════════ -->
<footer class="bg-asphalt-800 border-t border-white/5 py-8 sm:py-10 lg:py-12" aria-label="Rodapé">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex flex-col items-center gap-6 text-center">

    <a href="#topo" class="inline-flex justify-center" aria-label="Voltar ao topo — Matheus Gatolini">
      <img src="public/images/skate_downhill_Matheus_Gatolini_logo.webp"
           alt="Logo Matheus Gatolini — atleta profissional de Skate Downhill"
           class="w-auto max-w-[min(280px,80vw)] object-contain mx-auto"
           onerror="this.style.display='none'">
    </a>

    <nav class="flex items-center justify-center gap-2" aria-label="Redes sociais de Matheus Gatolini">
      <a href="https://www.instagram.com/gatolini_/" target="_blank" rel="noopener noreferrer"
         aria-label="Instagram de Matheus Gatolini"
         class="footer-social-link text-gray-400 hover:text-electric transition-colors rounded-lg">
        <?= instagram_icon(22) ?>
      </a>
      <a href="https://www.youtube.com/watch?v=8c8RXA7mJRU" target="_blank" rel="noopener noreferrer"
         aria-label="YouTube de Matheus Gatolini"
         class="footer-social-link text-gray-400 hover:text-electric transition-colors rounded-lg">
        <?= youtube_icon(22) ?>
      </a>
      <a href="<?= wa_link($athleteWpp, 'Olá! Vi o site do Matheus Gatolini e quero conversar.') ?>"
         target="_blank" rel="noopener noreferrer"
         aria-label="WhatsApp de Matheus Gatolini"
         class="footer-social-link text-gray-400 hover:text-burn transition-colors rounded-lg">
        <?= wpp_icon(22) ?>
      </a>
    </nav>

    <p class="text-gray-500 text-[11px] sm:text-xs leading-relaxed w-full border-t border-white/5 pt-6">
      © 2025 Matheus Gatolini · Skate Downhill. Todos os direitos reservados.
    </p>

    <button type="button"
            class="bruno-open-card text-gray-500 hover:text-electric transition-colors font-medium text-[11px] sm:text-xs underline-offset-2 hover:underline py-2 px-1 leading-snug">
      Site criado e mantido por Bruno Goulart
    </button>

  </div>
</footer>

<!-- ════════════════════════════════════════
     COMPONENTES FLUTUANTES
     ════════════════════════════════════════ -->

<!-- WhatsApp flutuante -->
<a id="btn-float-wpp"
   href="<?= wa_link($athleteWpp, 'Olá! Vi o site do Matheus Gatolini e quero conversar.') ?>"
   target="_blank" rel="noopener noreferrer"
   aria-label="Falar no WhatsApp com a equipe de Matheus Gatolini"
   class="flex fixed bottom-6 right-6 z-50 items-center gap-2.5
          bg-burn hover:bg-burn-dark
          text-chalk font-display rounded-full shadow-2xl transition-all duration-200
          px-5 py-4 group" style="transition-property:bottom,opacity,background-color,box-shadow;">
  <?= wpp_icon(26, 'flex-shrink-0') ?>
  <span class="hidden sm:inline text-sm whitespace-nowrap tracking-wide">Fale Conosco</span>
</a>

<!-- Sticky CTA mobile -->
<div id="sticky-cta"
     class="fixed bottom-0 left-0 right-0 z-40 md:hidden
            bg-asphalt-800 p-3 flex gap-2.5 shadow-[0_-4px_20px_rgba(0,0,0,0.4)]
            hidden translate-y-full transition-transform duration-300">
  <a href="<?= wa_link($athleteWpp, 'Olá! Vi o site do Matheus Gatolini e quero conversar sobre patrocínio.') ?>"
     target="_blank" rel="noopener noreferrer"
     class="flex-1 flex items-center justify-center gap-2
            bg-burn text-chalk font-display uppercase
            text-sm py-3.5 rounded-xl hover:bg-burn-dark transition-colors">
    <?= wpp_icon(18, 'flex-shrink-0') ?>
    Patrocinar
  </a>
  <a href="#trajetoria"
     class="flex-1 flex items-center justify-center gap-1.5
            bg-white/10 text-chalk font-display uppercase
            text-sm py-3.5 rounded-xl hover:bg-white/15 transition-colors">
    <span data-lucide="trending-up" class="w-4 h-4"></span>
    Trajetória
  </a>
</div>

<!-- Modal Bruno Goulart -->
<div id="bruno-modal"
     class="fixed inset-0 z-50 items-center justify-center p-4"
     role="dialog" aria-modal="true" aria-labelledby="bruno-modal-title"
     style="background:rgba(0,0,0,.85);backdrop-filter:blur(4px)">
  <div class="bg-asphalt-800 rounded-2xl p-7 md:p-8 max-w-lg w-full relative
              shadow-[0_24px_80px_rgba(0,0,0,0.5)] border border-white/10 max-h-[85vh] overflow-y-auto">
    <button id="bruno-close" type="button"
            class="absolute top-2 right-2 text-gray-400 hover:text-chalk
                   text-3xl leading-none font-light transition-colors p-3"
            aria-label="Fechar">&times;</button>
    <p id="bruno-modal-title" class="font-display uppercase text-chalk text-xl md:text-2xl mb-4 pr-6">
      ⚡ Da Adrenalina ao Código
    </p>
    <div class="text-sm text-gray-300 leading-relaxed"><?= $brunoModalHtml ?></div>
    <div class="flex flex-wrap gap-4 mt-6 pt-5 border-t border-white/10 text-sm">
      <a href="https://brunogoulart.com.br/" target="_blank" rel="noopener noreferrer"
         class="text-chalk hover:text-electric transition-colors inline-flex items-center gap-1.5">
        <span data-lucide="globe" class="w-4 h-4"></span> brunogoulart.com.br
      </a>
      <a href="https://github.com/brunopelatieri/" target="_blank" rel="noopener noreferrer"
         class="text-chalk hover:text-electric transition-colors inline-flex items-center gap-1.5">
        <?= github_icon(16) ?> GitHub
      </a>
      <a href="https://www.youtube.com/@brunopelatieri" target="_blank" rel="noopener noreferrer"
         class="text-chalk hover:text-electric transition-colors inline-flex items-center gap-1.5">
        <?= youtube_icon(16) ?> YouTube
      </a>
      <a href="https://www.tiktok.com/@brunopelatieri" target="_blank" rel="noopener noreferrer"
         class="text-chalk hover:text-electric transition-colors inline-flex items-center gap-1.5">
        <?= tiktok_icon(16) ?> TikTok
      </a>
    </div>
  </div>
</div>

<!-- ════════════════════════════════════════
     JavaScript
     ════════════════════════════════════════ -->
<script src="public/js/app.js?v=2"></script>
<script>
  document.addEventListener('DOMContentLoaded',()=>{
    if(window.lucide) lucide.createIcons();
  });
</script>

</body>
</html>
