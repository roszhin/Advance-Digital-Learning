(function () {
    'use strict';

    const canvas = document.getElementById('webgl-canvas');
    if (!canvas) return;

    // ─── Context Configuration ────────────────────────────────────────────────
    const path = window.location.pathname.toLowerCase();
    
    // Default Home Settings
    let config = {
        camY: 12, camZ: 60, camLookY: 0,
        speed: 1.0, amplitude: 1.0,
        colorBase: 0x1a1040, // Deep violet
        colorPeak: 0xb535f2, // Electric purple
        pointsBase: 0x442288,
        pointsPeak: 0xffffff,
        fogColor: 0x020205,
        meshOpacity: 0.7,
        pointsOpacity: 1.0
    };

    if (path.includes('login')) {
        config = {
            camY: 35, camZ: 50, camLookY: 0,
            speed: 0.6, amplitude: 0.85,
            colorBase: 0x051030, // Deep navy
            colorPeak: 0x00aaff, // Cyan
            pointsBase: 0x004488,
            pointsPeak: 0xffffff,
            fogColor: 0x010515,
            meshOpacity: 0.6,
            pointsOpacity: 0.9
        };
    } else if (path.includes('register')) {
        config = {
            camY: 25, camZ: 55, camLookY: 0,
            speed: 1.2, amplitude: 0.9,
            colorBase: 0x052a20, // Dark teal
            colorPeak: 0x00ff88, // Mint green
            pointsBase: 0x006644,
            pointsPeak: 0xffffff,
            fogColor: 0x01110a,
            meshOpacity: 0.65,
            pointsOpacity: 0.95
        };
    } else if (path.includes('dashboard')) {
        config = {
            camY: 50, camZ: 30, camLookY: -10,
            speed: 0.15, amplitude: 0.1,
            colorBase: 0x111111, 
            colorPeak: 0x445566, // Default fallback
            pointsBase: 0x222222,
            pointsPeak: 0x8899aa,
            fogColor: 0x0a0a0a,
            meshOpacity: 0.15,
            pointsOpacity: 0.3
        };
        
        // Dynamically get role theme color
        const themeColorHex = document.body.getAttribute('data-theme-color');
        if (themeColorHex) {
            config.colorPeak = parseInt(themeColorHex.replace('#', '0x'));
            config.pointsPeak = config.colorPeak;
        }
    }

    // ─── Renderer ──────────────────────────────────────────────────────────────
    const renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: false });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.25));
    
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(config.fogColor);
    scene.fog = new THREE.Fog(config.fogColor, 40, 150);

    const camera = new THREE.PerspectiveCamera(45, window.innerWidth / window.innerHeight, 1, 250);
    camera.position.set(0, config.camY, config.camZ);
    camera.lookAt(0, config.camLookY, 0);

    // ─── Geometry ────────────────────────────────────────────────────────────
    const w = 250;
    const h = 250;
    const wSeg = 65;
    const hSeg = 65;
    const geometry = new THREE.PlaneGeometry(w, h, wSeg, hSeg);
    geometry.rotateX(-Math.PI / 2);

    const posAttribute = geometry.attributes.position;
    const originalPositions = new Float32Array(posAttribute.count * 3);
    
    for (let i = 0; i < posAttribute.count; i++) {
        let x = posAttribute.getX(i);
        let y = posAttribute.getY(i);
        let z = posAttribute.getZ(i);
        
        x += (Math.random() - 0.5) * 1.5;
        z += (Math.random() - 0.5) * 1.5;
        
        posAttribute.setXYZ(i, x, y, z);
        
        originalPositions[i*3] = x;
        originalPositions[i*3+1] = y;
        originalPositions[i*3+2] = z;
    }
    geometry.setAttribute('aOriginalPos', new THREE.BufferAttribute(originalPositions, 3));
    
    // ─── Shaders ──────────────────────────────────────────────────────────────
    const noiseGLSL = `
        vec3 mod289(vec3 x) { return x - floor(x * (1.0 / 289.0)) * 289.0; }
        vec4 mod289(vec4 x) { return x - floor(x * (1.0 / 289.0)) * 289.0; }
        vec4 permute(vec4 x) { return mod289(((x*34.0)+1.0)*x); }
        vec4 taylorInvSqrt(vec4 r) { return 1.79284291400159 - 0.85373472095314 * r; }
        
        float snoise(vec3 v) {
            const vec2 C = vec2(1.0/6.0, 1.0/3.0);
            const vec4 D = vec4(0.0, 0.5, 1.0, 2.0);
            vec3 i  = floor(v + dot(v, C.yyy));
            vec3 x0 = v - i + dot(i, C.xxx);
            vec3 g = step(x0.yzx, x0.xyz);
            vec3 l = 1.0 - g;
            vec3 i1 = min(g.xyz, l.zxy);
            vec3 i2 = max(g.xyz, l.zxy);
            vec3 x1 = x0 - i1 + C.xxx;
            vec3 x2 = x0 - i2 + C.yyy;
            vec3 x3 = x0 - D.yyy;
            i = mod289(i);
            vec4 p = permute(permute(permute(
                        i.z + vec4(0.0, i1.z, i2.z, 1.0))
                      + i.y + vec4(0.0, i1.y, i2.y, 1.0))
                      + i.x + vec4(0.0, i1.x, i2.x, 1.0));
            float n_ = 0.142857142857;
            vec3 ns = n_ * D.wyz - D.xzx;
            vec4 j = p - 49.0 * floor(p * ns.z * ns.z);
            vec4 x_ = floor(j * ns.z);
            vec4 y_ = floor(j - 7.0 * x_);
            vec4 x = x_ *ns.x + ns.yyyy;
            vec4 y = y_ *ns.x + ns.yyyy;
            vec4 h = 1.0 - abs(x) - abs(y);
            vec4 b0 = vec4(x.xy, y.xy);
            vec4 b1 = vec4(x.zw, y.zw);
            vec4 s0 = floor(b0)*2.0 + 1.0;
            vec4 s1 = floor(b1)*2.0 + 1.0;
            vec4 sh = -step(h, vec4(0.0));
            vec4 a0 = b0.xzyw + s0.xzyw*sh.xxyy;
            vec4 a1 = b1.xzyw + s1.xzyw*sh.zzww;
            vec3 p0 = vec3(a0.xy,h.x);
            vec3 p1 = vec3(a0.zw,h.y);
            vec3 p2 = vec3(a1.xy,h.z);
            vec3 p3 = vec3(a1.zw,h.w);
            vec4 norm = taylorInvSqrt(vec4(dot(p0,p0), dot(p1,p1), dot(p2, p2), dot(p3,p3)));
            p0 *= norm.x; p1 *= norm.y; p2 *= norm.z; p3 *= norm.w;
            vec4 m = max(0.6 - vec4(dot(x0,x0), dot(x1,x1), dot(x2,x2), dot(x3,x3)), 0.0);
            m = m * m;
            return 42.0 * dot(m*m, vec4(dot(p0,x0), dot(p1,x1), dot(p2,x2), dot(p3,x3)));
        }
    `;

    const sharedUniforms = {
        uTime: { value: 0 },
        uMouse: { value: new THREE.Vector2(-999, -999) },
        uScrollOffset: { value: 0 },
        uLoadProgress: { value: 0 },
        uSpeed: { value: config.speed },
        uAmplitude: { value: config.amplitude }
    };

    const vertexShader = `
        attribute vec3 aOriginalPos;
        
        uniform float uTime;
        uniform vec2 uMouse;
        uniform float uScrollOffset;
        uniform float uLoadProgress;
        uniform float uSpeed;
        uniform float uAmplitude;
        
        varying float vElevation;
        varying vec3 vWorldPos;

        ${noiseGLSL}

        void main() {
            vec3 pos = aOriginalPos;
            
            float noiseZ = pos.z - uScrollOffset * 0.03;
            
            float n1 = snoise(vec3(pos.x * 0.02, noiseZ * 0.02, uTime * 0.1 * uSpeed));
            float n2 = snoise(vec3(pos.x * 0.04, noiseZ * 0.04, uTime * 0.15 * uSpeed));
            
            float elevation = (n1 * 12.0 + n2 * 2.5) * uAmplitude;
            
            float dist = distance(pos.xz, uMouse);
            float bulge = smoothstep(25.0, 0.0, dist) * 7.0 * uAmplitude;
            
            pos.y += (elevation + bulge) * smoothstep(0.0, 1.0, uLoadProgress);
            
            vElevation = pos.y;
            vWorldPos = (modelMatrix * vec4(pos, 1.0)).xyz;
            
            gl_Position = projectionMatrix * viewMatrix * modelMatrix * vec4(pos, 1.0);
            
            float size = smoothstep(-5.0, 12.0, vElevation / max(0.1, uAmplitude));
            gl_PointSize = mix(2.0, 6.0, size) * uLoadProgress;
        }
    `;

    // ─── Materials ────────────────────────────────────────────────────────────
    const meshMaterial = new THREE.ShaderMaterial({
        uniforms: {
            ...sharedUniforms,
            uColorBase: { value: new THREE.Color(config.colorBase) },
            uColorPeak: { value: new THREE.Color(config.colorPeak) },
            uMaxOpacity: { value: config.meshOpacity }
        },
        vertexShader,
        fragmentShader: `
            uniform vec3 uColorBase;
            uniform vec3 uColorPeak;
            uniform float uLoadProgress;
            uniform float uAmplitude;
            uniform float uMaxOpacity;
            
            varying float vElevation;

            void main() {
                float mixVal = smoothstep(-3.0, 12.0, vElevation / max(0.1, uAmplitude));
                vec3 color = mix(uColorBase, uColorPeak, mixVal);
                
                color += mixVal * 0.3;
                
                gl_FragColor = vec4(color, uLoadProgress * uMaxOpacity);
            }
        `,
        wireframe: true,
        transparent: true,
        depthWrite: false,
        blending: THREE.AdditiveBlending
    });

    const pointsMaterial = new THREE.ShaderMaterial({
        uniforms: {
            ...sharedUniforms,
            uColorBase: { value: new THREE.Color(config.pointsBase) },
            uColorPeak: { value: new THREE.Color(config.pointsPeak) },
            uMaxOpacity: { value: config.pointsOpacity }
        },
        vertexShader,
        fragmentShader: `
            uniform vec3 uColorBase;
            uniform vec3 uColorPeak;
            uniform float uLoadProgress;
            uniform float uAmplitude;
            uniform float uMaxOpacity;
            
            varying float vElevation;

            void main() {
                vec2 coord = gl_PointCoord - 0.5;
                float r = length(coord);
                if (r > 0.5) discard;
                
                float core = smoothstep(0.5, 0.1, r);
                float glow = smoothstep(0.5, 0.0, r) * 0.6;
                
                float mixVal = smoothstep(0.0, 10.0, vElevation / max(0.1, uAmplitude));
                vec3 color = mix(uColorBase, uColorPeak, mixVal);
                
                gl_FragColor = vec4(color, (core + glow) * uLoadProgress * uMaxOpacity);
            }
        `,
        transparent: true,
        depthWrite: false,
        blending: THREE.AdditiveBlending
    });

    const mesh = new THREE.Mesh(geometry, meshMaterial);
    const points = new THREE.Points(geometry, pointsMaterial);
    
    points.position.y = 0.1;
    
    scene.add(mesh);
    scene.add(points);

    // ─── Interaction ──────────────────────────────────────────────────────────
    const raycaster = new THREE.Raycaster();
    const mouse = new THREE.Vector2(-999, -999);
    const planeTarget = new THREE.Plane(new THREE.Vector3(0, 1, 0), 0);
    const intersectPoint = new THREE.Vector3();
    
    let targetMouseX = -999;
    let targetMouseZ = -999;
    let currentMouseX = -999;
    let currentMouseZ = -999;

    window.addEventListener('mousemove', e => {
        mouse.x = (e.clientX / window.innerWidth) * 2 - 1;
        mouse.y = -(e.clientY / window.innerHeight) * 2 + 1;
        
        raycaster.setFromCamera(mouse, camera);
        if (raycaster.ray.intersectPlane(planeTarget, intersectPoint)) {
            targetMouseX = intersectPoint.x;
            targetMouseZ = intersectPoint.z;
        }
    });

    window.addEventListener('mouseleave', () => {
        targetMouseX = -999;
        targetMouseZ = -999;
    });

    let scrollY = window.scrollY;
    window.addEventListener('scroll', () => {
        scrollY = window.scrollY;
    });

    function resize() {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    }
    window.addEventListener('resize', resize);
    resize();

    // ─── Animation Loop ───────────────────────────────────────────────────────
    const clock = new THREE.Clock();
    let loadProgress = 0;

    function draw() {
        requestAnimationFrame(draw);
        const dt = clock.getDelta();
        const elapsedTime = clock.getElapsedTime();

        if (loadProgress < 1.0) {
            loadProgress += dt * 0.33;
            if (loadProgress > 1.0) loadProgress = 1.0;
            sharedUniforms.uLoadProgress.value = loadProgress;
        }

        if (targetMouseX !== -999) {
            if (currentMouseX === -999) {
                currentMouseX = targetMouseX;
                currentMouseZ = targetMouseZ;
            } else {
                currentMouseX += (targetMouseX - currentMouseX) * 0.05;
                currentMouseZ += (targetMouseZ - currentMouseZ) * 0.05;
            }
        } else {
            currentMouseX += (9999 - currentMouseX) * 0.05;
            currentMouseZ += (9999 - currentMouseZ) * 0.05;
        }

        sharedUniforms.uTime.value = elapsedTime;
        sharedUniforms.uMouse.value.set(currentMouseX, currentMouseZ);
        sharedUniforms.uScrollOffset.value += (scrollY - sharedUniforms.uScrollOffset.value) * 0.1;

        // Subtle camera drift
        if (config.amplitude > 0.5) {
            camera.position.x = Math.sin(elapsedTime * 0.2 * config.speed) * 5.0;
        }
        
        // Dynamic lookat to keep cinematic angle
        camera.lookAt(0, config.camLookY, 0);

        renderer.render(scene, camera);
    }

    draw();
})();
