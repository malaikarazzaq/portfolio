<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Malaika Razzaq | Laravel Developer</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Outfit:wght@200;300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
/* ===== ROOT VARIABLES ===== */
:root {
    --gold: #C9A96E;
    --gold-light: #E8D5B0;
    --gold-dark: #8B6914;
    --cream: #FDF6EC;
    --dark: #0A0A0F;
    --dark2: #12121A;
    --dark3: #1A1A28;
    --text: #E8E4DC;
    --text-muted: #9A9080;
    --accent: #7C5CBF;
    --accent2: #C75B9B;
}

* { margin:0; padding:0; box-sizing:border-box; }

html { scroll-behavior: smooth; }

body {
    font-family: 'Outfit', sans-serif;
    color: var(--text);
    overflow-x: hidden;
    cursor: none;

    /* ULTRA PREMIUM CINEMATIC BACKGROUND */
    background:
        radial-gradient(circle at 15% 20%, rgba(124,92,191,0.25), transparent 40%),
        radial-gradient(circle at 85% 25%, rgba(201,169,110,0.18), transparent 45%),
        radial-gradient(circle at 50% 85%, rgba(199,91,155,0.15), transparent 50%),
        radial-gradient(circle at 50% 50%, rgba(255,255,255,0.03), transparent 60%),
        linear-gradient(180deg, #05050a 0%, #07070f 40%, #030308 100%);
}

/* ===== CUSTOM CURSOR ===== */
.cursor {
    width: 12px; height: 12px;
    background: var(--gold);
    border-radius: 50%;
    position: fixed; top:0; left:0;
    pointer-events: none; z-index: 9999;
    transition: transform 0.1s;
}
.cursor-follower {
    width: 35px; height: 35px;
    border: 1.5px solid var(--gold);
    border-radius: 50%;
    position: fixed; top:0; left:0;
    pointer-events: none; z-index: 9998;
    transition: all 0.15s ease;
    opacity: 0.6;
}

/* ===== SCROLLBAR ===== */
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: var(--dark2); }
::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 2px; }

/* ===== NAVBAR ===== */
nav {
    position: fixed; top:0; width:100%; z-index:100;
    padding: 20px 60px;
    display: flex; justify-content: space-between; align-items: center;
    background: rgba(10,10,15,0.85);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(201,169,110,0.15);
    transition: all 0.3s;
}
nav.scrolled { padding: 14px 60px; background: rgba(10,10,15,0.97); }

.logo {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.8rem; font-weight: 700;
    color: var(--gold);
    letter-spacing: 2px;
    text-decoration: none;
}
.logo span { color: var(--text); font-weight: 300; }

.nav-links { display:flex; gap: 35px; list-style:none; }
.nav-links a {
    text-decoration:none; color: var(--text-muted);
    font-size: 0.85rem; letter-spacing: 2px; text-transform: uppercase;
    transition: color 0.3s; position: relative; font-weight: 500;
}
.nav-links a::after {
    content:''; position:absolute; bottom:-4px; left:0;
    width:0; height:1px; background: var(--gold);
    transition: width 0.3s;
}
.nav-links a:hover { color: var(--gold); }
.nav-links a:hover::after { width:100%; }

/* ===== HERO ===== */
#hero {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 80px 60px 60px;
    gap: 40px;
}

.hero-content {
    position: relative;
    z-index: 2;
    max-width: 700px;
}

.hero-image-side {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 2;
}

.hero-avatar-wrap {
    width: 380px;
    height: 380px;
    position: relative;
}



.hero-bg {
    position: absolute; inset:0;
    background: radial-gradient(ellipse at 20% 50%, rgba(124,92,191,0.12) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(201,169,110,0.08) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 80%, rgba(199,91,155,0.06) 0%, transparent 50%);
}

.hero-grid {
    position: absolute; inset:0; opacity:0.04;
    background-image: linear-gradient(var(--gold) 1px, transparent 1px),
                      linear-gradient(90deg, var(--gold) 1px, transparent 1px);
    background-size: 60px 60px;
}

.floating-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    pointer-events: none;
    grid-column: unset;
}
.orb1 { width:400px; height:400px; background: rgba(124,92,191,0.15); top:-100px; right:10%; animation: floatOrb 8s ease-in-out infinite; }
.orb2 { width:300px; height:300px; background: rgba(201,169,110,0.1); bottom:10%; left:5%; animation: floatOrb 10s ease-in-out infinite reverse; }
.orb3 { width:200px; height:200px; background: rgba(199,91,155,0.1); top:40%; right:30%; animation: floatOrb 6s ease-in-out infinite 2s; }

@keyframes floatOrb {
    0%,100% { transform: translateY(0) scale(1); }
    50% { transform: translateY(-30px) scale(1.05); }
}

