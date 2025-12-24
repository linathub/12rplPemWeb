<?php
$kalimat = "Alhamdulillah saya berkesempatan belajar bahasa PHP";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ucapan Syukur</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background: radial-gradient(#f0faff, #d0e8f2);
      height: 100vh;
      overflow: hidden;
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      position: relative;
    }

    .card {
      background: #ffffffcc;
      backdrop-filter: blur(10px);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      text-align: center;
      max-width: 500px;
      z-index: 2;
    }

    .emoji {
      font-size: 2.5rem;
      margin-bottom: 10px;
      animation: popIn 1s ease forwards;
    }

    .card h1 {
      font-size: 1.8rem;
      color: #0d6efd;
      margin-bottom: 20px;
      opacity: 0;
      animation: fadeIn 1s ease forwards;
      animation-delay: 0.5s;
    }

    .kalimat {
      font-size: 1.2rem;
      color: #333;
      display: inline-block;
    }

    /* Firework Container */
    .firework {
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
      width: 6px;
      height: 6px;
      background: #ff4081;
      animation: explode 1s ease-out forwards;
    }

    @keyframes popIn {
      from {
        transform: scale(0);
        opacity: 0;
      }
      to {
        transform: scale(1);
        opacity: 1;
      }
    }

    @keyframes fadeIn {
      to {
        opacity: 1;
      }
    }

    @keyframes explode {
      0% {
        transform: scale(0.5);
        opacity: 1;
      }
      100% {
        transform: scale(3);
        opacity: 0;
      }
    }
  </style>
</head>
<body>

<div class="card">
  <h1>Refleksi</h1>
  <p class="kalimat" id="typing"></p>
</div>

<script>
  // Kalimat dari PHP
  const kalimat = "<?php echo addslashes($kalimat); ?>";
  const typingEl = document.getElementById("typing");
  let index = 0;

  function ketikHuruf() {
    if (index < kalimat.length) {
      typingEl.textContent += kalimat[index];
      index++;
      setTimeout(ketikHuruf, 70); // kecepatan ketik
    }
  }

  // Jalankan pengetikan
  ketikHuruf();

  // Firework generator
  function randomFirework() {
    const fw = document.createElement('div');
    fw.className = 'firework';
    fw.style.left = Math.random() * 100 + 'vw';
    fw.style.top = Math.random() * 100 + 'vh';
    fw.style.background = `hsl(${Math.random() * 360}, 100%, 60%)`;
    fw.style.width = fw.style.height = Math.random() * 10 + 5 + 'px';

    document.body.appendChild(fw);

    setTimeout(() => {
      fw.remove();
    }, 1000);
  }

  // Munculkan kembang api terus-menerus
  setInterval(randomFirework, 300);
</script>

</body>
</html>
