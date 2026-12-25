// Mobile navigation
const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');
const navOverlay = document.getElementById('navOverlay');

function openMobileMenu() {
  navLinks.classList.add('open');
  menuToggle.classList.add('open');
  menuToggle.setAttribute('aria-expanded', 'true');
  if (navOverlay) navOverlay.classList.add('active');
  document.body.classList.add('menu-open');
}

function closeMobileMenu() {
  navLinks.classList.remove('open');
  menuToggle.classList.remove('open');
  menuToggle.setAttribute('aria-expanded', 'false');
  if (navOverlay) navOverlay.classList.remove('active');
  document.body.classList.remove('menu-open');
}

function toggleMobileMenu() {
  if (navLinks.classList.contains('open')) {
    closeMobileMenu();
  } else {
    openMobileMenu();
  }
}

if (menuToggle) {
  menuToggle.addEventListener('click', (e) => {
    e.stopPropagation();
    toggleMobileMenu();
  });
}

if (navOverlay) {
  navOverlay.addEventListener('click', closeMobileMenu);
}

document.querySelectorAll('.nav-link, .nav-cta').forEach(link => {
  link.addEventListener('click', closeMobileMenu);
});

// Click outside to close mobile navigation
document.addEventListener('click', (e) => {
  if (navLinks && navLinks.classList.contains('open')) {
    if (!navLinks.contains(e.target) && !menuToggle.contains(e.target)) {
      closeMobileMenu();
    }
  }
});

// Escape key to close mobile navigation
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && navLinks && navLinks.classList.contains('open')) {
    closeMobileMenu();
  }
});

// Auto close when resized to desktop breakpoint
window.addEventListener('resize', () => {
  if (window.innerWidth > 820 && navLinks && navLinks.classList.contains('open')) {
    closeMobileMenu();
  }
});

// Reveal elements on scroll
const revealObserver = new IntersectionObserver((entries, observer) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// Animated role text
const typingElement = document.getElementById('typingText');
const rolesFromData = typingElement && typingElement.dataset.roles 
  ? typingElement.dataset.roles.split(',').map(s => s.trim()).filter(Boolean) 
  : null;
const roles = (rolesFromData && rolesFromData.length > 0) 
  ? rolesFromData 
  : ['Web Developer', 'Full Stack Developer', 'Problem Solver'];
let roleIndex = 0, charIndex = roles[0].length, deleting = true;
function typeRole() {
  const current = roles[roleIndex];
  if (deleting) {
    charIndex--;
    typingElement.textContent = current.slice(0, Math.max(0, charIndex));
    if (charIndex <= 0) {
      deleting = false;
      roleIndex = (roleIndex + 1) % roles.length;
      setTimeout(typeRole, 350);
      return;
    }
  } else {
    const next = roles[roleIndex];
    charIndex++;
    typingElement.textContent = next.slice(0, charIndex);
    if (charIndex >= next.length) {
      deleting = true;
      setTimeout(typeRole, 1500);
      return;
    }
  }
  setTimeout(typeRole, deleting ? 55 : 95);
}
setTimeout(typeRole, 1800);

// Project category filter
const filterButtons = document.querySelectorAll('.filter-btn');
const projectCards = document.querySelectorAll('.project-card');
filterButtons.forEach(button => {
  button.addEventListener('click', () => {
    filterButtons.forEach(item => item.classList.remove('active'));
    button.classList.add('active');
    const filter = button.dataset.filter;
    projectCards.forEach(card => {
      const visible = filter === 'all' || card.dataset.category === filter;
      card.classList.toggle('hidden', !visible);
    });
  });
});

// Scroll progress, back-to-top and active navigation
const progress = document.getElementById('scrollProgress');
const backTop = document.getElementById('backTop');
const sections = [...document.querySelectorAll('main section[id]')];
function onScroll() {
  const scrollable = document.documentElement.scrollHeight - window.innerHeight;
  progress.style.width = `${scrollable > 0 ? (window.scrollY / scrollable) * 100 : 0}%`;
  backTop.classList.toggle('show', window.scrollY > 500);
  let current = 'home';
  sections.forEach(section => {
    if (window.scrollY >= section.offsetTop - 160) current = section.id;
  });
  document.querySelectorAll('.nav-link').forEach(link => {
    link.classList.toggle('active', link.getAttribute('href') === `#${current}`);
  });
}
window.addEventListener('scroll', onScroll, { passive: true });
onScroll();
backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

// Current year
document.getElementById('year').textContent = new Date().getFullYear();