.hero-content { position:relative; z-index:2; max-width:700px; }

.hero-badge {
    display: inline-flex; align-items:center; gap:8px;
    background: rgba(201,169,110,0.1); border: 1px solid rgba(201,169,110,0.3);
    padding: 8px 20px; border-radius:50px;
    font-size: 0.75rem; letter-spacing:3px; text-transform:uppercase;
    color: var(--gold); margin-bottom:30px;
    animation: fadeInDown 0.8s ease forwards;
}
.hero-badge::before { content:''; width:6px; height:6px; background:var(--gold); border-radius:50%; animation: pulse 2s infinite; }

@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.5;transform:scale(1.5)} }

.hero-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(3.5rem, 7vw, 6rem);
    font-weight: 700; line-height:1.05;
    color: var(--cream);
    animation: fadeInUp 0.8s ease 0.2s both;
}
.hero-name .highlight {
    background: linear-gradient(135deg, var(--gold), var(--accent2));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-title {
    font-size: 1.1rem; color: var(--text-muted);
    letter-spacing: 4px; text-transform:uppercase;
    margin: 15px 0 25px; font-weight:300;
    animation: fadeInUp 0.8s ease 0.4s both;
}

.hero-desc {
    font-size: 1.05rem; line-height:1.8;
    color: rgba(232,228,220,0.7); max-width:560px;
    animation: fadeInUp 0.8s ease 0.6s both;
}

.hero-ctas {
    display: flex; gap: 20px; margin-top: 40px; flex-wrap:wrap;
    animation: fadeInUp 0.8s ease 0.8s both;
}

.btn-primary {
    padding: 14px 36px; border-radius:50px;
    background: linear-gradient(135deg, var(--gold), var(--gold-dark));
    color: var(--dark); font-weight:600; font-size:0.9rem;
    letter-spacing:1px; text-decoration:none;
    border:none; cursor:none;
    transition: all 0.3s; box-shadow: 0 8px 30px rgba(201,169,110,0.3);
    display: inline-flex; align-items:center; gap:8px;
}
.btn-primary:hover { transform: translateY(-3px); box-shadow: 0 15px 40px rgba(201,169,110,0.4); }

.btn-outline {
    padding: 14px 36px; border-radius:50px;
    background: transparent;
    border: 1px solid rgba(201,169,110,0.5);
    color: var(--gold); font-weight:500; font-size:0.9rem;
    letter-spacing:1px; text-decoration:none; cursor:none;
    transition: all 0.3s;
    display: inline-flex; align-items:center; gap:8px;
}
.btn-outline:hover { background: rgba(201,169,110,0.1); border-color: var(--gold); transform: translateY(-3px); }

.hero-stats {
    display: flex; gap:40px; margin-top:50px;
    padding-top:40px; border-top: 1px solid rgba(201,169,110,0.15);
    animation: fadeInUp 0.8s ease 1s both;
}
.stat-num {
    font-family:'Cormorant Garamond',serif;
    font-size:2.5rem; font-weight:700; color:var(--gold); line-height:1;
}
.stat-label { font-size:0.75rem; color:var(--text-muted); letter-spacing:2px; text-transform:uppercase; margin-top:5px; }

.hero-image-side {
    position:absolute; right:5%; top:50%; transform:translateY(-50%);
    animation: fadeInRight 1s ease 0.5s both;
    display:flex; align-items:center; justify-content:center;
}
.hero-avatar-wrap {
    width:380px; height:380px; position:relative;
}

.avatar-ring {
    position:absolute; inset:-20px; border-radius:50%;
    border: 1px solid rgba(201,169,110,0.2);
    animation: spin 20s linear infinite;
}
.avatar-ring::before {
    content:''; position:absolute; top:-4px; left:50%;
    width:8px; height:8px; background:var(--gold);
    border-radius:50%; transform:translateX(-50%);
}
.avatar-ring2 {
    position:absolute; inset:-50px; border-radius:50%;
    border: 1px dashed rgba(201,169,110,0.1);
    animation: spin 30s linear infinite reverse;
}
@keyframes spin { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }

.avatar-img {
    width:100%; height:100%; border-radius:50%;
    background: linear-gradient(135deg, var(--dark3), var(--dark2));
    border: 3px solid rgba(201,169,110,0.3);
    display:flex; align-items:center; justify-content:center;
    font-size:8rem; position:relative; overflow:hidden;
}
.avatar-img::after {
    content:''; position:absolute; inset:0;
    background: linear-gradient(135deg, rgba(124,92,191,0.2), rgba(199,91,155,0.1));
}

/* ===== SECTIONS COMMON ===== */
section { padding: 100px 60px; position:relative; }

.section-label {
    font-size:0.7rem; letter-spacing:5px; text-transform:uppercase;
    color: var(--gold); margin-bottom:12px;
    display:flex; align-items:center; gap:15px;
}
.section-label::before { content:''; width:40px; height:1px; background:var(--gold); }

.section-title {
    font-family:'Cormorant Garamond',serif;
    font-size: clamp(2.2rem, 4vw, 3.5rem);
    font-weight:700; color:var(--cream); line-height:1.1; margin-bottom:20px;
}

.section-divider {
    width:60px; height:2px; margin:20px 0 50px;
    background: linear-gradient(90deg, var(--gold), transparent);
}

/* ===== EXPERIENCE ===== */
#experience { background: var(--dark2); }

.exp-grid { display:grid; grid-template-columns:1fr 1fr; gap:30px; margin-top:50px; }

.exp-card {
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(201,169,110,0.1);
    border-radius:20px; padding:35px;
    position:relative; overflow:hidden;
    transition: all 0.4s; cursor:none;
}
.exp-card::before {
    content:''; position:absolute; top:0; left:0;
    width:100%; height:2px;
    background: linear-gradient(90deg, var(--gold), var(--accent));
    transform:scaleX(0); transform-origin:left;
    transition: transform 0.4s;
}
.exp-card:hover { border-color:rgba(201,169,110,0.3); transform:translateY(-5px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
.exp-card:hover::before { transform:scaleX(1); }

.exp-period {
    font-size:0.72rem; letter-spacing:3px; text-transform:uppercase;
    color:var(--gold); margin-bottom:12px;
    background:rgba(201,169,110,0.1); display:inline-block;
    padding:4px 14px; border-radius:50px;
}
.exp-role { font-family:'Cormorant Garamond',serif; font-size:1.5rem; font-weight:600; color:var(--cream); margin-bottom:5px; }
.exp-company { color:var(--text-muted); font-size:0.9rem; margin-bottom:15px; }
.exp-desc { color:rgba(232,228,220,0.6); line-height:1.7; font-size:0.92rem; }

.exp-icon {
    position:absolute; bottom:25px; right:25px;
    font-size:3rem; opacity:0.05; color:var(--gold);
}

/* ===== SKILLS ===== */
/* ===== SKILLS SECTION ===== */

#skills {
    background: var(--dark);
}

/* CATEGORY BUTTONS */

.skills-categories {
    display:flex;
    gap:15px;
    margin-bottom:40px;
    flex-wrap:wrap;
}

.cat-btn {
    padding:8px 22px;
    border-radius:50px;
    background:transparent;
    border:1px solid rgba(201,169,110,0.2);
    color:var(--text-muted);
    font-size:0.8rem;
    letter-spacing:2px;
    text-transform:uppercase;
    cursor:none;
    transition:all 0.3s;
    font-family:'Outfit',sans-serif;
}

.cat-btn.active,
.cat-btn:hover {
    background:rgba(201,169,110,0.1);
    border-color:var(--gold);
    color:var(--gold);
}

/* GRAPH SKILLS */

.skills-graph-wrap {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:30px;
    margin-top:50px;
}

.graph-card {
    background:rgba(255,255,255,0.03);
    border:1px solid rgba(201,169,110,0.12);
    border-radius:24px;
    padding:35px 20px;
    text-align:center;
    transition:0.4s ease;
    position:relative;
    overflow:hidden;
}

.graph-card:hover {
    transform:translateY(-8px);
    border-color:rgba(201,169,110,0.4);
    box-shadow:0 20px 60px rgba(0,0,0,0.35);
}

.circle-wrap {
    position:relative;
    width:140px;
    height:140px;
    margin:auto;
}

.circle-svg {
    width:140px;
    height:140px;
    transform:rotate(-90deg);
}

.circle-bg {
    fill:none;
    stroke:rgba(255,255,255,0.06);
    stroke-width:10;
}

.circle-progress {
    fill:none;
    stroke:var(--gold);
    stroke-width:10;
    stroke-linecap:round;
    stroke-dasharray:377;
    stroke-dashoffset:calc(377 - (377 * var(--percent)) / 100);
    transition:stroke-dashoffset 2s ease;
}

.circle-text {
    position:absolute;
    inset:0;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
}

.circle-text h3 {
    color:var(--gold);
    font-size:2rem;
    margin-bottom:5px;
    font-family:'Cormorant Garamond',serif;
}

.circle-text span {
    color:var(--cream);
    font-size:0.9rem;
    letter-spacing:1px;
}

/* ===== PROJECTS ===== */
#projects { background: var(--dark2); }

.projects-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); gap:30px; }

