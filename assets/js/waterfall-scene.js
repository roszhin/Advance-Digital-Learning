(function () {
    'use strict';

    const canvas = document.getElementById('waterfall-canvas');
    if (!canvas) return;

    // ─── WebGL Renderer ────────────────────────────────────────────────────────
    const renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: false });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    
    const scene = new THREE.Scene();
    const camera = new THREE.OrthographicCamera();
    camera.position.z = 100;

    // ─── Theme ─────────────────────────────────────────────────────────────────
    let isDark = document.documentElement.getAttribute('data-theme') !== 'light';
    function getBgColor()  { return isDark ? new THREE.Color(0x06091f) : new THREE.Color(0xf0f3fa); }
    function getDotColor() { return isDark ? new THREE.Color(200/255, 220/255, 255/255) : new THREE.Color(10/255, 28/255, 80/255); }
    scene.background = getBgColor();

    window.addEventListener('themeChanged', e => {
        isDark = e.detail.theme !== 'light';
        scene.background = getBgColor();
        if (pointsMaterial) pointsMaterial.uniforms.uColor.value = getDotColor();
    });

    // ─── Noise Helpers ────────────────────────────────────────────────────────
    function hash(n) {
        let x = Math.sin(n + 1.0) * 43758.5453123;
        return x - Math.floor(x);
    }
    function smoothNoise(x) {
        const i = Math.floor(x);
        const f = x - i;
        const u = f * f * (3 - 2 * f);
        return hash(i) * (1 - u) + hash(i + 1) * u;
    }
    function noise(x, octaves) {
        octaves = octaves || 4;
        let v = 0, amp = 0.5, freq = 1, max = 0;
        for (let i = 0; i < octaves; i++) {
            v   += smoothNoise(x * freq) * amp;
            max += amp;
            amp  *= 0.5;
            freq *= 2.17;
        }
        return v / max;
    }

    // ─── Config ───────────────────────────────────────────────────────────────
    const COL_GAP    = 6;
    const ROW_GAP    = 6;
    const CEIL_FRAC  = 0.32;
    const ARCH_DEPTH = 0.40;
    const MAX_STRAND = 0.64;
    const MOUSE_R    = 170;
    const SPRING_K   = 0.04;
    const DAMPING    = 0.76;
    const DOT_SIZE   = 6.0;

    // ─── Data Structures ──────────────────────────────────────────────────────
    let W, H;
    let strands = [];
    let particles = [];
    let positions, alphas;
    let geometry, pointsMaterial, pointsMesh;

    function buildGeometry() {
        if (pointsMesh) scene.remove(pointsMesh);
        if (geometry) geometry.dispose();

        strands = [];
        particles = [];
        const cols = Math.ceil(W / COL_GAP) + 2;

        for (let ci = 0; ci < cols; ci++) {
            const x0   = ci * COL_GAP;
            const frac = ci / (cols - 1);

            const arch = Math.sin(frac * Math.PI);
            const n1   = noise(ci * 0.044, 5);
            const n2   = noise(ci * 0.17,  3);
            const n3   = noise(ci * 0.51,  2);

            const ceilY = H * CEIL_FRAC + n2 * H * 0.045 - arch * H * 0.055;
            const tipRaw = H * CEIL_FRAC + arch * H * ARCH_DEPTH + n1 * H * 0.14 + n3 * H * 0.06;
            const tipY = Math.min(tipRaw, H * MAX_STRAND);

            strands.push({
                x0: x0,
                ceilY: Math.max(0, ceilY),
                tipY: tipY,
                swayAmp:   3 + n2 * 10,
                swayFreq:  0.16 + n3 * 0.32,
                swayPhase: hash(ci * 3.71) * Math.PI * 2,
                offsetX:   0,
                velX:      0,
            });

            // Ceiling dots
            const ceilRows = Math.floor(ceilY / ROW_GAP);
            for (let ri = 0; ri < ceilRows; ri++) {
                const y = ri * ROW_GAP;
                const fr = ri / Math.max(1, ceilRows - 1);
                particles.push({
                    strandIdx: ci,
                    y: y,
                    frac: fr,
                    isCeil: true,
                    alpha: 0.88 - fr * 0.30
                });
            }

            // Strand dots
            const strandLen = tipY - ceilY;
            if (strandLen > 2) {
                const strandRows = Math.floor(strandLen / ROW_GAP);
                for (let ri = 0; ri < strandRows; ri++) {
                    const y = ceilY + ri * ROW_GAP;
                    const fr = ri / Math.max(1, strandRows - 1);
                    particles.push({
                        strandIdx: ci,
                        y: y,
                        frac: fr,
                        isCeil: false,
                        alpha: Math.max(0, 0.88 * (1 - fr * fr * 1.1))
                    });
                }
            }
        }

        const count = particles.length;
        positions = new Float32Array(count * 3);
        alphas = new Float32Array(count);

        for (let i = 0; i < count; i++) {
            alphas[i] = particles[i].alpha;
            positions[i * 3 + 1] = H - particles[i].y; // Y is inverted in Three.js ortho camera by default
            positions[i * 3 + 2] = 0; // Z
        }

        geometry = new THREE.BufferGeometry();
        geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        geometry.setAttribute('aAlpha', new THREE.BufferAttribute(alphas, 1));

        pointsMaterial = new THREE.ShaderMaterial({
            uniforms: {
                uColor: { value: getDotColor() }
            },
            vertexShader: `
                attribute float aAlpha;
                varying float vAlpha;
                void main() {
                    vAlpha = aAlpha;
                    gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
                    gl_PointSize = ${DOT_SIZE.toFixed(1)};
                }
            `,
            fragmentShader: `
                uniform vec3 uColor;
                varying float vAlpha;
                void main() {
                    vec2 coord = gl_PointCoord - 0.5;
                    float r = length(coord);
                    if (r > 0.5) discard;
                    
                    // Core dot + soft glow
                    float core = smoothstep(0.5, 0.1, r);
                    float glow = smoothstep(0.5, 0.0, r) * 0.5;
                    gl_FragColor = vec4(uColor, (core + glow) * vAlpha);
                }
            `,
            transparent: true,
            depthWrite: false,
            blending: THREE.AdditiveBlending
        });

        pointsMesh = new THREE.Points(geometry, pointsMaterial);
        scene.add(pointsMesh);
    }

    // ─── Interaction ──────────────────────────────────────────────────────────
    const ripples = [];
    canvas.addEventListener('click', e => {
        ripples.push({ x: e.clientX, y: e.clientY, r: 0, str: 90, age: 0 });
    });
    window.addEventListener('keydown', e => {
        if (e.code === 'Space' && e.target === document.body) {
            e.preventDefault();
            ripples.push({ x: W / 2, y: H * 0.28, r: 0, str: 140, age: 0 });
        }
    });

    let mouseX = -9999, mouseY = -9999;
    window.addEventListener('mousemove', e => { mouseX = e.clientX; mouseY = e.clientY; });
    window.addEventListener('mouseleave', () => { mouseX = -9999; mouseY = -9999; });

    // ─── Resize ──────────────────────────────────────────────────────────────
    function resize() {
        W = canvas.width  = window.innerWidth;
        H = canvas.height = window.innerHeight;
        renderer.setSize(W, H);
        
        // Ortho camera: origin at top-left to match our math
        camera.left = 0;
        camera.right = W;
        camera.top = 0;
        camera.bottom = H;
        camera.updateProjectionMatrix();

        buildGeometry();
    }
    window.addEventListener('resize', resize);
    resize();

    // ─── Render ───────────────────────────────────────────────────────────────
    let t = 0;
    let lastNow = performance.now();

    function draw(now) {
        requestAnimationFrame(draw);
        const dt = Math.min((now - lastNow) / 1000, 0.05);
        lastNow = now;
        t += dt;

        // Update ripples
        for (let i = ripples.length - 1; i >= 0; i--) {
            ripples[i].r   += 250 * dt;
            ripples[i].age += dt;
            if (ripples[i].age > 1.6) ripples.splice(i, 1);
        }

        // 1. Update physics per strand (CPU)
        for (let si = 0; si < strands.length; si++) {
            const s = strands[si];
            const sx0 = s.x0;

            const sway = Math.sin(t * s.swayFreq + s.swayPhase) * s.swayAmp
                       + Math.sin(t * s.swayFreq * 1.63 + s.swayPhase * 0.55) * s.swayAmp * 0.35;

            const midY = (s.ceilY + s.tipY) * 0.5;
            const dxM = sx0 - mouseX;
            const dyM = midY - mouseY;
            const distM = Math.sqrt(dxM * dxM + dyM * dyM);
            
            let mouseForce = 0;
            if (distM < MOUSE_R) {
                const inf = 1 - distM / MOUSE_R;
                mouseForce = (mouseX - sx0) * inf * inf * 0.55;
            }

            let rippleForce = 0;
            for (const rp of ripples) {
                const dx  = sx0 - rp.x;
                const dy  = midY - rp.y;
                const d   = Math.sqrt(dx * dx + dy * dy);
                const prox = Math.max(0, 1 - Math.abs(d - rp.r) / 65);
                if (prox > 0) {
                    rippleForce += (dx >= 0 ? 1 : -1) * prox * rp.str * (1 - rp.age / 1.6);
                }
            }

            const target = sway + mouseForce + rippleForce;
            s.velX = s.velX * DAMPING + (target - s.offsetX) * SPRING_K;
            s.offsetX += s.velX;
        }

        // 2. Map physics to particle positions efficiently
        for (let i = 0; i < particles.length; i++) {
            const p = particles[i];
            const s = strands[p.strandIdx];
            let px = s.x0;

            if (p.isCeil) {
                px += s.offsetX * p.frac * 0.12;
            } else {
                const bendX = s.offsetX * (p.frac * p.frac);
                const meander = Math.sin(t * 0.22 + p.frac * 5.5 + s.swayPhase) * 2.5 * p.frac;
                px += bendX + meander;
            }
            positions[i * 3] = px; // Update X coordinate
            // positions[i*3 + 1] (Y) is static and was set in buildGeometry
        }

        geometry.attributes.position.needsUpdate = true;
        renderer.render(scene, camera);
    }

    requestAnimationFrame(draw);

})();
