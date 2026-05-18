'use strict';

// ===== SLIDER =====
class HeroSlider {
    constructor() {
        this.slides = document.querySelectorAll('.slide');
        this.dots   = document.querySelectorAll('.slider-dot');
        this.current = 0;
        this.timer  = null;
        if (this.slides.length) this.init();
    }
    init() {
        this.showSlide(0);
        this.timer = setInterval(() => this.next(), 5000);
        document.querySelectorAll('.slider-dot').forEach((dot, i) => {
            dot.addEventListener('click', () => { this.showSlide(i); this.resetTimer(); });
        });
        const prev = document.querySelector('.slider-prev');
        const next = document.querySelector('.slider-next');
        if (prev) prev.addEventListener('click', () => { this.prev(); this.resetTimer(); });
        if (next) next.addEventListener('click', () => { this.next(); this.resetTimer(); });
    }
    showSlide(idx) {
        this.slides.forEach(s => s.classList.remove('active'));
        this.dots.forEach(d => d.classList.remove('active'));
        this.current = (idx + this.slides.length) % this.slides.length;
        this.slides[this.current].classList.add('active');
        if (this.dots[this.current]) this.dots[this.current].classList.add('active');
    }
    next() { this.showSlide(this.current + 1); }
    prev() { this.showSlide(this.current - 1); }
    resetTimer() { clearInterval(this.timer); this.timer = setInterval(() => this.next(), 5000); }
}

// ===== BURGER MENU =====
function initBurger() {
    const btn = document.getElementById('burgerBtn');
    const nav = document.getElementById('mainNav');
    if (!btn || !nav) return;
    btn.addEventListener('click', () => {
        nav.classList.toggle('open');
        btn.classList.toggle('open');
        document.body.style.overflow = nav.classList.contains('open') ? 'hidden' : '';
    });
    nav.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
        nav.classList.remove('open'); btn.classList.remove('open');
        document.body.style.overflow = '';
    }));
}

// ===== SCROLL ANIMATIONS =====
function initScrollAnim() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('animated'); observer.unobserve(e.target); } });
    }, { threshold: 0.15 });
    document.querySelectorAll('.service-card, .program-card, .pricing-card, .trainer-card, .testimonial-card, .dash-stat')
        .forEach(el => { el.classList.add('anim-elem'); observer.observe(el); });
}

// ===== FORM VALIDATION =====
function initFormValidation() {
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', e => {
            let valid = true;
            form.querySelectorAll('[required]').forEach(field => {
                field.classList.remove('is-invalid');
                if (!field.value.trim()) { field.classList.add('is-invalid'); valid = false; }
                if (field.type === 'email' && field.value && !/^\S+@\S+\.\S+$/.test(field.value)) {
                    field.classList.add('is-invalid'); valid = false;
                }
            });
            if (!valid) { e.preventDefault(); }
        });
    });
}

// ===== COUNTER ANIMATION =====
function animateCounters() {
    document.querySelectorAll('.stat-number[data-count]').forEach(el => {
        const target = parseInt(el.dataset.count);
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = Math.floor(current) + (el.dataset.suffix || '');
            if (current >= target) clearInterval(timer);
        }, 16);
    });
}

// ===== ALERT AUTO-DISMISS =====
function initAlerts() {
    document.querySelectorAll('.alert').forEach(alert => {
        if (!alert.classList.contains('alert-static')) {
            setTimeout(() => { alert.style.opacity = '0'; alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 300); }, 5000);
        }
    });
}

// ===== INIT =====
document.addEventListener('DOMContentLoaded', () => {
    new HeroSlider();
    initBurger();
    initScrollAnim();
    initFormValidation();
    initAlerts();

    const statsSection = document.querySelector('.stats-bar');
    if (statsSection) {
        const obs = new IntersectionObserver(entries => {
            if (entries[0].isIntersecting) { animateCounters(); obs.disconnect(); }
        }, { threshold: 0.5 });
        obs.observe(statsSection);
    }

    // Password strength
    const passInput = document.getElementById('parola');
    if (passInput) {
        passInput.addEventListener('input', () => {
            const val = passInput.value;
            const bar = document.getElementById('passStrengthBar');
            if (!bar) return;
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            const colors = ['#e63946','#f4a261','#fca311','#2dc653'];
            const labels = ['Slabă','Medie','Bună','Puternică'];
            bar.style.width = (score * 25) + '%';
            bar.style.background = colors[score - 1] || '#e63946';
            const label = document.getElementById('passStrengthLabel');
            if (label) label.textContent = labels[score - 1] || '';
        });
    }
});

// CSS injection for animations
const animStyle = document.createElement('style');
animStyle.textContent = `
.anim-elem { opacity: 0; transform: translateY(30px); transition: opacity 0.6s ease, transform 0.6s ease; }
.anim-elem.animated { opacity: 1; transform: none; }
.burger.open span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
.burger.open span:nth-child(2) { opacity: 0; }
.burger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px,-5px); }
.pass-strength { height: 4px; background: #eee; border-radius: 2px; margin-top: 8px; }
.pass-strength-bar { height: 100%; border-radius: 2px; transition: all 0.3s ease; width: 0; }
`;
document.head.appendChild(animStyle);