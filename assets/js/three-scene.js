/**
 * Portfolio 2027 — Interactive 3D Hero Scene (Three.js)
 * Features:
 *   - Futuristic wireframe + crystalline icosahedron core
 *   - Dual glowing orbital rings
 *   - Floating starfield particle cloud
 *   - Mouse-responsive camera & rotation parallax
 *   - Dynamic colored point lighting (Electric Blue + Purple + Cyan)
 *   - Respects prefers-reduced-motion & degrades gracefully if WebGL/CDN fails
 */

(() => {
  const canvas = document.getElementById('hero3dCanvas');
  if (!canvas) return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (typeof window.THREE === 'undefined' || prefersReduced) {
    return; // CSS fallback orb remains smoothly visible
  }

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({
      canvas,
      antialias: true,
      alpha: true,
      powerPreference: 'high-performance',
    });
  } catch (err) {
    return; // Graceful fallback when WebGL is disabled
  }

  const scene = new THREE.Scene();
  const container = canvas.parentElement;
  const width = container.clientWidth || window.innerWidth;
  const height = container.clientHeight || window.innerHeight;

  const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
  camera.position.set(0, 0, 7.6);

  renderer.setSize(width, height);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  document.body.classList.add('webgl-ready');

  // Lighting
  const ambientLight = new THREE.AmbientLight(0x8aa4ff, 0.55);
  scene.add(ambientLight);

  const blueLight = new THREE.PointLight(0x3b82f6, 6, 18);
  blueLight.position.set(4, 3, 5);
  scene.add(blueLight);

  const purpleLight = new THREE.PointLight(0xa855f7, 6, 18);
  purpleLight.position.set(-4, -2, 4);
  scene.add(purpleLight);

  const cyanLight = new THREE.PointLight(0x22d3ee, 4, 14);
  cyanLight.position.set(1, -4, 3);
  scene.add(cyanLight);

  // Main Group positioned slightly to the right on wide screens
  const coreGroup = new THREE.Group();
  const updateCoreOffset = () => {
    coreGroup.position.x = window.innerWidth > 1024 ? 1.75 : 0;
    coreGroup.position.y = window.innerWidth > 1024 ? 0.08 : 0.25;
  };
  updateCoreOffset();
  scene.add(coreGroup);

  // Inner Glowing Sphere
  const innerGeo = new THREE.IcosahedronGeometry(1.18, 2);
  const innerMat = new THREE.MeshStandardMaterial({
    color: 0x0e1a40,
    emissive: 0x1d4ed8,
    emissiveIntensity: 0.55,
    roughness: 0.22,
    metalness: 0.85,
    flatShading: true,
    transparent: true,
    opacity: 0.9,
  });
  const innerMesh = new THREE.Mesh(innerGeo, innerMat);
  coreGroup.add(innerMesh);

  // Outer Wireframe Geodesic Shell
  const wireGeo = new THREE.IcosahedronGeometry(1.58, 1);
  const wireMat = new THREE.MeshBasicMaterial({
    color: 0x60a5fa,
    wireframe: true,
    transparent: true,
    opacity: 0.34,
  });
  const wireMesh = new THREE.Mesh(wireGeo, wireMat);
  coreGroup.add(wireMesh);

  // Outer Accent Orbital Rings
  const ring1 = new THREE.Mesh(
    new THREE.TorusGeometry(2.08, 0.014, 16, 120),
    new THREE.MeshBasicMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.55 })
  );
  ring1.rotation.x = Math.PI / 2.4;
  ring1.rotation.y = Math.PI / 6;
  coreGroup.add(ring1);

  const ring2 = new THREE.Mesh(
    new THREE.TorusGeometry(2.38, 0.01, 16, 120),
    new THREE.MeshBasicMaterial({ color: 0xc084fc, transparent: true, opacity: 0.42 })
  );
  ring2.rotation.x = -Math.PI / 3;
  ring2.rotation.y = -Math.PI / 5;
  coreGroup.add(ring2);

  // Floating Particle Cloud
  const particleCount = window.innerWidth < 768 ? 220 : 480;
  const positions = new Float32Array(particleCount * 3);
  const colors = new Float32Array(particleCount * 3);
  const palette = [
    new THREE.Color(0x60a5fa),
    new THREE.Color(0xa855f7),
    new THREE.Color(0x22d3ee),
  ];

  for (let i = 0; i < particleCount; i++) {
    const i3 = i * 3;
    positions[i3] = (Math.random() - 0.5) * 16;
    positions[i3 + 1] = (Math.random() - 0.5) * 10;
    positions[i3 + 2] = (Math.random() - 0.5) * 8 - 1;

    const c = palette[i % palette.length];
    colors[i3] = c.r;
    colors[i3 + 1] = c.g;
    colors[i3 + 2] = c.b;
  }

  const particleGeo = new THREE.BufferGeometry();
  particleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
  particleGeo.setAttribute('color', new THREE.BufferAttribute(colors, 3));

  const particleMat = new THREE.PointsMaterial({
    size: 0.045,
    vertexColors: true,
    transparent: true,
    opacity: 0.72,
    depthWrite: false,
  });
  const particles = new THREE.Points(particleGeo, particleMat);
  scene.add(particles);

  // Mouse Parallax
  const mouse = { x: 0, y: 0, targetX: 0, targetY: 0 };
  window.addEventListener(
    'pointermove',
    (e) => {
      mouse.targetX = (e.clientX / window.innerWidth - 0.5) * 2;
      mouse.targetY = (e.clientY / window.innerHeight - 0.5) * 2;
    },
    { passive: true }
  );

  // Handle Resize
  const onResize = () => {
    const w = container.clientWidth || window.innerWidth;
    const h = container.clientHeight || window.innerHeight;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h);
    updateCoreOffset();
  };
  window.addEventListener('resize', onResize, { passive: true });

  // Animation Loop
  let rafId = null;
  const clock = new THREE.Clock();

  const animate = () => {
    const elapsed = clock.getElapsedTime();

    mouse.x += (mouse.targetX - mouse.x) * 0.04;
    mouse.y += (mouse.targetY - mouse.y) * 0.04;

    innerMesh.rotation.y = elapsed * 0.22;
    innerMesh.rotation.x = elapsed * 0.11;

    wireMesh.rotation.y = -elapsed * 0.14;
    wireMesh.rotation.z = elapsed * 0.08;

    ring1.rotation.z = elapsed * 0.24;
    ring2.rotation.z = -elapsed * 0.18;

    coreGroup.position.y += Math.sin(elapsed * 0.9) * 0.0012;
    coreGroup.rotation.y = mouse.x * 0.35;
    coreGroup.rotation.x = mouse.y * 0.22;

    particles.rotation.y = elapsed * 0.025 + mouse.x * 0.06;
    particles.rotation.x = mouse.y * 0.04;

    camera.position.x = mouse.x * 0.28;
    camera.position.y = -mouse.y * 0.18;
    camera.lookAt(0, 0, 0);

    renderer.render(scene, camera);
    rafId = window.requestAnimationFrame(animate);
  };

  animate();

  // Pause rendering when tab is hidden for performance
  document.addEventListener('visibilitychange', () => {
    if (document.hidden && rafId) {
      window.cancelAnimationFrame(rafId);
      rafId = null;
    } else if (!document.hidden && !rafId) {
      animate();
    }
  });
})();