.project-card {
    background:var(--dark3); border-radius:20px;
    border:1px solid rgba(201,169,110,0.1);
    overflow:hidden; transition:all 0.4s; cursor:none;
    position:relative;
}
.project-card:hover { transform:translateY(-8px); box-shadow:0 30px 80px rgba(0,0,0,0.4); border-color:rgba(201,169,110,0.3); }

.project-img {
    height:200px; position:relative; overflow:hidden;
    background:linear-gradient(135deg, var(--dark3), rgba(124,92,191,0.3));
    display:flex; align-items:center; justify-content:center;
}
.project-img-placeholder {
    font-size:4rem; opacity:0.3; color:var(--gold);
}
.project-img img { width:100%; height:100%; object-fit:cover; }

.project-overlay {
    position:absolute; inset:0;
    background:linear-gradient(to top, rgba(10,10,15,0.9), transparent);
    opacity:0; transition:opacity 0.3s;
    display:flex; align-items:center; justify-content:center;
}
.project-card:hover .project-overlay { opacity:1; }
.project-link {
    padding:10px 24px; background:var(--gold); color:var(--dark);
    border-radius:50px; font-weight:600; font-size:0.85rem; text-decoration:none;
}

.project-body { padding:25px; }
.project-title { font-family:'Cormorant Garamond',serif; font-size:1.4rem; font-weight:600; color:var(--cream); margin-bottom:10px; }
.project-desc { color:rgba(232,228,220,0.6); font-size:0.88rem; line-height:1.7; margin-bottom:18px; }
.project-tags { display:flex; flex-wrap:wrap; gap:8px; }
.tag {
    padding:4px 12px; background:rgba(124,92,191,0.15);
    border:1px solid rgba(124,92,191,0.3); border-radius:50px;
    font-size:0.72rem; color:#a78fd4; letter-spacing:1px;
}

