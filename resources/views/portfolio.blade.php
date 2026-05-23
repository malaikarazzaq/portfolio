
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Malaika Razzaq | Laravel Developer</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Outfit:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<meta name="csrf-token" content="{{ csrf_token() }}">

<style>

:root {
    --blue:#4DA3FF;
    --blue2:#06B6D4;
    --blue-dark:#2563EB;

    --dark:#050816;
    --dark2:#0B1120;
    --dark3:#111827;

    --text:#E5E7EB;
    --muted:#94A3B8;

    --white:#ffffff;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
}

body{
    font-family:'Outfit',sans-serif;
    overflow-x:hidden;
    color:var(--text);
    background:
        radial-gradient(circle at 20% 20%, rgba(77,163,255,0.18), transparent 30%),
        radial-gradient(circle at 80% 30%, rgba(6,182,212,0.15), transparent 35%),
        radial-gradient(circle at 50% 80%, rgba(59,130,246,0.12), transparent 40%),
        linear-gradient(180deg,#020617 0%, #050816 45%, #020617 100%);
}

/* STARS */
.stars{
    position:fixed;
    inset:0;
    background:url('https://www.transparenttextures.com/patterns/stardust.png');
    opacity:0.45;
    animation:moveStars 200s linear infinite;
    z-index:-3;
}

@keyframes moveStars{
    from{transform:translateY(0)}
    to{transform:translateY(-2000px)}
}

.bg-glow{
    position:fixed;
    width:500px;
    height:500px;
    border-radius:50%;
    filter:blur(120px);
    z-index:-2;
}

.glow1{
    top:-150px;
    left:-100px;
    background:rgba(77,163,255,0.15);
}

.glow2{
    bottom:-150px;
    right:-100px;
    background:rgba(6,182,212,0.12);
}

nav{
    position:fixed;
    top:0;
    width:100%;
    z-index:999;
    padding:18px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    backdrop-filter:blur(16px);
    background:rgba(5,8,22,0.7);
    border-bottom:1px solid rgba(77,163,255,0.15);
}

.logo{
    font-size:1.8rem;
    color:var(--blue);
    text-decoration:none;
    font-family:'Cormorant Garamond',serif;
    font-weight:700;
}

.nav-links{
    display:flex;
    gap:30px;
    list-style:none;
}

.nav-links a{
    color:var(--muted);
    text-decoration:none;
    font-size:0.9rem;
    transition:0.3s;
}

.nav-links a:hover{
    color:var(--blue);
}

.theme-toggle{
    width:65px;
    height:34px;
    background:rgba(255,255,255,0.08);
    border-radius:50px;
    position:relative;
    cursor:pointer;
    border:1px solid rgba(77,163,255,0.25);
}

.toggle-circle{
    width:26px;
    height:26px;
    border-radius:50%;
    position:absolute;
    top:3px;
    left:4px;
    background:linear-gradient(135deg,var(--blue),var(--blue2));
    transition:0.4s;
}

body.light-mode .toggle-circle{
    transform:translateX(30px);
}

section{
    padding:100px 60px;
    position:relative;
}

#hero{
    min-height:100vh;
    display:flex;
    align-items:center;
}

.hero-content{
    max-width:700px;
}

.hero-badge{
    display:inline-block;
    padding:10px 20px;
    border-radius:50px;
    background:rgba(77,163,255,0.12);
    border:1px solid rgba(77,163,255,0.2);
    color:var(--blue);
    margin-bottom:25px;
}

.hero-name{
    font-size:6rem;
    line-height:1;
    font-family:'Cormorant Garamond',serif;
    margin-bottom:20px;
    animation:glowText 4s infinite alternate;
}

.hero-name span{
    color:var(--blue);
}

@keyframes glowText{
    from{
        text-shadow:0 0 10px rgba(77,163,255,0.2);
    }
    to{
        text-shadow:0 0 30px rgba(77,163,255,0.6);
    }
}

.hero-title{
    color:var(--muted);
    letter-spacing:4px;
    margin-bottom:20px;
}

