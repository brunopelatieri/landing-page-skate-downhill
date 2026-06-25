# ⚡ Matheus Gatolini — Landing Page | Skate Downhill



**Uma landing page de alta performance para um atleta profissional de Skate Downhill que disputa títulos brasileiros e internacionais.**

[🌐 Ver Site ao Vivo](https://www.matheusgatoliniskate.com.br) • [📸 Instagram](https://www.instagram.com/gatolini_/) • [▶️ YouTube](https://www.youtube.com/watch?v=8c8RXA7mJRU)

---



## 📖 Sobre o Projeto

Este é o site oficial de **Matheus Gatolini**, um dos poucos atletas **federados profissionais de Skate Downhill** do Brasil. A landing page foi desenvolvida para:

- **Apresentar a trajetória** do atleta: +50 eventos disputados desde 2016
- **Destacar a raridade**: Em um país centrado em futebol, um atleta de esporte radical é um diferencial estratégico
- **Captar patrocínio**: Cotas de visibilidade para marcas que querem estar ao lado de um talento em ascensão
- **Validar credibilidade**: Vice-campeão brasileiro amador (2024), federado desde 2024, primeira etapa internacional no Peru 🇵🇪

### 🎯 Objetivos Alcançados

✅ **Conversão de Patrocínio** — CTAs estratégicos via WhatsApp em todas as seções críticas  
✅ **SEO & Social Sharing** — Meta tags completas (OG, Twitter Card, Schema.org) com geo-tags para Águas de Lindoia  
✅ **Performance** — Imagens otimizadas em WebP, fontes carregadas eficientemente, animações GPU-aceleradas  
✅ **Responsividade** — Design mobile-first que se adapta perfeitamente em todos os dispositivos  
✅ **Acessibilidade** — ARIA labels, estrutura semântica, ícones com fallbacks  

---

## 👨‍💻 Desenvolvedor

Este projeto é mantido por **Bruno Goulart** — um entusiasta apaixonado por esportes radicais e tecnologia que se uniu ao projeto para ajudar Matheus a alcançar visibilidade e patrocínio no mercado.

### Quem é Bruno Goulart?

- **AI Automation Specialist & Full Stack Developer** com 18+ anos de engenharia
- Combina **robustez de arquitetura** com **inteligência de LLMs** e **automação com n8n**
- Criador de MVPs até deploys em produção
- **YouTube Creator**: [youtube.com/@brunopelatieri](https://www.youtube.com/@brunopelatieri) (conteúdo em ciclismo, mergulho, lifestyle)
- **GitHub**: [github.com/brunopelatieri](https://github.com/brunopelatieri)
- **Portfólio**: [brunogoulart.com.br](https://brunogoulart.com.br)

### Por que Bruno se envolveu?

Como **entusiasta de esportes radicais** (pedalar, nadar, mergulhar), Bruno reconhece em Matheus a mesma mentalidade de risco calculado e excelência. Enquanto Matheus garante performance no asfalto, Bruno cuida para que a estrutura digital dele voe tão rápido quanto.

> *"Suportar o Skate Downhill no Brasil é suportar uma categoria que o mercado ainda não saturou. Estou aqui para garantir que Matheus tenha as ferramentas digitais necessárias para competir não apenas nas pistas, mas também no mercado de patrocínios."*

---

## 🎨 Stack Técnico


| Layer          | Tecnologia                                 | Por Quê                                                 |
| -------------- | ------------------------------------------ | ------------------------------------------------------- |
| **Frontend**   | PHP 8+                                     | Renderização server-side com lógica fluida, SEO nativo  |
| **Styling**    | Tailwind CSS (CDN)                         | Design system consistente, responsividade garantida     |
| **Fonts**      | Google Fonts (Anton, Rajdhani, Space Mono) | Visual distinto e carregamento otimizado                |
| **Ícones**     | Lucide Icons (SVG)                         | Leve, escalável, customizável com CSS                   |
| **Animações**  | CSS puro + Tailwind                        | Transições smooth, scroll reveal com JavaScript vanilla |
| **Imagens**    | WebP otimizado                             | Carregamento rápido, suporte em navegadores modernos    |
| **Hospedagem** | HTTPS habilitado                           | Segurança e confiança                                   |


---

## 📱 Seções da Landing Page

### 1. **Ticker de Telemetria (Sticky)**

- Notícia em tempo real sobre status do atleta
- Link direto para contato via WhatsApp
- Visual premium com animação de scroll

### 2. **Hero Section**

- Apresentação impactante de Matheus
- CTAs duplos: "Quero Patrocinar" + "Ver Trajetória"
- Stats em tempo real: Primeiro campeonato (2016), eventos disputados (+50), status federado (2024), etapa internacional (Peru)

### 3. **O Esporte**

- Explicação das duas disciplinas de Skate Downhill
  - **Speedboard**: foco em velocidade pura
  - **Slide**: controle técnico de derrapagens
- Ícones e descrições educativas

### 4. **Por Que Patrocinar**

- Conceito de escassez: "No país do futebol, ele corre sozinho"
- Pilares de performance: Fortalecimento, Equilíbrio, Coordenação
- Value proposition para marcas

### 5. **Trajetória (Timeline Interativa)**

- Linha de asfalto animada (SVG com stroke-dasharray)
- 8 marcos principais: 2016 → 2024
- Destaque visual para lançamento do Gatolini Signature (2024)

### 6. **Patrocinadores**

- Cards oficiais para Essência Urbana e Alma Boards
- Links diretos para sites e redes sociais
- CTA para "Sua marca pode estar aqui"

### 7. **Mídia**

- Embed YouTube com vídeo oficial
- Links para Instagram (@gatolini_) e reconhecimento CBSK
- Social proof da comunidade

### 8. **Contato Final**

- Section vermelha (burn) com urgência visual
- Conceito "Escassez tem data de validade"
- CTA via WhatsApp

### 9. **Footer**

- Links sociais (Instagram, YouTube, WhatsApp)
- **Botão especial**: "Site criado e mantido por Bruno Goulart"
  - Abre modal com apresentação de Bruno
  - Links para portfólio, GitHub, YouTube, TikTok

---

## 🚀 Componentes Interativos

### **Scroll Reveal**

Elementos aparecem com fade-in + translate-Y conforme o usuário rola a página, criando uma experiência dinâmica.

```javascript
// app.js implementa IntersectionObserver para detectar visibility
```

### **Linha de Asfalto (SVG Animado)**

Uma trilha de skate que se "desenha" conforme a página carrega, simbolizando a trajetória do atleta.

### **WhatsApp Flutuante**

Botão FAB com pulsação infinita que se eleva quando o sticky CTA (mobile) fica visível.

### **Sticky CTA Mobile**

Em dispositivos menores, um CTA fixo na base oferece acesso rápido a "Patrocinar" e "Trajetória".

### **Modal Bruno Goulart**

Dialog acessível que abre ao clicar em "Site criado por Bruno Goulart" no footer. Apresenta quem é o desenvolvedor e fornece links diretos para seus canais.

---

## 📊 SEO & Meta Tags

✅ **Meta Descriptions** otimizadas com keywords de longa cauda  
✅ **Open Graph** completo (og:image 1200x630, og:locale pt_BR)  
✅ **Twitter Card** para compartilhamento em X/Twitter  
✅ **Schema.org (JSON-LD)** para rich snippets  
✅ **Geo Tags** com coordenadas de Águas de Lindoia, SP  
✅ **Canonical URL** para evitar conteúdo duplicado  
✅ **Robots meta** configurado para indexação máxima  

### Keywords Estratégicas

- skate downhill brasil
- atleta skate downhill
- Matheus Gatolini
- downhill speedboard
- patrocínio esportivo skate
- atleta federado skate downhill
- skate downhill São Paulo
- patrocinador esporte radical Brasil
- Águas de Lindoia skate

---

## 🎬 Como Usar Este Projeto

### **Estrutura de Arquivos**

```
matheusgatoliniskate/
├── index.php                           # Arquivo principal (PHP renderiza tudo)
├── public/
│   ├── images/
│   │   ├── skate_downhill_Matheus_Gatolini_hero.webp
│   │   ├── skate_downhill_Matheus_Gatolini_og.webp
│   │   ├── skate_downhill_Matheus_Gatolini_logo_v1.webp
│   │   ├── skate_downhill_Matheus_Gatolini_essenciaurbana_logo.webp
│   │   └── skate_downhill_Matheus_Gatolini_almaboards_logo.webp
│   └── js/
│       └── app.js                      # JavaScript para interatividade
└── README.md                           # Este arquivo
```

### **Para Rodar Localmente**

```bash
# PHP built-in server (desenvolvimento)
php -S localhost:8000

# Acesse no navegador
http://localhost:8000/matheusgatoliniskate/
```

### **Para Personalizar**

**WhatsApp Numbers** (linha 6-7 do index.php):

```php
$athleteWpp  = '5519997724787';   // Matheus Gatolini
$brunoWpp    = '5519992496598';   // Bruno Goulart
```

**Timeline** (linha 43-52):
Adicione novas linhas seguindo o padrão:

```php
['YYYY', 'Título', 'Descrição do marco'],
```

**Patrocinadores** (linha 61-78):

```php
[
  'nome' => 'Nome da Marca',
  'tag'  => 'Tipo de Patrocínio',
  'desc' => 'Descrição breve',
  'site' => 'https://site.com.br',
  'insta'=> 'https://instagram.com/marca',
  'img'  => 'public/images/logo.webp',
],
```

---

## 🎯 Por Que Esse Projeto Me Promove?

Este é um **case study de ponta** que demonstra:

1. **Engenharia Full Stack Real**: Desde renderização server-side (PHP) até animações GPU-aceleradas (CSS/JS)
2. **SEO Expertise**: Meta tags, schema markup, geo-targeting configurados corretamente
3. **Design Thinking**: Cada seção tem um propósito de conversão
4. **Performance**: Otimização de imagens, lazy loading, font loading strategy
5. **Acessibilidade**: ARIA labels, estrutura semântica, fallbacks implementados
6. **Entusiasmo Autêntico**: Suporte a um atleta raro demonstra paixão além do lucro

### Para Potenciais Clientes / Empregadores

> *"Se consegui construir uma landing page que capta patrocínio para um esporte radical pouco conhecido no Brasil, o que você acha que posso fazer para sua marca? Não apenas codifico — sou estrategista."*

---

## 🤝 Contribuindo

Se você gostaria de melhorar este projeto:

1. **Relatar bugs** — Abra uma issue com screenshot/descrição
2. **Sugerir features** — Propostas de novas seções ou interações
3. **Melhorar SEO** — Keywords, meta tags, schema enhancements
4. **Otimizar performance** — Dicas de carregamento ou animações

---

## 📄 Licença

Este projeto é de uso exclusivo de **Matheus Gatolini** e mantido por **Bruno Goulart**. Reprodução ou uso comercial sem consentimento é proibido.

---

## 📞 Contato

- **Matheus Gatolini** — Atleta Profissional  
WhatsApp: [+55 19 99772-4787](https://api.whatsapp.com/send/?phone=5519997724787&text=Ol%C3%A1%21%20Vi%20o%20site%20do%20Matheus%20Gatolini%20e%20quero%20conversar%20sobre%20patrocinadores.)
- **Bruno Goulart** — Desenvolvedor & Entusiasta  
🌐 [brunogoulart.com.br](https://brunogoulart.com.br)  
🐙 [github.com/brunopelatieri](https://github.com/brunopelatieri)  
▶️ [youtube.com/@brunopelatieri](https://www.youtube.com/@brunopelatieri)  
🎵 [tiktok.com/@brunopelatieri](https://www.tiktok.com/@brunopelatieri)  
WhatsApp: [+55 19 99249-6598](https://api.whatsapp.com/send/?phone=5519992496598&text=Ol%C3%A1%21%20Vi%20o%20site%20do%20Matheus%20Gatolini%20e%20estou%20interessado%20em%20conversar.)

---



**Feito com ⚡ por Bruno Goulart para Matheus Gatolini**

*"Suportar esportes radicais é suportar o futuro do Brasil."*