/* ===== CLIENTS ===== */
#clients { background:var(--dark); }

.clients-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(340px,1fr)); gap:30px; }

.client-card {
    background:rgba(255,255,255,0.02);
    border:1px solid rgba(201,169,110,0.1);
    border-radius:20px; padding:35px;
    position:relative; transition:all 0.4s; cursor:none;
}
.client-card:hover { border-color:rgba(201,169,110,0.3); transform:translateY(-5px);
    box-shadow:0 20px 60px rgba(0,0,0,0.3); }

.quote-icon { font-size:3rem; color:var(--gold); opacity:0.3; position:absolute; top:25px; right:25px; font-family:Georgia,serif; line-height:1; }

.stars { display:flex; gap:4px; margin-bottom:18px; }
.stars i { color:var(--gold); font-size:0.9rem; }

.client-review { color:rgba(232,228,220,0.75); line-height:1.8; font-size:0.95rem; font-style:italic; margin-bottom:25px; }

.client-profile { display:flex; align-items:center; gap:15px; }
.client-avatar {
    width:52px; height:52px; border-radius:50%;
    background:linear-gradient(135deg,var(--gold),var(--accent));
    display:flex; align-items:center; justify-content:center;
    font-size:1.3rem; color:var(--dark); font-weight:700;
    font-family:'Cormorant Garamond',serif;
    flex-shrink:0;
}
.client-name { font-weight:600; color:var(--cream); margin-bottom:2px; }
.client-company { font-size:0.82rem; color:var(--text-muted); }

/* ===== CONTACT ===== */
#contact { background:var(--dark2); }

.contact-wrap { display:grid; grid-template-columns:1fr 1.5fr; gap:60px; align-items:start; }

.contact-info h3 {
    font-family:'Cormorant Garamond',serif;
    font-size:1.8rem; color:var(--cream); margin-bottom:20px;
}
.contact-info p { color:rgba(232,228,220,0.6); line-height:1.8; margin-bottom:35px; }

.contact-items { display:flex; flex-direction:column; gap:20px; }
.contact-item {
    display:flex; gap:15px; align-items:flex-start;
    padding:18px 20px; border-radius:14px;
    background:rgba(255,255,255,0.02);
    border:1px solid rgba(201,169,110,0.1);
    transition:border-color 0.3s;
}
.contact-item:hover { border-color:rgba(201,169,110,0.3); }
.contact-item-icon {
    width:42px; height:42px; background:rgba(201,169,110,0.1);
    border-radius:10px; display:flex; align-items:center; justify-content:center;
    color:var(--gold); flex-shrink:0;
}
.contact-item-label { font-size:0.72rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); margin-bottom:4px; }
.contact-item-val { color:var(--cream); font-size:0.95rem; }

.socials { display:flex; gap:12px; margin-top:30px; }
.social-btn {
    width:44px; height:44px; border-radius:50%;
    background:rgba(255,255,255,0.04); border:1px solid rgba(201,169,110,0.15);
    display:flex; align-items:center; justify-content:center;
    color:var(--text-muted); text-decoration:none; cursor:none;
    transition:all 0.3s; font-size:0.95rem;
}
.social-btn:hover { background:rgba(201,169,110,0.1); border-color:var(--gold); color:var(--gold); transform:translateY(-3px); }