.hero-desc{
    line-height:1.8;
    color:#cbd5e1;
    margin-bottom:35px;
}

.hero-buttons{
    display:flex;
    gap:18px;
    flex-wrap:wrap;
}

.btn-primary,
.btn-outline{
    padding:15px 34px;
    border-radius:50px;
    text-decoration:none;
    transition:0.4s;
    font-weight:600;
}

.btn-primary{
    background:linear-gradient(135deg,var(--blue),var(--blue2));
    color:white;
    box-shadow:0 10px 40px rgba(77,163,255,0.35);
}

.btn-primary:hover{
    transform:translateY(-6px);
}

.btn-outline{
    border:1px solid rgba(77,163,255,0.25);
    color:var(--blue);
}

.btn-outline:hover{
    background:rgba(77,163,255,0.1);
}

.section-title{
    font-size:3rem;
    margin-bottom:15px;
    font-family:'Cormorant Garamond',serif;
}

.section-label{
    color:var(--blue);
    margin-bottom:10px;
    letter-spacing:3px;
    text-transform:uppercase;
}

.section-divider{
    width:70px;
    height:3px;
    background:linear-gradient(90deg,var(--blue),transparent);
    margin-bottom:40px;
}

.exp-grid,
.projects-grid,
.clients-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:30px;
}

.card{
    background:rgba(255,255,255,0.03);
    border:1px solid rgba(77,163,255,0.12);
    padding:30px;
    border-radius:24px;
    backdrop-filter:blur(16px);
    transition:0.4s;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 60px rgba(0,0,0,0.45);
    border-color:rgba(77,163,255,0.4);
}

.exp-role,
.project-title{
    font-size:1.5rem;
    margin-bottom:10px;
}

.exp-company,
.project-desc,
.client-review{
    color:#cbd5e1;
    line-height:1.8;
}

.skills-bars{
    display:flex;
    flex-direction:column;
    gap:25px;
}

.skill-item{
    background:rgba(255,255,255,0.03);
    padding:22px;
    border-radius:18px;
    border:1px solid rgba(77,163,255,0.15);
}

.skill-top{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
}

.skill-bar{
    width:100%;
    height:12px;
    background:rgba(255,255,255,0.08);
    border-radius:50px;
    overflow:hidden;
}

.skill-progress{
    height:100%;
    border-radius:50px;
    background:linear-gradient(90deg,var(--blue),var(--blue2));
    box-shadow:0 0 20px rgba(77,163,255,0.5);
    animation:fillBar 2s ease;
}

@keyframes fillBar{
    from{width:0}
}

.project-img{
    height:220px;
    border-radius:18px;
    overflow:hidden;
    margin-bottom:20px;
}

.project-img img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.5s;
}

.project-img img:hover{
    transform:scale(1.08);
}

.tags{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-top:20px;
}

.tag{
    padding:7px 14px;
    border-radius:50px;
    background:rgba(77,163,255,0.12);
    color:var(--blue);
    font-size:0.8rem;
}
/* OLD (REMOVE or rename) */
.stars{ position:fixed ... }

/* NEW BACKGROUND STARS */
.bg-stars{
    position:fixed;
    inset:0;
    background:url('https://www.transparenttextures.com/patterns/stardust.png');
    opacity:0.45;
    animation:moveStars 200s linear infinite;
    z-index:-3;
}

/* CLIENT RATING STARS (rename) */
.rating-stars{
    display:flex;
    gap:5px;
    margin-bottom:15px;
    color:#4DA3FF;
    font-size:14px;
}

.contact-wrap{
    display:grid;
    grid-template-columns:1fr 1.3fr;
    gap:40px;
}

.contact-box,
.contact-form{
    background:rgba(255,255,255,0.03);
    padding:30px;
    border-radius:24px;
    border:1px solid rgba(77,163,255,0.12);
    backdrop-filter:blur(18px);
}
.contact-extra{
    margin-top:25px;
    display:flex;
    flex-direction:column;
    gap:15px;
}

