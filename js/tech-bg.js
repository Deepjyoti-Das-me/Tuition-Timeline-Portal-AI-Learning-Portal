/**
 * BKP Sir Tuition Timeline - Tech Background & 3D Interactive Engine
 * Pure Pitch-Black Constellation Starfield, 3D Parallax & Live Tech Clock
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize Tech Constellation Starfield Canvas
    const canvas = document.getElementById('tech-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    let width, height;
    let particles = [];
    let shootingStars = [];
    let mouse = { x: null, y: null, radius: 180 };

    function resize() {
        width = canvas.width = window.innerWidth;
        height = canvas.height = window.innerHeight;
    }
    window.addEventListener('resize', resize);
    resize();

    window.addEventListener('mousemove', (e) => {
        mouse.x = e.clientX;
        mouse.y = e.clientY;
    });

    window.addEventListener('mouseleave', () => {
        mouse.x = null;
        mouse.y = null;
    });

    class Particle {
        constructor() {
            this.x = Math.random() * width;
            this.y = Math.random() * height;
            this.size = Math.random() * 2.8 + 0.6;
            this.baseSize = this.size;
            this.speedX = (Math.random() - 0.5) * 0.4;
            this.speedY = (Math.random() - 0.5) * 0.4;
            
            // Constellation Star Colors: Cyber Purple, Cyan, Gold, Pure White, Emerald
            const colors = [
                'rgba(168, 85, 247, ', 
                'rgba(59, 130, 246, ', 
                'rgba(6, 182, 212, ', 
                'rgba(245, 158, 11, ', 
                'rgba(255, 255, 255, ',
                'rgba(16, 185, 129, '
            ];
            this.colorPrefix = colors[Math.floor(Math.random() * colors.length)];
            this.alpha = Math.random() * 0.8 + 0.2;
            this.pulseSpeed = (Math.random() * 0.03 + 0.008) * (Math.random() > 0.5 ? 1 : -1);
            this.isStarburst = Math.random() > 0.85; // 15% bright twinkling stars
        }

        update() {
            this.x += this.speedX;
            this.y += this.speedY;

            // Bounce off boundaries
            if (this.x < 0 || this.x > width) this.speedX *= -1;
            if (this.y < 0 || this.y > height) this.speedY *= -1;

            // Twinkle pulse effect
            this.alpha += this.pulseSpeed;
            if (this.alpha > 0.95 || this.alpha < 0.15) {
                this.pulseSpeed *= -1;
            }

            // Mouse proximity constellation pull
            if (mouse.x !== null && mouse.y !== null) {
                let dx = mouse.x - this.x;
                let dy = mouse.y - this.y;
                let dist = Math.sqrt(dx * dx + dy * dy);
                if (dist < mouse.radius) {
                    let angle = Math.atan2(dy, dx);
                    let force = (mouse.radius - dist) / mouse.radius;
                    this.x -= Math.cos(angle) * force * 1.5;
                    this.y -= Math.sin(angle) * force * 1.5;
                    this.size = this.baseSize + force * 2.5;
                } else {
                    this.size = this.baseSize;
                }
            }
        }

        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fillStyle = this.colorPrefix + this.alpha + ')';
            ctx.shadowBlur = this.isStarburst ? 14 : (this.size > 2 ? 8 : 0);
            ctx.shadowColor = this.colorPrefix + '0.9)';
            ctx.fill();

            // Starburst cross flares for special bright stars
            if (this.isStarburst && this.alpha > 0.6) {
                ctx.strokeStyle = this.colorPrefix + (this.alpha * 0.7) + ')';
                ctx.lineWidth = 0.6;
                ctx.beginPath();
                ctx.moveTo(this.x - this.size * 3, this.y);
                ctx.lineTo(this.x + this.size * 3, this.y);
                ctx.moveTo(this.x, this.y - this.size * 3);
                ctx.lineTo(this.x, this.y + this.size * 3);
                ctx.stroke();
            }

            ctx.shadowBlur = 0; // reset
        }
    }

    class ShootingStar {
        constructor() {
            this.reset();
        }
        reset() {
            this.x = Math.random() * width;
            this.y = Math.random() * (height / 2);
            this.len = Math.random() * 80 + 40;
            this.speed = Math.random() * 10 + 6;
            this.size = Math.random() * 1.5 + 0.5;
            this.alpha = 1;
            this.active = false;
        }
        update() {
            if (!this.active) return;
            this.x += this.speed;
            this.y += this.speed * 0.6;
            this.alpha -= 0.02;
            if (this.alpha <= 0 || this.x > width || this.y > height) {
                this.active = false;
            }
        }
        draw() {
            if (!this.active) return;
            ctx.strokeStyle = `rgba(6, 182, 212, ${this.alpha})`;
            ctx.lineWidth = this.size;
            ctx.beginPath();
            ctx.moveTo(this.x, this.y);
            ctx.lineTo(this.x - this.len, this.y - this.len * 0.6);
            ctx.stroke();
        }
    }

    // Populate dense stars
    const particleCount = Math.min(Math.floor((window.innerWidth * window.innerHeight) / 7500), 160);
    for (let i = 0; i < particleCount; i++) {
        particles.push(new Particle());
    }

    const shootingStarPool = [new ShootingStar(), new ShootingStar()];
    setInterval(() => {
        const star = shootingStarPool.find(s => !s.active);
        if (star && Math.random() > 0.4) {
            star.reset();
            star.active = true;
        }
    }, 4500);

    function connectParticles() {
        for (let a = 0; a < particles.length; a++) {
            for (let b = a + 1; b < particles.length; b++) {
                let dx = particles[a].x - particles[b].x;
                let dy = particles[a].y - particles[b].y;
                let dist = Math.sqrt(dx * dx + dy * dy);

                if (dist < 125) {
                    let opacity = (1 - dist / 125) * 0.35;
                    ctx.strokeStyle = `rgba(168, 85, 247, ${opacity})`;
                    ctx.lineWidth = 0.7;
                    ctx.beginPath();
                    ctx.moveTo(particles[a].x, particles[a].y);
                    ctx.lineTo(particles[b].x, particles[b].y);
                    ctx.stroke();
                }
            }

            // Connect to mouse cursor if near
            if (mouse.x !== null && mouse.y !== null) {
                let mdx = particles[a].x - mouse.x;
                let mdy = particles[a].y - mouse.y;
                let mdist = Math.sqrt(mdx * mdx + mdy * mdy);
                if (mdist < mouse.radius) {
                    let opacity = (1 - mdist / mouse.radius) * 0.55;
                    ctx.strokeStyle = `rgba(6, 182, 212, ${opacity})`;
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(particles[a].x, particles[a].y);
                    ctx.lineTo(mouse.x, mouse.y);
                    ctx.stroke();
                }
            }
        }
    }

    function animate() {
        // Pitch-black clear with subtle cosmic fade
        ctx.fillStyle = 'rgba(0, 0, 0, 0.92)';
        ctx.fillRect(0, 0, width, height);

        connectParticles();

        particles.forEach(p => {
            p.update();
            p.draw();
        });

        shootingStarPool.forEach(s => {
            s.update();
            s.draw();
        });

        requestAnimationFrame(animate);
    }
    animate();

    // 2. 3D Parallax Mouse Movement for CSS 3D floating elements
    const floatingObjects = document.querySelectorAll('.floating-3d-object');
    let targetX = 0, targetY = 0;
    let currentX = 0, currentY = 0;

    window.addEventListener('mousemove', (e) => {
        const cx = window.innerWidth / 2;
        const cy = window.innerHeight / 2;
        targetX = (e.clientX - cx) / cx;
        targetY = (e.clientY - cy) / cy;
    });

    function updateParallax() {
        currentX += (targetX - currentX) * 0.05;
        currentY += (targetY - currentY) * 0.05;

        floatingObjects.forEach((obj) => {
            const depth = parseFloat(obj.getAttribute('data-depth') || '0.5');
            const rotX = currentY * 25 * depth;
            const rotY = currentX * 35 * depth;
            const transX = currentX * 40 * depth;
            const transY = currentY * 30 * depth;

            obj.style.transform = `translate3d(${transX}px, ${transY}px, 0px) rotateX(${-rotX}deg) rotateY(${rotY}deg)`;
        });

        requestAnimationFrame(updateParallax);
    }
    updateParallax();

    // 3. Card 3D Tilt Effect
    const tiltCards = document.querySelectorAll('.glass-panel, .profile-card');
    tiltCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateX = (centerY - y) / 15;
            const rotateY = (x - centerX) / 15;

            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-4px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) translateY(0px)`;
        });
    });

    // 4. Live Digital Tech Clock Updater
    function updateLiveClock() {
        const clockTimeEl = document.getElementById('techClockTime');
        const clockDateEl = document.getElementById('techClockDate');
        if (!clockTimeEl) return;

        const now = new Date();
        let hours = now.getHours();
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12;
        hours = hours ? hours : 12; // 12-hour format
        const strHours = String(hours).padStart(2, '0');

        clockTimeEl.innerHTML = `${strHours}:${minutes}:<span class="clock-sec">${seconds}</span> <span class="clock-ampm">${ampm}</span>`;

        if (clockDateEl) {
            const options = { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' };
            clockDateEl.textContent = now.toLocaleDateString('en-US', options).toUpperCase();
        }
    }
    updateLiveClock();
    setInterval(updateLiveClock, 1000);
});