.contact-form { display:flex; flex-direction:column; gap:18px; }

.form-group { display:flex; flex-direction:column; gap:8px; }
.form-label { font-size:0.75rem; letter-spacing:2px; text-transform:uppercase; color:var(--text-muted); }
.form-input, .form-textarea {
    background:rgba(255,255,255,0.03); border:1px solid rgba(201,169,110,0.15);
    border-radius:12px; padding:14px 18px;
    color:var(--cream); font-family:'Outfit',sans-serif; font-size:0.95rem;
    transition:all 0.3s; outline:none;
}
.form-input:focus, .form-textarea:focus {
    border-color:var(--gold); background:rgba(201,169,110,0.05);
    box-shadow: 0 0 0 3px rgba(201,169,110,0.08);
}
.form-textarea { height:130px; resize:vertical; }

.form-row { display:grid; grid-template-columns:1fr 1fr; gap:18px; }

.btn-submit {
    padding:16px 40px; border-radius:50px;
    background:linear-gradient(135deg,var(--gold),var(--gold-dark));
    color:var(--dark); font-weight:700; font-size:0.95rem;
    border:none; cursor:none; transition:all 0.3s;
    letter-spacing:1px; font-family:'Outfit',sans-serif;
    display:flex; align-items:center; gap:8px; justify-content:center;
    box-shadow: 0 8px 30px rgba(201,169,110,0.3);
}
.btn-submit:hover { transform:translateY(-3px); box-shadow:0 15px 40px rgba(201,169,110,0.4); }

.alert-success {
    padding:14px 20px; background:rgba(201,169,110,0.1);
    border:1px solid var(--gold); border-radius:12px;
    color:var(--gold); font-size:0.9rem; margin-bottom:15px;
}


/* ===== FOOTER ===== */
footer {
    background:var(--dark); text-align:center;
    padding:40px 60px;
    border-top:1px solid rgba(201,169,110,0.1);
}
.footer-logo {
    font-family:'Cormorant Garamond',serif;
    font-size:1.5rem; color:var(--gold); letter-spacing:3px; margin-bottom:10px;
}
.footer-copy { color:var(--text-muted); font-size:0.82rem; }
.footer-copy span { color:var(--gold); }
body::before {
    content:'';
    position:fixed;
    inset:0;
    background:
        url("https://www.transparenttextures.com/patterns/dark-matter.png");
    opacity:0.05;
    z-index:-1;
    pointer-events:none;
}

body::after {
    content:'';
    position:fixed;
    inset:-50%;
    background: radial-gradient(circle,
        rgba(201,169,110,0.08),
        transparent 60%);
    animation: slowGlow 12s ease-in-out infinite alternate;
    z-index:-1;
    pointer-events:none;
}

@keyframes slowGlow {
    0% { transform: translate(0,0) scale(1); }
    100% { transform: translate(5%,5%) scale(1.2); }
}

/* ===== ANIMATIONS ===== */
@keyframes fadeInDown { from{opacity:0;transform:translateY(-20px)} to{opacity:1;transform:translateY(0)} }
@keyframes fadeInUp   { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
@keyframes fadeInRight{ from{opacity:0;transform:translateX(50px)} to{opacity:1;transform:translateX(0)} }

.reveal {
    opacity:0; transform:translateY(40px);
    transition: opacity 0.7s ease, transform 0.7s ease;
}
.reveal.visible { opacity:1; transform:translateY(0); }
/* ===== EXTRA PREMIUM EFFECTS ===== */

/* Glass Effect */
.exp-card,
.graph-card,
.project-card,
.client-card,
.contact-item,
.form-input,
.form-textarea {
    backdrop-filter: blur(12px);
}

/* Gradient Border Glow */
.project-card::before,
.graph-card::before,
.exp-card::before {
    content:'';
    position:absolute;
    inset:0;
    border-radius:inherit;
    padding:1px;
    background:linear-gradient(
        135deg,
        rgba(201,169,110,0.4),
        rgba(124,92,191,0.3),
        rgba(199,91,155,0.3)
    );
    -webkit-mask:
        linear-gradient(#fff 0 0) content-box,
        linear-gradient(#fff 0 0);
    -webkit-mask-composite:xor;
    mask-composite:exclude;
    pointer-events:none;
    opacity:0;
    transition:0.4s;
}

.project-card:hover::before,
.graph-card:hover::before,
.exp-card:hover::before {
    opacity:1;
}

/* Floating Animation */
.graph-card,
.project-card,
.client-card {
    animation: floatCard 5s ease-in-out infinite;
}

@keyframes floatCard {
    0%,100% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-6px);
    }
}

/* Gold Shine Effect */
.btn-primary::before,
.btn-submit::before {
    content:'';
    position:absolute;
    top:0;
    left:-100%;
    width:100%;
    height:100%;
    background:linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.4),
        transparent
    );
    transition:0.8s;
}