.contact-box{
    display:flex;
    align-items:center;
    gap:15px;
    padding:15px 18px;
    border-radius:12px;
    background:rgba(255,255,255,0.03);
    border:1px solid rgba(77,163,255,0.2);
    transition:0.3s;
}

.contact-box:hover{
    transform:translateX(5px);
    border-color:#4DA3FF;
    box-shadow:0 0 20px rgba(77,163,255,0.15);
}

.contact-box i{
    font-size:20px;
    color:#4DA3FF;
    width:35px;
}

.contact-box h4{
    margin:0;
    font-size:0.9rem;
    color:var(--text);
}

.contact-box p{
    margin:0;
    font-size:0.8rem;
    color:var(--muted);
}

.form-group{
    margin-bottom:20px;
}

.form-input,
.form-textarea{
    width:100%;
    padding:15px;
    border-radius:14px;
    border:1px solid rgba(77,163,255,0.15);
    background:rgba(255,255,255,0.04);
    color:white;
    outline:none;
}

.form-textarea{
    min-height:140px;
}

footer{
    text-align:center;
    padding:40px;
    border-top:1px solid rgba(77,163,255,0.12);
}

/* LIGHT MODE */
body.light-mode{
    --dark:#F8FAFC;
    --dark2:#FFFFFF;
    --dark3:#E2E8F0;
    --text:#0F172A;
    --muted:#475569;

    background:#f8fafc;
    color:#0F172A;
}

body.light-mode nav,
body.light-mode .card,
body.light-mode .skill-item,
body.light-mode .contact-box,
body.light-mode .contact-form{
    background:rgba(255,255,255,0.9);
}

body.light-mode .hero-desc,
body.light-mode .project-desc,
body.light-mode .exp-company,
body.light-mode .client-review{
    color:#334155;
}

body.light-mode .form-input,
body.light-mode .form-textarea{
    color:#111827;
    background:white;
}

@media(max-width:900px){

nav{
    padding:16px 25px;
}

.nav-links{
    display:none;
}

section{
    padding:80px 25px;
}

.hero-name{
    font-size:4rem;
}

.contact-wrap{
    grid-template-columns:1fr;
}

}

</style>
</head>
<body>

<div class="stars"></div>
<div class="bg-glow glow1"></div>
<div class="bg-glow glow2"></div>

<nav>
    <a href="#hero" class="logo">MR.</a>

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

<div class="hero-content">

<div class="hero-badge">
    <i class="fas fa-code"></i>
    Available for Projects
</div>

<h1 class="hero-name">
    Malaika <br>
    <span>Razzaq</span>
</h1>

<p class="hero-title">
    LARAVEL DEVELOPER & WEB DESIGNER
</p>

<p class="hero-desc">
    Crafting futuristic web experiences with Laravel, PHP, MySQL, JavaScript and modern UI design.
</p>

<div class="hero-buttons">
    <a href="#projects" class="btn-primary">View Work</a>
    <a href="#contact" class="btn-outline">Hire Me</a>
</div>

</div>

</section>

<section id="experience">

<div class="section-label">Experience</div>
<h2 class="section-title">Work Journey</h2>
<div class="section-divider"></div>

<div class="exp-grid">

<div class="card">
    <h3 class="exp-role">Junior Laravel Developer</h3>
    <p class="exp-company">TechNova Solutions • 2026 - Present</p>
    <p class="project-desc">
        Building scalable enterprise Laravel applications, REST APIs and modern admin dashboards.
    </p>
</div>

<div class="card">
    <h3 class="exp-role">Full Stack Developer</h3>
    <p class="exp-company">Digital Craft Agency • 2026</p>
    <p class="project-desc">
        Developed full stack applications with Laravel, MySQL, Vue.js and payment integrations.
    </p>
</div>

<div class="card">
    <h3 class="exp-role">PHP Developer</h3>
    <p class="exp-company">WebForge Studio • 2026</p>
    <p class="project-desc">
        Worked on CMS systems, eCommerce websites and performance optimization.
    </p>
