/**
 * ICE Department Website - Main JavaScript
 * Information and Communication Engineering
 */

// ===========================================
// Mobile Menu Toggle
// ===========================================
function toggleMenu() {
    const nav = document.querySelector('.main-nav');
    const menuBtn = document.querySelector('.mobile-menu-btn');
    nav.classList.toggle('active');
    menuBtn.classList.toggle('active');
}

// Close mobile menu when clicking on a link
document.querySelectorAll('.main-nav a').forEach(link => {
    link.addEventListener('click', () => {
        const nav = document.querySelector('.main-nav');
        const menuBtn = document.querySelector('.mobile-menu-btn');
        nav.classList.remove('active');
        menuBtn.classList.remove('active');
    });
});

// ===========================================
// Smooth Scroll for Anchor Links
// ===========================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const headerOffset = 80;
            const elementPosition = target.getBoundingClientRect().top;
            const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// ===========================================
// Stats Counter Animation (FIXED)
// ===========================================
function animateCounter(element) {
    // data-count থেকে number নাও
    const target = parseInt(element.getAttribute('data-count'));
    // data-suffix থেকে suffix নাও (+, %, etc.)
    const suffix = element.getAttribute('data-suffix') || '';

    // NaN হলে skip করো
    if (isNaN(target)) return;

    const duration = 2000;
    const increment = target / (duration / 16);
    let current = 0;

    const updateCounter = () => {
        current += increment;
        if (current < target) {
            element.textContent = Math.floor(current) + suffix;
            requestAnimationFrame(updateCounter);
        } else {
            element.textContent = target + suffix;
        }
    };

    updateCounter();
}

// Intersection Observer for Stats Animation
if (document.querySelector('.stat-number')) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.stat-number').forEach(stat => {
        observer.observe(stat);
    });
}

// ===========================================
// Faculty Filter
// ===========================================
if (document.querySelector('.faculty-filters')) {
    const filterBtns = document.querySelectorAll('.faculty-filters .filter-btn');
    const facultyCards = document.querySelectorAll('.faculty-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');
            facultyCards.forEach(card => {
                const categories = card.getAttribute('data-category');
                if (filter === 'all' || categories.includes(filter)) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeIn 0.5s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

// ===========================================
// Program Tabs
// ===========================================
if (document.querySelector('.program-tabs')) {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const programCards = document.querySelectorAll('.program-card');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const tab = btn.getAttribute('data-tab');
            programCards.forEach(card => {
                const type = card.getAttribute('data-type');
                if (tab === 'all' || type === tab) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeIn 0.5s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

// ===========================================
// Alumni Directory Filter
// ===========================================
if (document.querySelector('.directory-filters')) {
    const filterBtns = document.querySelectorAll('.directory-filters .filter-btn');
    const alumniCards = document.querySelectorAll('.alumni-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');
            alumniCards.forEach(card => {
                const batch = card.getAttribute('data-batch');
                if (filter === 'all' || batch === filter) {
                    card.style.display = 'block';
                    card.style.animation = 'fadeIn 0.5s ease';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

// ===========================================
// FAQ Toggle
// ===========================================
function toggleFaq(element) {
    const faqItem = element.parentElement;
    const allItems = document.querySelectorAll('.faq-item');

    allItems.forEach(item => {
        if (item !== faqItem) {
            item.classList.remove('active');
        }
    });

    faqItem.classList.toggle('active');
}

window.toggleFaq = toggleFaq;

// ===========================================
// Header Scroll Effect
// ===========================================
let lastScroll = 0;
window.addEventListener('scroll', () => {
    const header = document.querySelector('.main-header');
    const currentScroll = window.pageYOffset;

    if (currentScroll > 100) {
        header.style.boxShadow = '0 4px 20px rgba(0,0,0,0.15)';
        header.style.background = 'rgba(26, 54, 93, 0.95)';
        header.style.backdropFilter = 'blur(10px)';
    } else {
        header.style.boxShadow = 'none';
        header.style.background = '#1a365d';
        header.style.backdropFilter = 'none';
    }

    if (currentScroll > lastScroll && currentScroll > 200) {
        header.style.transform = 'translateY(-100%)';
    } else {
        header.style.transform = 'translateY(0)';
    }

    lastScroll = currentScroll;
});

const header = document.querySelector('.main-header');
if (header) {
    header.style.transition = 'transform 0.3s ease, background 0.3s ease, box-shadow 0.3s ease';
}

// ===========================================
// Form Validation
// PHP handles all validation & DB save.
// JS only prevents submit if fields are empty.
// ===========================================
if (document.getElementById('contactForm')) {
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        var name    = document.getElementById('name').value.trim();
        var email   = document.getElementById('email').value.trim();
        var subject = document.getElementById('subject').value;
        var message = document.getElementById('message').value.trim();
        if (!name || !email || !subject || !message) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
        // All valid: form POSTs normally to PHP
    });
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function showAlert(message, type) {
    const formMessage = document.getElementById('formMessage');
    if (formMessage) {
        formMessage.innerHTML = `
            <div class="alert alert-${type}">
                ${message}
            </div>
        `;
        setTimeout(() => {
            formMessage.innerHTML = '';
        }, 5000);
    }
}

// ===========================================
// Scroll Reveal Animation
// ===========================================
const revealElements = document.querySelectorAll('.story-card, .alumni-card, .research-card, .faculty-card, .program-card');

const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('revealed');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1 });

revealElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    revealObserver.observe(el);
});

const style = document.createElement('style');
style.textContent = `
    .revealed {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .mobile-menu-btn.active span:nth-child(1) {
        transform: rotate(45deg) translate(5px, 5px);
    }
    .mobile-menu-btn.active span:nth-child(2) {
        opacity: 0;
    }
    .mobile-menu-btn.active span:nth-child(3) {
        transform: rotate(-45deg) translate(5px, -5px);
    }
    .mobile-menu-btn span {
        transition: all 0.3s ease;
    }
`;
document.head.appendChild(style);

// ===========================================
// Preloader
// ===========================================
window.addEventListener('load', () => {
    document.body.classList.add('loaded');
});

// Console greeting
console.log('%c ICE Department ', 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-size: 24px; padding: 10px 20px; border-radius: 10px;');
console.log('%c Information and Communication Engineering ', 'color: #667eea; font-size: 14px;');