.btn-primary,
.btn-submit {
    position:relative;
    overflow:hidden;
}

.btn-primary:hover::before,
.btn-submit:hover::before {
    left:100%;
}

/* Smooth Hover Zoom */
.project-img img {
    transition:transform 0.5s ease;
}

.project-card:hover .project-img img {
    transform:scale(1.08);
}

/* Soft Background Glow */
body::before {
    content:'';
    position:fixed;
    inset:0;
    background:
        radial-gradient(circle at top left, rgba(124,92,191,0.08), transparent 30%),
        radial-gradient(circle at bottom right, rgba(201,169,110,0.06), transparent 30%);
    pointer-events:none;
    z-index:-1;
}

/* Premium Scroll Reveal */
.reveal {
    opacity:0;
    transform:translateY(70px) scale(0.96);
    transition:
        opacity 1s ease,
        transform 1s ease;
}

.reveal.visible {
    opacity:1;
    transform:translateY(0) scale(1);
}

.theme-toggle {
    width: 60px;
    height: 30px;
    background: rgba(201,169,110,0.12);
    border: 1px solid rgba(201,169,110,0.4);
    border-radius: 50px;
    display: flex;
    align-items: center;
    padding: 0 5px;
    position: relative;
}

.theme-toggle .ball {
    width: 24px;
    height: 24px;
    background: var(--gold);
    border-radius: 50%;
    position: absolute;
    left: 3px;
    transition: 0.3s;
}

.toggle-circle {
    width: 22px;
    height: 22px;
    background: var(--gold);
    border-radius: 50%;
    transition: all 0.3s ease;
    transform: translateX(0);
}

/* LIGHT MODE */
body.light-mode {
    --dark: #f5f5f5;
    --dark2: #ffffff;
    --dark3: #eeeeee;
    --text: #1a1a1a;
    --text-muted: #555;
    background: #f7f7f7;
}

body.light-mode nav {
    background: rgba(255,255,255,0.8);
}

body.light-mode .toggle-circle {
    transform: translateX(25px);
    background: #222;
}

/* ===== RESPONSIVE ===== */

/* ===== RESPONSIVE ===== */
@media(max-width:900px) {
    nav { padding:15px 25px; }
    section { padding:70px 25px; }
    #hero { padding:0 25px; }
    .hero-image-side { display:none; }
    .exp-grid { grid-template-columns:1fr; }
    .contact-wrap { grid-template-columns:1fr; }
    .form-row { grid-template-columns:1fr; }
    .nav-links { gap:18px; }
}
/* ===== PAGE LOAD SMOOTH TRANSITION ===== */
/* ===== ANIMATIONS ===== */
/* (yahan tumhara existing code hoga) */


/* ⭐ ADD THIS AT THE VERY END */
#hero, section, nav {
    position: relative;
    z-index: 2;
}
.bg-dots {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    background-image: radial-gradient(rgba(201,169,110,0.15) 1px, transparent 1px);
    background-size: 40px 40px;
    animation: moveDots 20s linear infinite;
}

.bg-dots::after {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 20% 30%, rgba(124,92,191,0.15), transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(201,169,110,0.12), transparent 40%);
}

@keyframes moveDots {
    from { transform: translateY(0); }
    to { transform: translateY(-40px); }
}

</style>
</head>
<body>
    <div class="bg-dots"></div>
<div class="cursor" id="cursor"></div>
<div class="cursor-follower" id="cursorFollower"></div>

<!-- NAVBAR -->
<nav id="navbar">
    <a href="#hero" class="logo">MR<span>.</span></a>
    <ul class="nav-links">
        <li><a href="#hero">Home</a></li>
        <li><a href="#experience">Experience</a></li>
        <li><a href="#skills">Skills</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#clients">Clients</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>
    <div class="theme-toggle" onclick="toggleTheme()">
    <div class="toggle-circle"></div>
</div>
</nav>

<section id="hero">
    <div class="hero-bg"></div>
    <div class="hero-grid"></div>
    <div class="floating-orb orb1"></div>
    <div class="floating-orb orb2"></div>
    <div class="floating-orb orb3"></div>

    <div class="hero-content">
        <div class="hero-badge">
            <i class="fas fa-code"></i> Available for Projects
        </div>
        <h1 class="hero-name">
            Malaika<br><span class="highlight">Razzaq</span>
        </h1>
        <p class="hero-title">Laravel Developer & Web Architect</p>
        <p class="hero-desc">
            Crafting powerful, scalable web applications with clean code and exceptional user experiences. Specialized in Laravel, PHP, and modern frontend technologies.
        </p>
        <div class="hero-ctas">
            <a href="#projects" class="btn-primary">
                <i class="fas fa-eye"></i> View My Work
            </a>
            <a href="#contact" class="btn-outline">
                <i class="fas fa-paper-plane"></i> Hire Me
            </a>
        </div>
        <div class="hero-stats">
            <div>
                <div class="stat-num">4+</div>
                <div class="stat-label">Years Exp.</div>
            </div>
            <div>
                <div class="stat-num">50+</div>
                <div class="stat-label">Projects</div>
            </div>
            <div>
                <div class="stat-num">30+</div>
                <div class="stat-label">Happy Clients</div>
            </div>
        </div>
    </div>