</div>

<div class="card">
    <h3 class="exp-role">Freelance Web Developer</h3>
    <p class="exp-company">Remote • 2026</p>
    <p class="project-desc">
        Created portfolio websites, dashboards and custom Laravel solutions for clients.
    </p>
</div>

</div>

</section>

<section id="skills">

<div class="section-label">Skills</div>
<h2 class="section-title">Technical Expertise</h2>
<div class="section-divider"></div>

<div class="skills-bars">

@foreach($skills as $skill)

<div class="skill-item">

<div class="skill-top">
    <span>{{ $skill->name }}</span>
    <span>{{ $skill->percentage }}%</span>
</div>

<div class="skill-bar">
    <div class="skill-progress" style="width:{{ $skill->percentage }}%"></div>
</div>

</div>

@endforeach

</div>

</section>

<section id="projects">

<div class="section-label">Portfolio</div>
<h2 class="section-title">Featured Projects</h2>
<div class="section-divider"></div>

<div class="projects-grid">

@foreach($projects as $project)

<div class="card">

<div class="project-img">

@if($project->image)
<img src="{{ asset('images/'.$project->image) }}">
@endif

</div>

<h3 class="project-title">{{ $project->title }}</h3>

<p class="project-desc">{{ $project->description }}</p>

<div class="tags">

@foreach(explode(',', $project->tech_stack) as $tech)

<span class="tag">{{ trim($tech) }}</span>

@endforeach

</div>

</div>

@endforeach

</div>

</section>

<section id="clients">

<div class="section-label">Testimonials</div>
<h2 class="section-title">Client Reviews</h2>
<div class="section-divider"></div>

<div class="clients-grid">

@foreach($clients as $client)

<div class="card">

    <div class="rating-stars">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star-half-alt"></i>
    </div>

    <div style="position:relative;margin-bottom:15px;">
        <i class="fas fa-quote-left" style="opacity:0.2;font-size:30px;"></i>
    </div>

    <p class="client-review">
        {{ $client->review }}
    </p>

    <h3 style="margin-top:15px;">{{ $client->name }}</h3>
    <p class="exp-company">{{ $client->company }}</p>

</div>

@endforeach

</div>

</section>

<section id="contact">

<div class="section-label">Contact</div>
<h2 class="section-title">Get In Touch</h2>
<div class="section-divider"></div>

<div class="contact-wrap">

<div class="contact-box">

<h3 style="margin-bottom:20px">Let's Build Something Amazing</h3>

<p class="hero-desc">
Have a project idea? Send me a message.
</p>
<div class="contact-extra">

    <div class="contact-box">
        <i class="fas fa-clock"></i>
        <div>
            <h4>Response Time</h4>
            <p>Usually within 24 hours</p>
        </div>
    </div>

    <div class="contact-box">
        <i class="fas fa-globe"></i>
        <div>
            <h4>Availability</h4>
            <p>Freelance / Remote Work</p>
        </div>
    </div>

    <div class="contact-box">
        <i class="fas fa-map-marker-alt"></i>
        <div>
            <h4>Location</h4>
            <p>Narowal, Punjab, Pakistan</p>
        </div>
    </div>

</div>

</div>

<form action="{{ route('contact.store') }}" method="POST" class="contact-form">

@csrf

<div class="form-group">
<input type="text" name="name" class="form-input" placeholder="Your Name">
</div>

<div class="form-group">
<input type="email" name="email" class="form-input" placeholder="Your Email">
</div>

<div class="form-group">
<input type="text" name="subject" class="form-input" placeholder="Subject">
</div>

<div class="form-group">
<textarea name="message" class="form-textarea" placeholder="Your Message"></textarea>
</div>

<button class="btn-primary" style="border:none;cursor:pointer">
Send Message
</button>

</form>

</div>

</section>

<footer>

<h2 style="font-size:2rem;margin-bottom:10px;color:var(--blue)">
Malaika Razzaq
</h2>

