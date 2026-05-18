<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NovaAI - AI Chatbot</title>

<!-- Tailwind CDN -->
<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gradient-to-br from-black via-slate-900 to-black text-white">

<!-- NAVBAR -->
<header class="flex justify-between items-center px-8 py-5 border-b border-white/10">
  <h1 class="text-2xl font-bold text-cyan-400">NovaAI</h1>

  <div class="hidden md:flex gap-8 text-gray-300">
    <a href="#features" class="hover:text-cyan-400">Features</a>
    <a href="#pricing" class="hover:text-cyan-400">Pricing</a>
    <a href="#contact" class="hover:text-cyan-400">Contact</a>
  </div>

  <button class="bg-cyan-400 text-black px-5 py-2 rounded-xl font-bold">
    Get Started
  </button>
</header>

<!-- HERO -->
<section class="text-center px-6 py-24">

  <h1 class="text-5xl md:text-7xl font-black leading-tight">
    Build Smart <span class="text-cyan-400">AI Chatbots</span>
  </h1>

  <p class="text-gray-400 mt-6 max-w-2xl mx-auto">
    Create powerful AI chatbot systems for customer support, automation, and business growth.
  </p>

  <div class="mt-8 flex justify-center gap-4">
    <button class="bg-cyan-400 text-black px-8 py-4 rounded-2xl font-bold">
      Start Free
    </button>

    <button class="border border-white/20 px-8 py-4 rounded-2xl">
      Watch Demo
    </button>
  </div>

</section>

<!-- FEATURES -->
<section id="features" class="px-6 py-20 max-w-6xl mx-auto">

<h2 class="text-4xl font-bold text-center mb-12">Features</h2>

<div class="grid md:grid-cols-3 gap-6">

<?php
$features = [
  ["AI Replies", "Smart human-like responses"],
  ["Fast System", "Ultra fast chatbot engine"],
  ["Automation", "24/7 auto support system"],
  ["Analytics", "Track user activity"],
  ["Integration", "Website + App connect"],
  ["Security", "Secure AI system"]
];

foreach($features as $f){
?>

<div class="bg-white/5 border border-white/10 p-6 rounded-2xl hover:border-cyan-400 transition">

  <div class="text-3xl mb-3">✨</div>

  <h3 class="text-xl font-bold"><?php echo $f[0]; ?></h3>
  <p class="text-gray-400 mt-2"><?php echo $f[1]; ?></p>

</div>

<?php } ?>

</div>
</section>

<!-- PRICING -->
<section id="pricing" class="px-6 py-20 max-w-6xl mx-auto">

<h2 class="text-4xl font-bold text-center mb-12">Pricing</h2>

<div class="grid md:grid-cols-3 gap-6">

<?php
$plans = [
  ["Starter", "$19", ["1 Bot","5K Messages","Basic Support"]],
  ["Pro", "$49", ["5 Bots","50K Messages","Priority Support"]],
  ["Enterprise", "$99", ["Unlimited Bots","Unlimited Messages","24/7 Support"]]
];

foreach($plans as $p){
?>

<div class="bg-white/5 border border-white/10 p-6 rounded-2xl">

  <h3 class="text-2xl font-bold"><?php echo $p[0]; ?></h3>
  <p class="text-cyan-400 text-3xl font-black mt-3"><?php echo $p[1]; ?></p>

  <ul class="mt-4 text-gray-300 space-y-2">
    <?php foreach($p[2] as $item){ ?>
      <li>✔ <?php echo $item; ?></li>
    <?php } ?>
  </ul>

  <button class="mt-6 w-full bg-cyan-400 text-black py-3 rounded-xl font-bold">
    Choose Plan
  </button>

</div>

<?php } ?>

</div>
</section>

<!-- CTA -->
<section class="text-center py-20 bg-cyan-400/10 border-y border-cyan-400/20">

<h2 class="text-4xl font-black">Start Your AI Chatbot Today</h2>

<p class="text-gray-400 mt-4">No coding needed. Just launch your AI system.</p>

<button class="mt-6 bg-cyan-400 text-black px-10 py-4 rounded-2xl font-bold">
Start Now
</button>

</section>

<!-- FOOTER -->
<footer id="contact" class="text-center py-10 text-gray-500">
© 2026 NovaAI. All rights reserved.
</footer>

</body>
</html>
