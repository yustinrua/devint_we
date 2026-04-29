window.addEventListener("DOMContentLoaded", () => {

    const container = document.getElementById("canvas-container");

    // ===== ESCENA =====
    const scene = new THREE.Scene();

    const camera = new THREE.PerspectiveCamera(
        60,
        window.innerWidth / window.innerHeight,
        0.1,
        1000
    );

    const renderer = new THREE.WebGLRenderer({
        alpha: true,
        antialias: true
    });

    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    container.appendChild(renderer.domElement);

    // ===== LUCES =====
    scene.add(new THREE.AmbientLight(0xffffff, 0.7));

    const light = new THREE.PointLight(0x00d4ff, 2);
    light.position.set(3, 3, 5);
    scene.add(light);

    // ===== LOGO (PEQUEÑO = MEJOR CALIDAD) =====
    const texture = new THREE.TextureLoader().load("assets/images/logodevint.png");
    texture.minFilter = THREE.LinearFilter;

    const logoMaterial = new THREE.MeshBasicMaterial({
        map: texture,
        transparent: true
    });

    const logo = new THREE.Mesh(
        new THREE.PlaneGeometry(3, 1.5),
        logoMaterial
    );

    logo.position.set(2.5, 0, 0);
    logo.scale.set(1.2, 1.2, 1.2);

    scene.add(logo);

    camera.position.z = 6;

    // ===== RED IoT =====
    const particleCount = 100;

    const positions = new Float32Array(particleCount * 3);
    const velocities = new Float32Array(particleCount * 3);
    const alphas = new Float32Array(particleCount);

    for (let i = 0; i < particleCount; i++) {
        let i3 = i * 3;

        let x = Math.random() * 8 - 2;
        let y = (Math.random() - 0.5) * 5;
        let z = (Math.random() - 0.5) * 4;

        positions[i3] = x;
        positions[i3 + 1] = y;
        positions[i3 + 2] = z;

        velocities[i3] = (Math.random() - 0.5) * 0.0015;
        velocities[i3 + 1] = (Math.random() - 0.5) * 0.0015;
        velocities[i3 + 2] = (Math.random() - 0.5) * 0.0015;

        let fade = (x + 2) / 8;
        alphas[i] = Math.max(0.05, fade);
    }

    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute('alpha', new THREE.BufferAttribute(alphas, 1));

    // ===== SHADER PARTICULAS =====
    const particleMaterial = new THREE.ShaderMaterial({
        transparent: true,
        depthWrite: false,

        uniforms: {
            color: { value: new THREE.Color(0x00d4ff) }
        },

        vertexShader: `
            attribute float alpha;
            varying float vAlpha;

            void main() {
                vAlpha = alpha;
                gl_PointSize = 3.0;
                gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
            }
        `,

        fragmentShader: `
            uniform vec3 color;
            varying float vAlpha;

            void main() {
                float dist = length(gl_PointCoord - vec2(0.5));
                if (dist > 0.5) discard;
                gl_FragColor = vec4(color, vAlpha);
            }
        `
    });

    const particles = new THREE.Points(geometry, particleMaterial);
    scene.add(particles);

    // ===== LÍNEAS =====
    const maxConnections = 200;
    const linePositions = new Float32Array(maxConnections * 6);

    const lineGeometry = new THREE.BufferGeometry();
    lineGeometry.setAttribute('position', new THREE.BufferAttribute(linePositions, 3));

    const lineMaterial = new THREE.LineBasicMaterial({
        color: 0x00d4ff,
        transparent: true,
        opacity: 0.25
    });

    const lines = new THREE.LineSegments(lineGeometry, lineMaterial);
    scene.add(lines);

    // ===== TRANSICIÓN =====
    let transition = false;

    setTimeout(() => {
        transition = true;
        document.querySelector(".hero").classList.add("transition");
    }, 5000);

    // ===== MOUSE =====
    let mouseX = 0, mouseY = 0;

    document.addEventListener("mousemove", (e) => {
        mouseX = (e.clientX / window.innerWidth - 0.5);
        mouseY = (e.clientY / window.innerHeight - 0.5);
    });

    // ===== ANIMACIÓN =====
    function animate() {
        requestAnimationFrame(animate);

        const time = Date.now() * 0.001;

        // LOGO MOVIMIENTO
        const targetX = 2.5 + mouseX * 0.4;
        const targetY = Math.sin(time) * 0.2 + (-mouseY * 0.3);

        logo.position.x += (targetX - logo.position.x) * 0.08;
        logo.position.y += (targetY - logo.position.y) * 0.08;

        logo.lookAt(camera.position);

        // TRANSICIÓN
        if (transition) {
            logo.position.x += 0.08;
            logoMaterial.opacity -= 0.02;
        }

        // ===== PARTICULAS =====
        let connectionIndex = 0;

        for (let i = 0; i < particleCount; i++) {
            let i3 = i * 3;

            positions[i3] += velocities[i3];
            positions[i3 + 1] += velocities[i3 + 1];
            positions[i3 + 2] += velocities[i3 + 2];

            if (positions[i3] > 6 || positions[i3] < -2) velocities[i3] *= -1;
            if (positions[i3 + 1] > 3 || positions[i3 + 1] < -3) velocities[i3 + 1] *= -1;
        }

        // CONEXIONES
        for (let i = 0; i < particleCount; i++) {
            for (let j = i + 1; j < particleCount; j++) {

                let ix = i * 3;
                let jx = j * 3;

                let dx = positions[ix] - positions[jx];
                let dy = positions[ix + 1] - positions[jx + 1];

                let dist = dx * dx + dy * dy;

                if (dist < 1.2 && connectionIndex < maxConnections) {

                    let k = connectionIndex * 6;

                    linePositions[k] = positions[ix];
                    linePositions[k + 1] = positions[ix + 1];
                    linePositions[k + 2] = positions[ix + 2];

                    linePositions[k + 3] = positions[jx];
                    linePositions[k + 4] = positions[jx + 1];
                    linePositions[k + 5] = positions[jx + 2];

                    connectionIndex++;
                }
            }
        }

        geometry.attributes.position.needsUpdate = true;

        lines.geometry.setDrawRange(0, connectionIndex * 2);
        lines.geometry.attributes.position.needsUpdate = true;

        renderer.render(scene, camera);
    }

    const video = document.querySelector(".hero-video");

setTimeout(() => {
    video.style.transition = "opacity 2s ease";
    video.style.opacity = 0.3;
}, 5000);

    animate();

    // ===== RESPONSIVE =====
    window.addEventListener("resize", () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
    });

});
