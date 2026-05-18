<?php
$projectName = "Nova AI";
$email = "yourmail@gmail.com";
$phone = "+8801XXXXXXXXX";
$location = "Bangladesh";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $projectName; ?></title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#020617;
    color:white;
    overflow-x:hidden;
}

header{
    width:100%;
    padding:20px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:fixed;
    top:0;
    z-index:1000;
    backdrop-filter:blur(12px);
    background:rgba(0,0,0,0.4);
    border-bottom:1px solid rgba(255,255,255,0.08);
}

.logo{
    font-size:32px;
    font-weight:700;
    color:#4f9cff;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:30px;
    transition:0.3s;
}

nav a:hover{
    color:#4f9cff;
}

.nav-btn{
    padding:12px 25px;
    border-radius:10px;
    background:linear-gradient(45deg,#4f46e5,#3b82f6);
    color:white;
}

.hero{
    min-height:100vh;
    padding:140px 8%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:50px;
    background:
    radial-gradient(circle at top left,#1d4ed8 0%,transparent 30%),
    radial-gradient(circle at bottom right,#7c3aed 0%,transparent 30%),
    #020617;
}

.hero-text{
    flex:1;
}

.tag{
    display:inline-block;
    padding:10px 18px;
    border-radius:30px;
    background:rgba(79,156,255,0.15);
    color:#60a5fa;
    margin-bottom:25px;
    border:1px solid rgba(96,165,250,0.2);
}

.hero h1{
    font-size:75px;
    line-height:1.1;
    margin-bottom:25px;
}

.hero h1 span{
    color:#4f9cff;
}

.hero p{
    color:#cbd5e1;
    line-height:1.9;
    font-size:20px;
    margin-bottom:40px;
    max-width:650px;
}

.hero-buttons{
    display:flex;
    gap:20px;
    margin-bottom:35px;
}

.btn{
    padding:16px 35px;
    border-radius:14px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}

.primary-btn{
    background:linear-gradient(45deg,#7c3aed,#3b82f6);
    color:white;
    box-shadow:0 0 30px rgba(59,130,246,0.4);
}

.secondary-btn{
    border:1px solid rgba(255,255,255,0.15);
    color:white;
}

.btn:hover{
    transform:translateY(-5px);
}

.hero-info{
    display:flex;
    gap:30px;
    flex-wrap:wrap;
}

.hero-image{
    flex:1;
    display:flex;
    justify-content:center;
}

.robot-box{
    width:500px;
    height:500px;
    border-radius:50%;
    background:radial-gradient(circle,#111827,#020617);
    border:2px solid rgba(79,156,255,0.2);
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 0 80px rgba(59,130,246,0.25);
}

.robot{
    font-size:220px;
    animation:float 4s ease-in-out infinite;
}

@keyframes float{
    0%{transform:translateY(0px);}
    50%{transform:translateY(-20px);}
    100%{transform:translateY(0px);}
}

.features{
    padding:120px 8%;
    background:#07111f;
}

.section-title{
    text-align:center;
    font-size:50px;
    margin-bottom:70px;
}

.section-title span{
    color:#4f9cff;
}

.feature-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:30px;
}

.card{
    background:linear-gradient(180deg,#111827,#0f172a);
    padding:35px;
    border-radius:25px;
    border:1px solid rgba(255,255,255,0.08);
    transition:0.4s;
}

.card:hover{
    transform:translateY(-10px);
    box-shadow:0 0 35px rgba(59,130,246,0.2);
}

.card-icon{
    font-size:55px;
    margin-bottom:20px;
}

.card h3{
    font-size:28px;
    margin-bottom:15px;
    color:#60a5fa;
}

.card p{
    color:#cbd5e1;
    line-height:1.8;
}

.about{
    padding:120px 8%;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
    align-items:center;
    background:#020617;
}

.about-box{
    height:400px;
    border-radius:30px;
    background:linear-gradient(145deg,#111827,#1e293b);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:150px;
}

.about-text h2{
    font-size:50px;
    margin-bottom:25px;
}

.about-text h2 span{
    color:#4f9cff;
}

.about-text p{
    color:#cbd5e1;
    line-height:1.9;
    font-size:19px;
    margin-bottom:35px;
}

.stats{
    padding:80px 8%;
    background:#07111f;
}

.stats-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
}

.stat-card{
    background:#111827;
    padding:40px;
    text-align:center;
    border-radius:25px;
}

.stat-card h2{
    font-size:42px;
    color:#60a5fa;
}

footer{
    background:#020617;
    padding:60px 8%;
}

.footer-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:40px;
}

.footer-grid h3{
    margin-bottom:20px;
    color:#4f9cff;
}

.footer-grid p,
.footer-grid a{
    color:#cbd5e1;
    text-decoration:none;
    display:block;
    margin-bottom:12px;
}

.copy{
    text-align:center;
    margin-top:40px;
    color:#94a3b8;
}

@media(max-width:992px){

    .hero{
        flex-direction:column;
        text-align:center;
    }

    .hero-buttons{
        justify-content:center;
    }

    .hero-info{
        justify-content:center;
    }

    .about{
        grid-template-columns:1fr;
        text-align:center;
    }

    .hero h1{
        font-size:50px;
    }

    .robot-box{
        width:350px;
        height:350px;
    }

    .robot{
        font-size:150px;
    }
}

@media(max-width:768px){

    nav{
        display:none;
    }

    .hero h1{
        font-size:42px;
    }

    .section-title{
        font-size:38px;
    }
}

</style>

</head>

<body>

<header>

<div class="logo">
<?php echo $projectName; ?>
</div>

<nav>
<a href="#">Home</a>
<a href="#">Features</a>
<a href="#">About</a>
<a href="#">Contact</a>
<a href="#" class="nav-btn">Get Started</a>
</nav>

</header>

<section class="hero">

<div class="hero-text">

<div class="tag">
AI POWERED ASSISTANT
</div>

<h1>
Smart AI Chatbot <br>
For <span>Everyone</span>
</h1>

<p>
<?php echo $projectName; ?> is an intelligent chatbot platform designed
to assist users in real-time with smart conversations,
automation, voice support, and modern AI interaction.
</p>

<div class="hero-buttons">

<a href="#" class="btn primary-btn">
Launch Chatbot
</a>

<a href="#" class="btn secondary-btn">
Learn More
</a>

</div>

<div class="hero-info">

<div>⚡ Fast Response</div>
<div>🔒 Secure & Private</div>
<div>🕒 24/7 Availability</div>

</div>

</div>

<div class="hero-image">

<div class="robot-box">

<div class="robot">
🤖
</div>

</div>

</div>

</section>

<section class="features">

<h2 class="section-title">
Powerful <span>Features</span>
</h2>

<div class="feature-grid">

<div class="card">
<div class="card-icon">💬</div>
<h3>AI Conversation</h3>
<p>Human-like AI conversation system.</p>
</div>

<div class="card">
<div class="card-icon">🎤</div>
<h3>Voice Assistant</h3>
<p>Interact with AI using voice commands.</p>
</div>

<div class="card">
<div class="card-icon">⚡</div>
<h3>Fast Performance</h3>
<p>Ultra-fast response speed and smart interaction.</p>
</div>

</div>

</section>

<section class="about">

<div class="about-box">
🧠
</div>

<div class="about-text">

<h2>
About <span><?php echo $projectName; ?></span>
</h2>

<p>
<?php echo $projectName; ?> is a futuristic AI chatbot
developed using PHP, HTML, CSS, and JavaScript.
This Final Year Project focuses on intelligent communication
and automation technologies.
</p>

<a href="#" class="btn primary-btn">
Read More
</a>

</div>

</section>

<section class="stats">

<div class="stats-grid">

<div class="stat-card">
<h2>1200+</h2>
<p>Happy Users</p>
</div>

<div class="stat-card">
<h2>25K+</h2>
<p>Conversations</p>
</div>

<div class="stat-card">
<h2>98%</h2>
<p>Satisfaction</p>
</div>

<div class="stat-card">
<h2>99.9%</h2>
<p>Uptime</p>
</div>

</div>

</section>

<footer>

<div class="footer-grid">

<div>
<h3><?php echo $projectName; ?></h3>
<p>
Modern AI chatbot system for smart communication.
</p>
</div>

<div>
<h3>Quick Links</h3>
<a href="#">Home</a>
<a href="#">Features</a>
<a href="#">About</a>
<a href="#">Contact</a>
</div>

<div>
<h3>Contact</h3>
<p>📧 <?php echo $email; ?></p>
<p>📱 <?php echo $phone; ?></p>
<p>📍 <?php echo $location; ?></p>
</div>

</div>

<div class="copy">
© 2026 <?php echo $projectName; ?> | Final Year Project
</div>

</footer>

</body>
</html>