</section>

<!-- EXPERIENCE -->
<section id="experience">
    <div class="section-label">My Journey</div>
    <h2 class="section-title">Work Experience</h2>
    <div class="section-divider"></div>

    <div class="exp-grid">
        <div class="exp-card reveal">
            <div class="exp-period">2026 — Present</div>
            <div class="exp-role">Senior Laravel Developer</div>
            <div class="exp-company"><i class="fas fa-building" style="margin-right:6px;color:var(--gold);opacity:0.6"></i>TechNova Solutions, Lahore</div>
            <p class="exp-desc">Lead developer for enterprise-level web applications. Architecting scalable backend systems, RESTful APIs, and microservices using Laravel and PHP.</p>
            <div class="exp-icon"><i class="fas fa-laptop-code"></i></div>
        </div>
        <div class="exp-card reveal">
            <div class="exp-period"> 2026</div>
            <div class="exp-role">Full Stack Developer</div>
            <div class="exp-company"><i class="fas fa-building" style="margin-right:6px;color:var(--gold);opacity:0.6"></i>Digital Craft Agency</div>
            <p class="exp-desc">Built full-stack web applications using Laravel backend with Vue.js frontend. Managed MySQL databases and integrated third-party payment APIs.</p>
            <div class="exp-icon"><i class="fas fa-code"></i></div>
        </div>
        <div class="exp-card reveal">
            <div class="exp-period">2026</div>
            <div class="exp-role">PHP Developer</div>
            <div class="exp-company"><i class="fas fa-building" style="margin-right:6px;color:var(--gold);opacity:0.6"></i>WebForge Studio</div>
            <p class="exp-desc">Developed custom CMS systems, e-commerce platforms, and business management tools. Focused on clean code practices and database optimization.</p>
            <div class="exp-icon"><i class="fas fa-server"></i></div>
        </div>
        <div class="exp-card reveal">
            <div class="exp-period">2026</div>
            <div class="exp-role">Junior Web Developer</div>
            <div class="exp-company"><i class="fas fa-building" style="margin-right:6px;color:var(--gold);opacity:0.6"></i>Freelance</div>
            <p class="exp-desc">Started career building websites and small web apps. Mastered HTML, CSS, JavaScript fundamentals and began learning PHP & Laravel framework.</p>
            <div class="exp-icon"><i class="fas fa-seedling"></i></div>
        </div>
    </div>
</section>

<!-- SKILLS -->
<section id="skills">
    <div class="section-label">Expertise</div>
    <h2 class="section-title">My Skills</h2>
    <div class="section-divider"></div>

    <div class="skills-categories">
        <button class="cat-btn active" onclick="filterSkills('all',this)">All</button>
        <button class="cat-btn" onclick="filterSkills('Backend',this)">Backend</button>
        <button class="cat-btn" onclick="filterSkills('Frontend',this)">Frontend</button>
        <button class="cat-btn" onclick="filterSkills('Database',this)">Database</button>
        <button class="cat-btn" onclick="filterSkills('Tools',this)">Tools</button>
    </div>

    <div class="skills-graph-wrap">

    @foreach($skills as $skill)

    <div class="graph-card reveal">
        <div class="circle-wrap">
            <svg class="circle-svg">
                <circle class="circle-bg" cx="70" cy="70" r="60"></circle>

                <circle 
                    class="circle-progress"
                    cx="70"
                    cy="70"
                    r="60"
                    style="--percent: {{ $skill->percentage }}"
                ></circle>
            </svg>

            <div class="circle-text">
                <h3>{{ $skill->percentage }}%</h3>
                <span>{{ $skill->name }}</span>
            </div>
        </div>
    </div>

    @endforeach

</div>

