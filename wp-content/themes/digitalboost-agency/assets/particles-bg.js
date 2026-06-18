/* ==============================
   PARTICULES ANIMÉES — DigitalBoost Agency
   Fichier : assets/particles-bg.js
   Usage : injecté automatiquement dans toute section .page-hero
============================== */

(function () {
  "use strict";

  function initParticles(canvas) {
    const ctx = canvas.getContext("2d");
    let particles = [];
    let width, height;
    let animationId;

    const CONFIG = {
      particleCount: 70,
      particleColor: "rgba(212, 175, 100, 0.55)",   // doré discret
      lineColor: "rgba(212, 175, 100, 0.15)",
      lineDistance: 130,
      particleSize: 2,
      speed: 0.3,
      accentEvery: 11,                               // 1 particule sur 11 en champagne plus lumineux
      accentColor: "rgba(232, 200, 140, 0.85)"
    };

    function resize() {
      const rect = canvas.parentElement.getBoundingClientRect();
      width = canvas.width = rect.width;
      height = canvas.height = rect.height;
    }

    function createParticles() {
      particles = [];
      for (let i = 0; i < CONFIG.particleCount; i++) {
        particles.push({
          x: Math.random() * width,
          y: Math.random() * height,
          vx: (Math.random() - 0.5) * CONFIG.speed,
          vy: (Math.random() - 0.5) * CONFIG.speed,
          isAccent: i % CONFIG.accentEvery === 0
        });
      }
    }

    function step() {
      ctx.clearRect(0, 0, width, height);

      // Mise à jour positions
      for (let p of particles) {
        p.x += p.vx;
        p.y += p.vy;

        if (p.x < 0 || p.x > width) p.vx *= -1;
        if (p.y < 0 || p.y > height) p.vy *= -1;
      }

      // Lignes de connexion
      for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
          const a = particles[i];
          const b = particles[j];
          const dx = a.x - b.x;
          const dy = a.y - b.y;
          const dist = Math.sqrt(dx * dx + dy * dy);

          if (dist < CONFIG.lineDistance) {
            const opacity = 1 - dist / CONFIG.lineDistance;
            ctx.strokeStyle = CONFIG.lineColor.replace(
              /[\d.]+\)$/,
              opacity * 0.4 + ")"
            );
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(a.x, a.y);
            ctx.lineTo(b.x, b.y);
            ctx.stroke();
          }
        }
      }

      // Points
      for (let p of particles) {
        ctx.beginPath();
        ctx.arc(p.x, p.y, CONFIG.particleSize, 0, Math.PI * 2);
        ctx.fillStyle = p.isAccent ? CONFIG.accentColor : CONFIG.particleColor;
        ctx.fill();
      }

      animationId = requestAnimationFrame(step);
    }

    resize();
    createParticles();
    step();

    window.addEventListener("resize", function () {
      cancelAnimationFrame(animationId);
      resize();
      createParticles();
      step();
    });

    // Pause l'animation si l'onglet n'est pas visible (perf)
    document.addEventListener("visibilitychange", function () {
      if (document.hidden) {
        cancelAnimationFrame(animationId);
      } else {
        step();
      }
    });
  }

  function setupAllPageHeroes() {
    const heroes = document.querySelectorAll(".page-hero");

    heroes.forEach(function (hero) {
      // Évite de dupliquer si déjà initialisé
      if (hero.querySelector(".particles-canvas")) return;

      hero.classList.add("page-hero-particles");

      const canvas = document.createElement("canvas");
      canvas.className = "particles-canvas";
      hero.insertBefore(canvas, hero.firstChild);

      initParticles(canvas);
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", setupAllPageHeroes);
  } else {
    setupAllPageHeroes();
  }
})();