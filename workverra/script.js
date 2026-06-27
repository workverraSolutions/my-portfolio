/* =========================================
   WORKVERRA SOLUTIONS — MAIN SCRIPT
   ========================================= */

$(document).ready(function () {


  /* ===== PAGE LOADER ===== */
  setTimeout(() => {
    $('#loader').addClass('hidden');
  }, 1800); 

  /* ===== NAVBAR SCROLL ===== */
  $(window).on('scroll', function () {
    if ($(this).scrollTop() > 60) {
      $('#mainNav').addClass('scrolled');
      $('#backToTop').addClass('visible');
    } else {
      $('#mainNav').removeClass('scrolled');
      $('#backToTop').removeClass('visible');
    }
    // Float button visibility
    if ($(this).scrollTop() > 300) {
      $('#floatContact').addClass('visible');
    } else {
      $('#floatContact').removeClass('visible');
    }
    revealOnScroll();
  });

  /* ===== BACK TO TOP ===== */
  $('#backToTop').on('click', function () {
    $('html, body').animate({ scrollTop: 0 }, 600);
  });

  /* ===== HAMBURGER / MOBILE MENU ===== */
  $('#hamburger').on('click', function () {
    $('#mobileOverlay').addClass('open');
    $('body').css('overflow', 'hidden');
  });
  $('#closeMobile').on('click', closeMobileMenu);
  $('.mob-link').on('click', function () {
    closeMobileMenu();
    const target = $(this).attr('href');
    setTimeout(() => {
      $('html, body').animate({ scrollTop: $(target).offset().top - 80 }, 700);
    }, 300);
    return false;
  });
  function closeMobileMenu() {
    $('#mobileOverlay').removeClass('open');
    $('body').css('overflow', '');
  }

  /* ===== SMOOTH SCROLL ===== */
  $('a[href^="#"]').not('.mob-link').on('click', function (e) {
    const target = $(this).attr('href');
    if (target.length > 1 && $(target).length) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: $(target).offset().top - 80 }, 700);
    }
  });

  /* ===== RIPPLE EFFECT ===== */
  $(document).on('click', '.ripple', function (e) {
    const btn = $(this);
    const circle = $('<span class="ripple-circle"></span>');
    const d = Math.max(btn.outerWidth(), btn.outerHeight());
    const x = e.pageX - btn.offset().left - d / 2;
    const y = e.pageY - btn.offset().top - d / 2;
    circle.css({ width: d, height: d, left: x, top: y });
    btn.append(circle);
    setTimeout(() => circle.remove(), 700);
  });

  /* ===== REVEAL ON SCROLL ===== */
  function revealOnScroll() {
    const windowBottom = $(window).scrollTop() + $(window).height();
    $('.reveal').each(function (i) {
      if ($(this).offset().top < windowBottom - 60) {
        const el = $(this);
        setTimeout(() => el.addClass('visible'), i * 80);
      }
    });
  }
  revealOnScroll();

  /* ===== STATS COUNTER ===== */
  let counted = false;
  function startCounter() {
    if (counted) return;
    const statsTop = $('#stats').offset().top;
    if ($(window).scrollTop() + $(window).height() > statsTop + 100) {
      counted = true;
      $('.stat-num').each(function () {
        const $el = $(this);
        const target = parseInt($el.data('target'));
        let start = 0;
        const duration = 2000;
        const step = target / (duration / 16);
        const timer = setInterval(function () {
          start += step;
          if (start >= target) {
            $el.text(target);
            clearInterval(timer);
          } else {
            $el.text(Math.floor(start));
          }
        }, 16);
      });
    }
  }
  $(window).on('scroll', startCounter);
  startCounter();

  /* ===== PROJECTS CAROUSEL ===== */
  let projectIndex = 0;
  const projectCards = $('.project-card');
  const visibleCards = () => $(window).width() < 576 ? 1 : $(window).width() < 992 ? 2 : 3;
  const cardWidth = () => ($('.projects-carousel').outerWidth() + 24) / visibleCards();

  function updateCarousel() {
    const maxIndex = Math.max(0, projectCards.length - visibleCards());
    if (projectIndex > maxIndex) projectIndex = 0;
    if (projectIndex < 0) projectIndex = maxIndex;
    $('#projectsCarousel').css('transform', `translateX(-${projectIndex * cardWidth()}px)`);
    $('#projectsCarousel').css('transition', 'transform 0.5s cubic-bezier(0.4,0,0.2,1)');
    $('#projectsCarousel').css('display', 'flex');
  }
  $('#nextBtn').on('click', function () { projectIndex++; updateCarousel(); });
  $('#prevBtn').on('click', function () { projectIndex--; updateCarousel(); });
  updateCarousel();
  setInterval(() => { projectIndex++; updateCarousel(); }, 4000);

  /* ===== TESTIMONIALS SLIDER ===== */
  let testiIndex = 0;
  const testiCards = $('.testimonial-card');
  const numTesti = testiCards.length;

  // Create dots
  for (let i = 0; i < numTesti; i++) {
    $('#testiDots').append(`<div class="testi-dot ${i === 0 ? 'active' : ''}" data-idx="${i}"></div>`);
  }

  function goToTesti(idx) {
    testiIndex = idx;
    $('#testimonialsWrap').css('transform', `translateX(-${idx * 100}%)`);
    $('#testimonialsWrap').css('transition', 'transform 0.5s cubic-bezier(0.4,0,0.2,1)');
    $('#testimonialsWrap').css('flex-wrap', 'nowrap');
    $('.testi-dot').removeClass('active');
    $(`.testi-dot[data-idx="${idx}"]`).addClass('active');
  }

  $(document).on('click', '.testi-dot', function () {
    goToTesti(parseInt($(this).data('idx')));
  });

  setInterval(() => {
    testiIndex = (testiIndex + 1) % numTesti;
    goToTesti(testiIndex);
  }, 5000);

  /* ===== THEME TOGGLE ===== */
  const savedTheme = localStorage.getItem('wv-theme') || 'dark';
  applyTheme(savedTheme);

  $('#themeToggle').on('click', function () {
    const current = $('html').attr('data-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    applyTheme(next);
    localStorage.setItem('wv-theme', next);
  });


  /* ===== FLOATING CONTACT BUTTON ===== */
  $('#floatContact').on('click', function () {
    $('#contactModal').addClass('open');
    $('body').css('overflow', 'hidden');
  });
  $('#closeModal').on('click', function () {
    $('#contactModal').removeClass('open');
    $('body').css('overflow', '');
  });
  $('#contactModal').on('click', function (e) {
    if ($(e.target).is('#contactModal')) {
      $(this).removeClass('open');
      $('body').css('overflow', '');
    }
  });

  /* ===== CONTACT FORM AJAX ===== */
  function handleFormSubmit(formEl, successHandler) {
    formEl.on('submit', function (e) {
      e.preventDefault();
      const btn = formEl.find('button[type=submit]');
      const originalText = btn.html();
      btn.html('<i class="fas fa-spinner fa-spin me-2"></i>Sending...').prop('disabled', true);

      $.ajax({
        url: formEl.attr('action'),
        method: 'POST',
        data: formEl.serialize(),
        success: function (res) {
          try {
            const data = JSON.parse(res);
            if (data.success) {
              successHandler();
              formEl[0].reset();
            } else {
              alert(data.message || 'Something went wrong.');
            }
          } catch (err) {
            successHandler(); // fallback
          }
        },
        error: function () {
          alert('Network error. Please try again.');
        },
        complete: function () {
          btn.html(originalText).prop('disabled', false);
        }
      });
    });
  }

  handleFormSubmit($('#contactForm'), function () {
    $('#contactForm').hide();
    $('#formSuccess').show();
    setTimeout(() => {
      $('#formSuccess').hide();
      $('#contactForm').show();
    }, 5000);
  });

  handleFormSubmit($('#quickForm'), function () {
    $('#contactModal').removeClass('open');
    $('body').css('overflow', '');
    // Show toast
    showToast('Message sent! We\'ll contact you soon.');
  });

  /* ===== TOAST NOTIFICATION ===== */
  function showToast(msg) {
    const toast = $(`
      <div class="wv-toast">
        <i class="fas fa-check-circle me-2"></i>${msg}
      </div>
    `);
    $('body').append(toast);
    setTimeout(() => toast.addClass('visible'), 10);
    setTimeout(() => { toast.removeClass('visible'); setTimeout(() => toast.remove(), 400); }, 3500);
  }

  // Toast CSS injected dynamically
  $('<style>').text(`
    .wv-toast {
      position: fixed; bottom: 32px; left: 50%; transform: translateX(-50%) translateY(20px);
      background: linear-gradient(135deg, #0a2540, #05152a);
      border: 1px solid var(--neon-blue);
      color: var(--neon-blue);
      padding: 14px 28px; border-radius: 8px;
      font-family: var(--font-display); font-size: 0.8rem; letter-spacing: 1px;
      z-index: 99999; opacity: 0;
      box-shadow: 0 0 30px rgba(0,198,255,0.3);
      transition: all 0.4s;
    }
    .wv-toast.visible { opacity: 1; transform: translateX(-50%) translateY(0); }
  `).appendTo('head');

  /* ===== PARTICLE CANVAS ===== */
  const canvas = document.getElementById('particleCanvas');
  if (canvas) {
    const ctx = canvas.getContext('2d');
    let particles = [];

    function resizeCanvas() {
      canvas.width = canvas.offsetWidth;
      canvas.height = canvas.offsetHeight;
    }
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    class Particle {
      constructor() { this.reset(); }
      reset() {
        this.x = Math.random() * canvas.width;
        this.y = Math.random() * canvas.height;
        this.vx = (Math.random() - 0.5) * 0.4;
        this.vy = (Math.random() - 0.5) * 0.4;
        this.radius = Math.random() * 1.5 + 0.3;
        this.alpha = Math.random() * 0.6 + 0.1;
        this.color = Math.random() > 0.7 ? '247,151,30' : '0,198,255';
      }
      update() {
        this.x += this.vx; this.y += this.vy;
        if (this.x < 0 || this.x > canvas.width) this.vx *= -1;
        if (this.y < 0 || this.y > canvas.height) this.vy *= -1;
      }
      draw() {
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(${this.color},${this.alpha})`;
        ctx.fill();
      }
    }

    const COUNT = Math.min(120, Math.floor((canvas.width * canvas.height) / 10000));
    for (let i = 0; i < COUNT; i++) particles.push(new Particle());

    function connectParticles() {
      for (let i = 0; i < particles.length; i++) {
        for (let j = i + 1; j < particles.length; j++) {
          const dx = particles[i].x - particles[j].x;
          const dy = particles[i].y - particles[j].y;
          const dist = Math.sqrt(dx * dx + dy * dy);
          if (dist < 100) {
            ctx.beginPath();
            ctx.strokeStyle = `rgba(0,198,255,${0.08 * (1 - dist / 100)})`;
            ctx.lineWidth = 0.5;
            ctx.moveTo(particles[i].x, particles[i].y);
            ctx.lineTo(particles[j].x, particles[j].y);
            ctx.stroke();
          }
        }
      }
    }

    function animateParticles() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      particles.forEach(p => { p.update(); p.draw(); });
      connectParticles();
      requestAnimationFrame(animateParticles);
    }
    animateParticles();
  }

  /* ===== ACTIVE NAV LINK ON SCROLL ===== */
  $(window).on('scroll', function () {
    const scrollPos = $(this).scrollTop() + 100;
    $('section[id]').each(function () {
      if ($(this).offset().top <= scrollPos && $(this).offset().top + $(this).outerHeight() > scrollPos) {
        const id = $(this).attr('id');
        $('.nav-link').removeClass('active');
        $(`.nav-link[href="#${id}"]`).addClass('active');
      }
    });
  });

  /* ===== WINDOW RESIZE ===== */
  $(window).on('resize', function () {
    updateCarousel();
  });

});

document.body.style.cursor = "none";

document.querySelectorAll('*').forEach(el=>{
  el.style.cursor='auto';
});
document.body.style.cursor='auto';