<!-- PROJECTS -->
<section id="projects">
    <div class="section-label">Portfolio</div>
    <h2 class="section-title">Featured Projects</h2>
    <div class="section-divider"></div>

    <div class="projects-grid">
        @foreach($projects as $project)
        <div class="project-card reveal">
            <div class="project-img">
                @if($project->image && file_exists(public_path('images/'.$project->image)))
                    <img src="{{ asset('images/' .$project->image) }}" alt="{{ $project->title }}">
                @else
                    <div class="project-img-placeholder"><i class="fas fa-laptop-code"></i></div>
                @endif
                <div class="project-overlay">
                    <a href="{{ $project->link ?? '#' }}" class="project-link"><i class="fas fa-external-link-alt"></i> View Project</a>
                </div>
            </div>
            <div class="project-body">
                <div class="project-title">{{ $project->title }}</div>
                <p class="project-desc">{{ $project->description }}</p>
                <div class="project-tags">
                    @foreach(explode(',', $project->tech_stack) as $tech)
                    <span class="tag">{{ trim($tech) }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- CLIENTS -->
<section id="clients">
    <div class="section-label">Testimonials</div>
    <h2 class="section-title">Client Satisfaction</h2>
    <div class="section-divider"></div>

    <div class="clients-grid">
        @foreach($clients as $client)
        <div class="client-card reveal">
            <div class="quote-icon">"</div>
            <div class="stars">
                @for($i=1;$i<=5;$i++)
                <i class="{{ $i<=$client->rating ? 'fas' : 'far' }} fa-star"></i>
                @endfor
            </div>
            <p class="client-review">{{ $client->review }}</p>
            <div class="client-profile">
                <div class="client-avatar">{{ substr($client->name,0,1) }}</div>
                <div>
                    <div class="client-name">{{ $client->name }}</div>
                    <div class="client-company">{{ $client->company }}</div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- CONTACT -->
<section id="contact">
    <div class="section-label">Get In Touch</div>
    <h2 class="section-title">Contact Me</h2>
    <div class="section-divider"></div>

    <div class="contact-wrap">
        <div class="contact-info reveal">
            <h3>Let's Build Something Amazing Together</h3>
            <p>Have a project in mind? I'd love to hear about it. Send me a message and I'll get back to you as soon as possible.</p>

            <div class="contact-items">
                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <div class="contact-item-label">Email</div>
                        <div class="contact-item-val">malaika.razzaq@email.com</div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <div class="contact-item-label">Phone</div>
                        <div class="contact-item-val">+92 300 0000000</div>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-item-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <div class="contact-item-label">Location</div>
                        <div class="contact-item-val">Narowal, Pakistan</div>
                    </div>
                </div>
            </div>

            <div class="socials" style="margin-top:30px">
                <a href="#" class="social-btn"><i class="fab fa-github"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

        <div class="reveal">
            @if(session('success'))
            <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" class="form-input" placeholder="Malaika Razzaq" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-input" placeholder="you@email.com" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-input" placeholder="Project Discussion" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Message</label>
                    <textarea name="message" class="form-textarea" placeholder="Tell me about your project..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-logo">MALAIKA RAZZAQ</div>
    <p class="footer-copy">© 2025 Malaika Razzaq. Crafted with <span>❤</span> using Laravel</p>
</footer>

<script>
// Custom Cursor
const cursor = document.getElementById('cursor');
const follower = document.getElementById('cursorFollower');
document.addEventListener('mousemove', e => {
    cursor.style.left = e.clientX - 6 + 'px';
    cursor.style.top  = e.clientY - 6 + 'px';
    setTimeout(() => {
        follower.style.left = e.clientX - 17 + 'px';
        follower.style.top  = e.clientY - 17 + 'px';
    }, 80);
});
document.querySelectorAll('a,button,.exp-card,.skill-card,.project-card,.client-card,.contact-item').forEach(el => {
    el.addEventListener('mouseenter', () => { cursor.style.transform='scale(2)'; follower.style.transform='scale(1.5)'; });
    el.addEventListener('mouseleave', () => { cursor.style.transform='scale(1)'; follower.style.transform='scale(1)'; });
});

// Navbar scroll
window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
});

// Reveal on scroll
const reveals = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
        if (entry.isIntersecting) {
            setTimeout(() => entry.target.classList.add('visible'), i * 80);
        }
    });
}, { threshold: 0.1 });
reveals.forEach(el => observer.observe(el));


// Skill bars
const skillObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.querySelectorAll('.skill-fill').forEach(bar => {
                bar.style.width = bar.dataset.width + '%';
            });
        }
    });
}, { threshold: 0.3 });

document.querySelectorAll('#skills').forEach(el => skillObserver.observe(el));

// Skills filter
function filterSkills(cat, btn) {
    document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.skill-card').forEach(card => {
        if (cat === 'all' || card.dataset.category === cat) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
function toggleTheme() {
    document.body.classList.toggle("light-mode");

    if (document.body.classList.contains("light-mode")) {
        localStorage.setItem("theme", "light");
    } else {
        localStorage.setItem("theme", "dark");
    }
}

window.addEventListener("load", () => {
    const theme = localStorage.getItem("theme");

    if (theme === "light") {
        document.body.classList.add("light-mode");
    }
});
</script>
</body>
</html>