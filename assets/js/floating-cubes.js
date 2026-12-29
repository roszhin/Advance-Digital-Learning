(function () {
    'use strict';

    const canvas = document.getElementById('webgl-canvas');
    if (!canvas) return;

    // ─── Context Configuration ────────────────────────────────────────────────
    const path = window.location.pathname.toLowerCase();
    
    // Default Home Settings (Premium Monochrome)
    let config = {
        fogColor: 0x0a0a0a,
        light1Color: 0xffffff,
        light2Color: 0xffffff,
        pointLightColor: 0xffffff,
        cubeColor: 0xffffff,
        camY: 0, camZ: 30, camLookY: 0,
        speedMultiplier: 1.0,
        repulsionRadius: 8.0,
        scaleMultiplier: 1.0
    };

    if (path.includes('login')) {
        // Secure, analytical deep blue
        config = {
            fogColor: 0x020617, // Slate 950
            light1Color: 0x60a5fa, // Blue 400
            light2Color: 0x3b82f6, // Blue 500
            pointLightColor: 0x93c5fd, // Blue 300
            cubeColor: 0xe0f2fe, // Light blue tint
            camY: 5, camZ: 35, camLookY: 0,
            speedMultiplier: 0.6,
            repulsionRadius: 6.0,
            scaleMultiplier: 0.9
        };
    } else if (path.includes('register')) {
        // Energetic teal
        config = {
            fogColor: 0x01110a,
            light1Color: 0x2dd4bf, // Teal 400
            light2Color: 0x14b8a6, // Teal 500
            pointLightColor: 0x5eead4, // Teal 300
            cubeColor: 0xccfbf1, // Mint tint
            camY: -5, camZ: 28, camLookY: 0,
            speedMultiplier: 1.3,
            repulsionRadius: 10.0,
            scaleMultiplier: 1.1
        };
    } else if (path.includes('dashboard')) {
        // Technical, subtle, less intrusive
        config = {
            fogColor: 0x09090b, // Zinc 950
            light1Color: 0xa1a1aa, // Zinc 400 (Default)
            light2Color: 0x71717a, // Zinc 500 (Default)
            pointLightColor: 0xd4d4d8, // Zinc 300 (Default)
            cubeColor: 0xffffff,
            camY: 25, camZ: 20, camLookY: -10, // Top-down technical view
            speedMultiplier: 0.15, // Very slow
            repulsionRadius: 3.0, // Minimal mouse interaction
            scaleMultiplier: 0.5 // Smaller cubes
        };
        
        // Dynamically get role theme color
        const themeColorHex = document.body.getAttribute('data-theme-color');
        if (themeColorHex) {
            const roleColor = parseInt(themeColorHex.replace('#', '0x'));
            config.light1Color = roleColor;
            config.light2Color = roleColor;
        }
    }

    // ─── Renderer ──────────────────────────────────────────────────────────────
    const renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: false });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(config.fogColor);
    scene.fog = new THREE.FogExp2(config.fogColor, 0.015);

    const camera = new THREE.PerspectiveCamera(45, window.innerWidth / window.innerHeight, 0.1, 100);
    camera.position.set(0, config.camY, config.camZ);
    camera.lookAt(0, config.camLookY, 0);

    // ─── Lighting ────────────────────────────────────────────────────────────
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.4);
    scene.add(ambientLight);

    const dirLight1 = new THREE.DirectionalLight(config.light1Color, 1.2);
    dirLight1.position.set(10, 20, 10);
    scene.add(dirLight1);

    const dirLight2 = new THREE.DirectionalLight(config.light2Color, 0.8);
    dirLight2.position.set(-10, -20, -10);
    scene.add(dirLight2);

    const pointLight = new THREE.PointLight(config.pointLightColor, 1.5, 50);
    pointLight.position.set(0, 0, 10);
    scene.add(pointLight);

    // ─── Instanced Mesh ───────────────────────────────────────────────────────
    const count = 80;
    
    // Smooth edge cubes using RoundedBoxGeometry
    // (width, height, depth, segments, radius)
    let geometry;
    if (typeof THREE.RoundedBoxGeometry !== 'undefined') {
        geometry = new THREE.RoundedBoxGeometry(1, 1, 1, 4, 0.15);
    } else {
        geometry = new THREE.BoxGeometry(1, 1, 1);
    }
    
    // Premium frosted glass material with a slight emissive glow
    const material = new THREE.MeshPhysicalMaterial({
        color: 0xffffff, // Base color will be multiplied by instance color
        emissive: 0x222222, // Slight glow
        emissiveIntensity: 0.5,
        metalness: 0.1,
        roughness: 0.2,
        transmission: 0.9,
        ior: 1.5,
        thickness: 0.5,
        transparent: true,
        opacity: 1.0,
        clearcoat: 1.0,
        clearcoatRoughness: 0.1
    });

    const mesh = new THREE.InstancedMesh(geometry, material, count);
    
    // Add slightly colorful but not vibrant (muted/pastel) instance colors
    const colorObj = new THREE.Color();
    for (let i = 0; i < count; i++) {
        // Hue: random, Saturation: 0.3-0.5 (muted), Lightness: 0.6-0.8 (pastel)
        colorObj.setHSL(Math.random(), 0.3 + Math.random() * 0.2, 0.6 + Math.random() * 0.2);
        
        // If config.cubeColor is heavily tinted (like Dashboard/Login), blend it
        const baseConfigColor = new THREE.Color(config.cubeColor);
        colorObj.lerp(baseConfigColor, 0.5); // Blend 50% with the page's theme color
        
        mesh.setColorAt(i, colorObj);
    }
    
    scene.add(mesh);

    // Physics data
    const dummy = new THREE.Object3D();
    const cubes = [];

    for (let i = 0; i < count; i++) {
        const x = (Math.random() - 0.5) * 60;
        const y = (Math.random() - 0.5) * 40;
        const z = (Math.random() - 0.5) * 40 - 10;
        
        const scale = (0.5 + Math.random() * 2.0) * config.scaleMultiplier;
        
        cubes.push({
            baseX: x, baseY: y, baseZ: z,
            x: x, y: y, z: z,
            vx: 0, vy: 0, vz: 0,
            rotX: Math.random() * Math.PI,
            rotY: Math.random() * Math.PI,
            rotZ: Math.random() * Math.PI,
            rotSpeedX: (Math.random() - 0.5) * 0.01 * config.speedMultiplier,
            rotSpeedY: (Math.random() - 0.5) * 0.01 * config.speedMultiplier,
            rotSpeedZ: (Math.random() - 0.5) * 0.01 * config.speedMultiplier,
            scale: scale,
            floatOffset: Math.random() * Math.PI * 2,
            floatSpeed: (0.5 + Math.random() * 1.0) * config.speedMultiplier
        });
    }

    // ─── Interaction ──────────────────────────────────────────────────────────
    const raycaster = new THREE.Raycaster();
    const mouse = new THREE.Vector2(-999, -999);
    const planeTarget = new THREE.Plane(new THREE.Vector3(0, 0, 1), 0);
    const intersectPoint = new THREE.Vector3();
    
    let targetMouseX = -999;
    let targetMouseY = -999;
    let currentMouseX = -999;
    let currentMouseY = -999;

    window.addEventListener('mousemove', e => {
        mouse.x = (e.clientX / window.innerWidth) * 2 - 1;
        mouse.y = -(e.clientY / window.innerHeight) * 2 + 1;
        
        raycaster.setFromCamera(mouse, camera);
        if (raycaster.ray.intersectPlane(planeTarget, intersectPoint)) {
            targetMouseX = intersectPoint.x;
            targetMouseY = intersectPoint.y;
        }
    });

    window.addEventListener('mouseleave', () => {
        targetMouseX = -999;
        targetMouseY = -999;
    });

    let scrollY = window.scrollY;
    let targetScrollY = scrollY;
    window.addEventListener('scroll', () => {
        targetScrollY = window.scrollY;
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

    const spring = 0.02;
    const friction = 0.92;
    const repulsionStrength = 0.5;

    function draw() {
        requestAnimationFrame(draw);
        const dt = clock.getDelta();
        const elapsedTime = clock.getElapsedTime();

        if (loadProgress < 1.0) {
            loadProgress += dt * 0.5;
            if (loadProgress > 1.0) loadProgress = 1.0;
        }

        if (targetMouseX !== -999) {
            if (currentMouseX === -999) {
                currentMouseX = targetMouseX;
                currentMouseY = targetMouseY;
            } else {
                currentMouseX += (targetMouseX - currentMouseX) * 0.1;
                currentMouseY += (targetMouseY - currentMouseY) * 0.1;
            }
        } else {
            currentMouseX += (9999 - currentMouseX) * 0.1;
            currentMouseY += (9999 - currentMouseY) * 0.1;
        }

        scrollY += (targetScrollY - scrollY) * 0.05;

        for (let i = 0; i < count; i++) {
            const c = cubes[i];

            const floatY = Math.sin(elapsedTime * c.floatSpeed + c.floatOffset) * 1.5;
            
            let targetX = c.baseX;
            let targetY = c.baseY + floatY;
            let targetZ = c.baseZ;

            const dx = c.x - currentMouseX;
            const dy = c.y - currentMouseY;
            const dist = Math.sqrt(dx*dx + dy*dy);
            
            const depthFactor = Math.max(0, (c.z + 10) / 20);

            if (dist < config.repulsionRadius) {
                const force = (config.repulsionRadius - dist) / config.repulsionRadius;
                const pushX = (dx / dist) * force * repulsionStrength * 10 * depthFactor;
                const pushY = (dy / dist) * force * repulsionStrength * 10 * depthFactor;
                
                targetX += pushX;
                targetY += pushY;
                
                c.rotX += c.rotSpeedX * 5;
                c.rotY += c.rotSpeedY * 5;
            } else {
                c.rotX += c.rotSpeedX;
                c.rotY += c.rotSpeedY;
                c.rotZ += c.rotSpeedZ;
            }

            const ax = (targetX - c.x) * spring;
            const ay = (targetY - c.y) * spring;
            const az = (targetZ - c.z) * spring;

            c.vx += ax;
            c.vy += ay;
            c.vz += az;

            c.vx *= friction;
            c.vy *= friction;
            c.vz *= friction;

            c.x += c.vx;
            c.y += c.vy;
            c.z += c.vz;

            const parallaxY = scrollY * 0.02 * (c.z / 10);

            dummy.position.set(c.x, c.y + parallaxY, c.z);
            dummy.rotation.set(c.rotX, c.rotY, c.rotZ);
            
            const scale = c.scale * smoothstep(0.0, 1.0, loadProgress);
            dummy.scale.set(scale, scale, scale);
            
            dummy.updateMatrix();
            mesh.setMatrixAt(i, dummy.matrix);
        }
        
        mesh.instanceMatrix.needsUpdate = true;

        // Subtle camera drift
        camera.position.x = Math.sin(elapsedTime * 0.2 * config.speedMultiplier) * 2.0;
        camera.position.y = config.camY + Math.cos(elapsedTime * 0.15 * config.speedMultiplier) * 1.0;
        camera.lookAt(0, config.camLookY, 0);

        renderer.render(scene, camera);
    }
    
    function smoothstep(min, max, value) {
        var x = Math.max(0, Math.min(1, (value - min) / (max - min)));
        return x * x * (3 - 2 * x);
    }

    draw();
})();