<p style="color:var(--muted);margin-bottom:15px">
Premium Laravel Developer Portfolio
</p>

<div style="display:flex;justify-content:center;gap:15px;margin-bottom:20px;flex-wrap:wrap">

<a href="#" class="btn-outline">
<i class="fab fa-github"></i>
</a>

<a href="#" class="btn-outline">
<i class="fab fa-linkedin"></i>
</a>

<a href="#" class="btn-outline">
<i class="fab fa-instagram"></i>
</a>

<a href="#" class="btn-outline">
<i class="fab fa-facebook"></i>
</a>

</div>

<p style="color:var(--muted)">
© 2026 All Rights Reserved • Designed with Laravel & Modern UI
</p>

</footer>

<script>

// ================= THEME TOGGLE =================
function toggleTheme(){
    document.body.classList.toggle('light-mode');

    if(document.body.classList.contains('light-mode')){
        localStorage.setItem('theme','light');
    }else{
        localStorage.setItem('theme','dark');
    }
}

window.addEventListener('load',()=>{

    const theme = localStorage.getItem('theme');

    if(theme === 'light'){
        document.body.classList.add('light-mode');
    }

});

// ================= SMOOTH REVEAL ANIMATION =================
const observer = new IntersectionObserver((entries)=>{

    entries.forEach((entry)=>{

        if(entry.isIntersecting){
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0px)';
        }

    });

},{threshold:0.2});

const cards = document.querySelectorAll('.card,.skill-item');

cards.forEach((card)=>{
    card.style.opacity='0';
    card.style.transform='translateY(50px)';
    card.style.transition='1s';
    observer.observe(card);
});

// ================= ACTIVE NAVBAR =================
const sections = document.querySelectorAll('section');
const navLinks = document.querySelectorAll('.nav-links a');

window.addEventListener('scroll',()=>{

    let current='';

    sections.forEach(section=>{

        const sectionTop = section.offsetTop;

        if(pageYOffset >= sectionTop - 200){
            current = section.getAttribute('id');
        }

    });

    navLinks.forEach(link=>{

        link.classList.remove('active');

        if(link.getAttribute('href') === '#' + current){
            link.classList.add('active');
        }

    });

});

// ================= TYPING EFFECT =================
const heroTitle = document.querySelector('.hero-title');

const text = 'LARAVEL DEVELOPER & WEB DESIGNER';

let index = 0;

function typeEffect(){

    if(index < text.length){
        heroTitle.innerHTML += text.charAt(index);
        index++;
        setTimeout(typeEffect,70);
    }

}

heroTitle.innerHTML='';

typeEffect();

// ================= CUSTOM CURSOR =================
const cursor = document.createElement('div');

cursor.style.width='20px';
cursor.style.height='20px';
cursor.style.border='2px solid #4DA3FF';
cursor.style.borderRadius='50%';
cursor.style.position='fixed';
cursor.style.pointerEvents='none';
cursor.style.zIndex='9999';
cursor.style.transition='0.08s';


document.body.appendChild(cursor);

window.addEventListener('mousemove',(e)=>{

    cursor.style.left = e.clientX + 'px';
    cursor.style.top = e.clientY + 'px';

});

// ================= PARALLAX EFFECT =================
window.addEventListener('scroll',()=>{

    const scrolled = window.pageYOffset;

    document.querySelectorAll('.bg-glow').forEach((el,index)=>{

        const speed = index === 0 ? 0.2 : 0.1;

        el.style.transform = `translateY(${scrolled * speed}px)`;

    });

});

// ================= BUTTON HOVER GLOW =================
const buttons = document.querySelectorAll('.btn-primary,.btn-outline');

buttons.forEach(btn=>{

    btn.addEventListener('mouseenter',()=>{
        btn.style.boxShadow='0 0 35px rgba(77,163,255,0.45)';
    });

    btn.addEventListener('mouseleave',()=>{
        btn.style.boxShadow='none';
    });

});

</script>

</body>
</html>
