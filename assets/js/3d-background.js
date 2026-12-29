document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('canvas-container');
    if (!container) return; // Only run if container exists

    // Read theme color from body or default to Silver
    const themeColorHex = document.body.getAttribute('data-theme-color') || '#d4d4d8';
    
    // Scene Setup
    const scene = new THREE.Scene();
    
    // Read actual theme from DOM
    const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
    
    // Create fog color based on theme
    const darkFog = new THREE.Color(0x0a0a0a);
    const lightFog = new THREE.Color(0xf8f9fa);
    scene.fog = new THREE.FogExp2(currentTheme === 'light' ? lightFog : darkFog, 0.03);

    const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 1000);
    camera.position.z = 15;

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    container.appendChild(renderer.domElement);

    // Soft Ambient Lighting
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
    scene.add(ambientLight);

    // Diffused Directional Lights for soft reflections
    const dirLight1 = new THREE.DirectionalLight(0xffffff, 0.8);
    dirLight1.position.set(10, 20, 15);
    scene.add(dirLight1);

    // This light acts as the dynamic theme color tint
    const themeLight = new THREE.DirectionalLight(new THREE.Color(themeColorHex), 0.7); 
    themeLight.position.set(-10, -20, -15);
    // Premium Frosted Glass Material
    const glassMaterial = new THREE.MeshPhysicalMaterial({
        color: 0xffffff,
        metalness: 0.1,
        roughness: 0.4,       // Frosted appearance
        transmission: 0.9,    // Glass-like transparency
        ior: 1.5,             // Index of refraction
        transparent: true,
        opacity: 1,
        side: THREE.DoubleSide
    });

    // Edge highlights
    const edgeMaterial = new THREE.LineBasicMaterial({ 
        color: 0xffffff, 
        transparent: true, 
        opacity: 0.25 
    });

    const cubes = [];
    const numCubes = 85;

    for (let i = 0; i < numCubes; i++) {
        // Subtle size variations
        const size = Math.random() * 1.5 + 0.5;
        const geometry = new THREE.BoxGeometry(size, size, size);
        
        const cube = new THREE.Mesh(geometry, glassMaterial);
        
        // Add edges
        const edges = new THREE.EdgesGeometry(geometry);
        const line = new THREE.LineSegments(edges, edgeMaterial);
        cube.add(line);
        
        // Spread across a wide 3D volume for depth
        cube.position.x = (Math.random() - 0.5) * 45;
        cube.position.y = (Math.random() - 0.5) * 45;
        cube.position.z = (Math.random() - 0.5) * 35 - 5;
        
        // Random initial rotation
        cube.rotation.x = Math.random() * Math.PI;
        cube.rotation.y = Math.random() * Math.PI;
        
        // Store movement mechanics
        cube.userData = {
            basePosition: cube.position.clone(),
            rotSpeed: {
                x: (Math.random() - 0.5) * 0.004,
                y: (Math.random() - 0.5) * 0.004,
                z: (Math.random() - 0.5) * 0.004
            },
            driftSpeed: Math.random() * 0.002 + 0.001,
            driftOffset: Math.random() * Math.PI * 2,
            targetPosition: cube.position.clone(),
            velocity: new THREE.Vector3()
        };
        
        // Setup entrance animation state (scale 0 initially)
        cube.scale.set(0.01, 0.01, 0.01);
        setTimeout(() => {
            cube.userData.isEntrancing = true;
        }, Math.random() * 2000); // Staggered appearance

        scene.add(cube);
        cubes.push(cube);
    }

    // Mouse Interaction setup
    const mouse = new THREE.Vector2(0, 0);
    const targetMouse = new THREE.Vector2(0, 0);
    let mouseActive = false;
    
    // Virtual mouse plane for 3D repulsion calculation
    const raycaster = new THREE.Raycaster();
    const mousePlane = new THREE.Plane(new THREE.Vector3(0, 0, 1), 0);
    const mouseWorldPos = new THREE.Vector3(0, 0, 0);

    window.addEventListener('mousemove', (e) => {
        mouseActive = true;
        targetMouse.x = (e.clientX / window.innerWidth) * 2 - 1;
        targetMouse.y = -(e.clientY / window.innerHeight) * 2 + 1;
    });

    // Scroll Parallax logic
    let scrollY = 0;
    let targetScrollY = 0;
    window.addEventListener('scroll', () => {
        targetScrollY = window.scrollY;
    });

    const clock = new THREE.Clock();

    function animate() {
        requestAnimationFrame(animate);
        const time = clock.getElapsedTime();
        
        // Smooth mouse and scroll interpolation
        mouse.lerp(targetMouse, 0.05);
        scrollY += (targetScrollY - scrollY) * 0.05;

        // Map 2D mouse position to 3D world space
        if (mouseActive) {
            raycaster.setFromCamera(mouse, camera);
            raycaster.ray.intersectPlane(mousePlane, mouseWorldPos);
        }
        
        cubes.forEach((cube) => {
            const data = cube.userData;
            
            // Entrance scaling animation
            if (data.isEntrancing && cube.scale.x < 1) {
                cube.scale.lerp(new THREE.Vector3(1, 1, 1), 0.03);
            }

            // Natural vertical drift (zero gravity effect)
            data.basePosition.y += Math.sin(time + data.driftOffset) * data.driftSpeed;
            
            // Mouse Repulsion logic
            if (mouseActive) {
                const distance = mouseWorldPos.distanceTo(cube.position);
                const radius = 10;
                
                if (distance < radius) {
                    const force = (radius - distance) / radius;
                    const dir = new THREE.Vector3().subVectors(cube.position, mouseWorldPos).normalize();
                    
                    // Add repulsive velocity
                    data.velocity.add(dir.multiplyScalar(force * 0.05));
                    
                    // Spin faster when pushed
                    cube.rotation.x += dir.y * force * 0.04;
                    cube.rotation.y += dir.x * force * 0.04;
                }
            }
            
            // Apply velocity to target position
            data.targetPosition.add(data.velocity);
            
            // Organic Spring force back to base position
            const pull = new THREE.Vector3().subVectors(data.basePosition, data.targetPosition).multiplyScalar(0.04);
            data.velocity.add(pull);
            
            // Dampen velocity for smooth stop
            data.velocity.multiplyScalar(0.85);
            
            // Final position applying velocity + scroll parallax depth effect
            cube.position.copy(data.targetPosition);
            cube.position.y += (scrollY * 0.008) * (cube.position.z + 10);
            
            // Continuous baseline rotation
            cube.rotation.x += data.rotSpeed.x;
            cube.rotation.y += data.rotSpeed.y;
            cube.rotation.z += data.rotSpeed.z;
        });
        
        // Subtle Camera Parallax based on mouse
        camera.position.x += (mouse.x * 1.5 - camera.position.x) * 0.02;
        camera.position.y += (mouse.y * 1.5 - camera.position.y) * 0.02;
        camera.lookAt(scene.position);
        
        // Smoothly transition fog color
        scene.fog.color.lerp(targetFogColor, 0.05);
        
        renderer.render(scene, camera);
    }

    animate();

    // Handle Theme Change Event from footer.php
    let targetFogColor = darkFog;
    window.addEventListener('themeChanged', (e) => {
        // Keep cubes logic static, style.css will handle hiding the canvas completely.
    });

    // Handle Window Resize
    window.addEventListener('resize', () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });
});
