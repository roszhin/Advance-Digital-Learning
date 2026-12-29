// landing.js - Premium AI SaaS Interactions

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Aurora Canvas - Floating Glowing Orbs & Particles
    const canvas = document.getElementById('aurora-canvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let width = canvas.width = window.innerWidth;
        let height = canvas.height = window.innerHeight;

        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        });

        // Orbs
        const orbs = [];
        for(let i=0; i<3; i++) {
            orbs.push({
                x: Math.random() * width,
                y: Math.random() * height,
                radius: Math.random() * 200 + 200,
                vx: (Math.random() - 0.5) * 0.5,
                vy: (Math.random() - 0.5) * 0.5,
                color: `rgba(168, 85, 247, ${Math.random() * 0.15 + 0.05})`
            });
        }

        // Particles
        const particles = [];
        for(let i=0; i<50; i++) {
            particles.push({
                x: Math.random() * width,
                y: Math.random() * height,
                radius: Math.random() * 2,
                vx: (Math.random() - 0.5) * 0.2,
                vy: (Math.random() - 0.5) * 0.2,
                alpha: Math.random() * 0.5 + 0.1
            });
        }

        function draw() {
            ctx.clearRect(0, 0, width, height);

            // Draw Orbs
            orbs.forEach(orb => {
                orb.x += orb.vx;
                orb.y += orb.vy;

                if(orb.x < -orb.radius || orb.x > width + orb.radius) orb.vx *= -1;
                if(orb.y < -orb.radius || orb.y > height + orb.radius) orb.vy *= -1;

                const grad = ctx.createRadialGradient(orb.x, orb.y, 0, orb.x, orb.y, orb.radius);
                grad.addColorStop(0, orb.color);
                grad.addColorStop(1, 'rgba(0,0,0,0)');
                
                ctx.fillStyle = grad;
                ctx.beginPath();
                ctx.arc(orb.x, orb.y, orb.radius, 0, Math.PI * 2);
                ctx.fill();
            });

            // Draw Particles
            ctx.fillStyle = '#ffffff';
            particles.forEach(p => {
                p.x += p.vx;
                p.y += p.vy;

                if(p.x < 0) p.x = width;
                if(p.x > width) p.x = 0;
                if(p.y < 0) p.y = height;
                if(p.y > height) p.y = 0;

                ctx.globalAlpha = p.alpha;
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                ctx.fill();
            });
            ctx.globalAlpha = 1.0;

            requestAnimationFrame(draw);
        }
        draw();
    }

    // 2. Mouse Parallax for Dashboard Mockup
    const mockup = document.querySelector('.mockup-main');
    if (mockup) {
        document.addEventListener('mousemove', (e) => {
            const xAxis = (window.innerWidth / 2 - e.pageX) / 50;
            const yAxis = (window.innerHeight / 2 - e.pageY) / 50;
            // Base rotation: rotateY(-15deg) rotateX(5deg)
            mockup.style.transform = `rotateY(${-15 + xAxis}deg) rotateX(${5 + yAxis}deg)`;
        });
        
        // Reset on leave
        document.addEventListener('mouseleave', () => {
            mockup.style.transform = `rotateY(-15deg) rotateX(5deg)`;
        });
    }

    // 3. Stats Counter Animation
    const counters = document.querySelectorAll('.counter-value');
    let counted = false;

    const runCounters = () => {
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const duration = 2000;
            const increment = target / (duration / 16); // 60fps
            let current = 0;

            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    counter.innerText = Math.ceil(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.innerText = target + '+';
                }
            };
            updateCounter();
        });
    };

    // Intersection Observer for Counters
    const statSection = document.getElementById('statistics');
    if (statSection) {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting && !counted) {
                runCounters();
                counted = true;
            }
        }, { threshold: 0.5 });
        observer.observe(statSection);
    }
});
