import * as THREE from 'three';

const RED = 0xe52e3d;
const PLUM = 0x3a103b;
const PLUM_DARK = 0x220d23;
const SLATE = 0xf1f5f9;
const CONCRETE = 0xd8dee6;
const STEEL = 0x64748b;
const WOOD = 0xc4a574;

function easeInOut(t) {
    return t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
}

function lerp(a, b, t) {
    return a + (b - a) * t;
}

function makeMat(color, opts = {}) {
    return new THREE.MeshStandardMaterial({
        color,
        roughness: opts.roughness ?? 0.55,
        metalness: opts.metalness ?? 0.15,
        ...opts,
    });
}

function box(w, h, d, color, opts = {}) {
    const mesh = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), makeMat(color, opts));
    mesh.castShadow = true;
    mesh.receiveShadow = true;
    return mesh;
}

function createLogoTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 1024;
    canvas.height = 512;
    const ctx = canvas.getContext('2d');

    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, 1024, 512);

    // Brand swoosh
    const grad = ctx.createLinearGradient(520, 0, 1024, 512);
    grad.addColorStop(0, '#e52e3d');
    grad.addColorStop(1, '#3a103b');
    ctx.fillStyle = grad;
    ctx.beginPath();
    ctx.moveTo(560, 0);
    ctx.quadraticCurveTo(720, 180, 1024, 80);
    ctx.lineTo(1024, 512);
    ctx.lineTo(480, 512);
    ctx.closePath();
    ctx.fill();

    // XPERT wordmark
    ctx.fillStyle = '#e52e3d';
    ctx.font = 'bold 120px Arial, sans-serif';
    ctx.fillText('X', 70, 250);
    ctx.fillStyle = '#3a103b';
    ctx.font = 'bold 110px Arial, sans-serif';
    ctx.fillText('PERT', 160, 250);
    ctx.fillStyle = '#e52e3d';
    ctx.font = 'bold 42px Arial, sans-serif';
    ctx.letterSpacing = '8px';
    ctx.fillText('LOGISTICS', 78, 320);

    ctx.fillStyle = 'rgba(255,255,255,0.9)';
    ctx.font = 'bold 36px Arial, sans-serif';
    ctx.fillText('We Run With Quality', 620, 430);

    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 8;
    return tex;
}

function createTruck() {
    const group = new THREE.Group();

    // Trailer body
    const trailer = box(5.2, 2.2, 2.35, 0xffffff, { roughness: 0.4 });
    trailer.position.set(-0.4, 1.55, 0);
    group.add(trailer);

    const logoMat = new THREE.MeshStandardMaterial({
        map: createLogoTexture(),
        roughness: 0.45,
        metalness: 0.05,
    });
    const logoSide = new THREE.Mesh(new THREE.PlaneGeometry(4.6, 1.7), logoMat);
    logoSide.position.set(-0.4, 1.65, 1.19);
    group.add(logoSide);
    const logoSideB = logoSide.clone();
    logoSideB.position.z = -1.19;
    logoSideB.rotation.y = Math.PI;
    group.add(logoSideB);

    // Open rear lip
    const rearFrame = box(0.12, 2.0, 2.2, PLUM);
    rearFrame.position.set(-3.05, 1.55, 0);
    group.add(rearFrame);

    // Chassis
    const chassis = box(5.4, 0.22, 2.1, PLUM_DARK);
    chassis.position.set(-0.3, 0.55, 0);
    group.add(chassis);

    // Cab
    const cabLower = box(1.55, 0.95, 2.2, PLUM);
    cabLower.position.set(2.85, 1.05, 0);
    group.add(cabLower);
    const cabUpper = box(1.45, 0.95, 2.15, RED);
    cabUpper.position.set(2.85, 1.95, 0);
    group.add(cabUpper);

    const windowMat = makeMat(0x9ec8e8, { roughness: 0.15, metalness: 0.4 });
    const win = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.55, 1.7), windowMat);
    win.position.set(3.63, 2.05, 0);
    group.add(win);

    // XPERT visor plate
    const visor = box(1.2, 0.22, 2.18, PLUM_DARK);
    visor.position.set(2.85, 2.55, 0);
    group.add(visor);

    // Wheels
    const wheelGeo = new THREE.CylinderGeometry(0.42, 0.42, 0.32, 20);
    const wheelMat = makeMat(0x1a0a1b, { roughness: 0.85, metalness: 0.2 });
    const wheelPositions = [
        [2.7, 0.42, 1.15],
        [2.7, 0.42, -1.15],
        [0.6, 0.42, 1.15],
        [0.6, 0.42, -1.15],
        [-2.2, 0.42, 1.15],
        [-2.2, 0.42, -1.15],
    ];
    for (const [x, y, z] of wheelPositions) {
        const w = new THREE.Mesh(wheelGeo, wheelMat);
        w.rotation.z = Math.PI / 2;
        w.position.set(x, y, z);
        w.castShadow = true;
        group.add(w);
    }

    // Cargo already in trailer (fills up during load)
    const loaded = new THREE.Group();
    loaded.name = 'loaded';
    for (let i = 0; i < 4; i++) {
        const crate = box(0.55, 0.45, 0.55, WOOD);
        crate.position.set(-1.6 + (i % 2) * 0.7, 0.7 + Math.floor(i / 2) * 0.5, (i % 2 === 0 ? 0.35 : -0.35));
        crate.visible = false;
        loaded.add(crate);
    }
    group.add(loaded);

    group.position.set(2.2, 0, 0.4);
    group.rotation.y = -0.35;
    return group;
}

function createForklift() {
    const group = new THREE.Group();

    const body = box(1.1, 0.7, 0.85, RED);
    body.position.set(0.15, 0.7, 0);
    group.add(body);

    const cabin = box(0.55, 0.55, 0.7, 0x93c5e8, { roughness: 0.25, metalness: 0.35 });
    cabin.position.set(0.35, 1.25, 0);
    group.add(cabin);

    const mast = box(0.12, 1.6, 0.55, STEEL, { metalness: 0.55, roughness: 0.35 });
    mast.position.set(-0.55, 1.15, 0);
    group.add(mast);

    const forks = new THREE.Group();
    forks.name = 'forks';
    const forkL = box(0.85, 0.06, 0.12, 0x94a3b8, { metalness: 0.6 });
    forkL.position.set(-0.95, 0.55, 0.18);
    const forkR = forkL.clone();
    forkR.position.z = -0.18;
    forks.add(forkL, forkR);
    group.add(forks);

    const wheelGeo = new THREE.CylinderGeometry(0.22, 0.22, 0.18, 16);
    const wheelMat = makeMat(0x1a0a1b, { roughness: 0.9 });
    for (const [x, z] of [
        [0.35, 0.4],
        [0.35, -0.4],
        [-0.25, 0.4],
        [-0.25, -0.4],
    ]) {
        const w = new THREE.Mesh(wheelGeo, wheelMat);
        w.rotation.z = Math.PI / 2;
        w.position.set(x, 0.22, z);
        group.add(w);
    }

    const cargo = new THREE.Group();
    cargo.name = 'cargo';
    for (let i = 0; i < 3; i++) {
        const c = box(0.45, 0.35, 0.45, WOOD);
        c.position.set(-0.95, 0.75 + i * 0.36, 0);
        cargo.add(c);
    }
    group.add(cargo);

    return group;
}

function createEnvironment(scene) {
    const floor = new THREE.Mesh(
        new THREE.PlaneGeometry(28, 18),
        makeMat(CONCRETE, { roughness: 0.92, metalness: 0.05 }),
    );
    floor.rotation.x = -Math.PI / 2;
    floor.receiveShadow = true;
    scene.add(floor);

    // Yard stripes
    const stripeMat = makeMat(0xffffff, { roughness: 1 });
    for (let i = -2; i <= 2; i++) {
        const s = new THREE.Mesh(new THREE.PlaneGeometry(0.12, 8), stripeMat);
        s.rotation.x = -Math.PI / 2;
        s.position.set(i * 2.2 - 1, 0.01, -1);
        scene.add(s);
    }

    // Warehouse wall
    const wall = box(14, 5.5, 0.4, 0xcbd5e1, { roughness: 0.85 });
    wall.position.set(-1, 2.75, -5.2);
    scene.add(wall);

    const bayMat = makeMat(PLUM_DARK, { roughness: 0.7 });
    for (let i = 0; i < 3; i++) {
        const door = new THREE.Mesh(new THREE.BoxGeometry(2.2, 2.8, 0.15), bayMat);
        door.position.set(-4.5 + i * 3.2, 1.4, -4.95);
        scene.add(door);
        const numCanvas = document.createElement('canvas');
        numCanvas.width = 128;
        numCanvas.height = 128;
        const nctx = numCanvas.getContext('2d');
        nctx.fillStyle = '#1a0a1b';
        nctx.fillRect(0, 0, 128, 128);
        nctx.fillStyle = '#ffffff';
        nctx.font = 'bold 72px Arial';
        nctx.textAlign = 'center';
        nctx.textBaseline = 'middle';
        nctx.fillText(String(22 + i), 64, 64);
        const ntex = new THREE.CanvasTexture(numCanvas);
        const plaque = new THREE.Mesh(
            new THREE.PlaneGeometry(0.55, 0.55),
            new THREE.MeshBasicMaterial({ map: ntex }),
        );
        plaque.position.set(-4.5 + i * 3.2, 3.2, -4.95);
        scene.add(plaque);
    }

    // Pallet stack at pick point
    const stack = new THREE.Group();
    for (let r = 0; r < 3; r++) {
        for (let c = 0; c < 2; c++) {
            const p = box(0.5, 0.35, 0.5, WOOD);
            p.position.set(-5.2 + c * 0.55, 0.35 + r * 0.38, 1.8);
            stack.add(p);
        }
    }
    scene.add(stack);

    // Soft ground shadow disc under truck area
    const shadow = new THREE.Mesh(
        new THREE.CircleGeometry(3.2, 32),
        new THREE.MeshBasicMaterial({ color: 0x000000, transparent: true, opacity: 0.08 }),
    );
    shadow.rotation.x = -Math.PI / 2;
    shadow.position.set(2, 0.02, 0.4);
    scene.add(shadow);
}

const PHASES = [
    { id: 'pick', label: 'Picking up freight', from: 0.0, to: 0.18 },
    { id: 'lift', label: 'Lifting pallet', from: 0.18, to: 0.3 },
    { id: 'drive', label: 'Moving to multitrailer', from: 0.3, to: 0.55 },
    { id: 'load', label: 'Loading into trailer', from: 0.55, to: 0.72 },
    { id: 'secure', label: 'Freight secured', from: 0.72, to: 0.82 },
    { id: 'return', label: 'Returning for next load', from: 0.82, to: 1.0 },
];

function phaseAt(t) {
    return PHASES.find((p) => t >= p.from && t < p.to) ?? PHASES[PHASES.length - 1];
}

function mountFreightScene(root) {
    const canvasHost = root.querySelector('[data-freight-canvas]');
    const captionEl = root.querySelector('[data-freight-caption]');
    if (!canvasHost) return;

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(SLATE);
    scene.fog = new THREE.Fog(SLATE, 12, 28);

    const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 80);
    camera.position.set(7.5, 5.2, 9.5);
    camera.lookAt(-0.2, 1.1, 0);

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    canvasHost.appendChild(renderer.domElement);
    renderer.domElement.className = 'freight-3d__canvas';
    renderer.domElement.setAttribute('aria-hidden', 'true');

    const hemi = new THREE.HemisphereLight(0xffffff, 0xb0b8c4, 0.85);
    scene.add(hemi);
    const sun = new THREE.DirectionalLight(0xffffff, 1.35);
    sun.position.set(8, 12, 6);
    sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024);
    sun.shadow.camera.near = 1;
    sun.shadow.camera.far = 30;
    sun.shadow.camera.left = -10;
    sun.shadow.camera.right = 10;
    sun.shadow.camera.top = 10;
    sun.shadow.camera.bottom = -10;
    scene.add(sun);
    const fill = new THREE.DirectionalLight(0xffe4e8, 0.35);
    fill.position.set(-6, 4, 4);
    scene.add(fill);

    createEnvironment(scene);
    const truck = createTruck();
    scene.add(truck);
    const forklift = createForklift();
    scene.add(forklift);

    const forks = forklift.getObjectByName('forks');
    const cargo = forklift.getObjectByName('cargo');
    const loaded = truck.getObjectByName('loaded');

    const pickPos = new THREE.Vector3(-5.0, 0, 1.6);
    const loadPos = new THREE.Vector3(-0.6, 0, 1.35);
    forklift.position.copy(pickPos);

    let loadCount = 0;
    let lastPhaseId = '';
    const cycleMs = 9000;
    let start = performance.now();
    let raf = 0;

    function resize() {
        const { clientWidth: w, clientHeight: h } = canvasHost;
        if (!w || !h) return;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h, false);
    }

    const ro = new ResizeObserver(resize);
    ro.observe(canvasHost);
    resize();

    function setLoadedVisible(n) {
        loaded.children.forEach((c, i) => {
            c.visible = i < n;
        });
    }

    function update(tNorm) {
        const phase = phaseAt(tNorm);
        if (captionEl && phase.id !== lastPhaseId) {
            captionEl.textContent = phase.label;
            lastPhaseId = phase.id;
        }

        let x = pickPos.x;
        let z = pickPos.z;
        let yaw = 0;
        let forkY = 0.55;
        let cargoVisible = true;
        let facing = 1;

        if (tNorm < 0.18) {
            const u = easeInOut(tNorm / 0.18);
            forkY = lerp(0.35, 0.55, u);
            cargoVisible = u > 0.4;
        } else if (tNorm < 0.3) {
            const u = easeInOut((tNorm - 0.18) / 0.12);
            forkY = lerp(0.55, 1.05, u);
            cargoVisible = true;
        } else if (tNorm < 0.55) {
            const u = easeInOut((tNorm - 0.3) / 0.25);
            x = lerp(pickPos.x, loadPos.x, u);
            z = lerp(pickPos.z, loadPos.z, u);
            yaw = lerp(0, -0.15, u);
            forkY = 1.05;
            cargoVisible = true;
        } else if (tNorm < 0.72) {
            const u = easeInOut((tNorm - 0.55) / 0.17);
            x = loadPos.x;
            z = loadPos.z;
            yaw = -0.15;
            forkY = lerp(1.05, 0.85, u);
            cargoVisible = u < 0.75;
            if (u > 0.7 && loadCount < 4) {
                loadCount = Math.min(4, Math.ceil(u * 4));
                setLoadedVisible(loadCount);
            }
        } else if (tNorm < 0.82) {
            x = loadPos.x;
            z = loadPos.z;
            yaw = -0.15;
            forkY = 0.55;
            cargoVisible = false;
            setLoadedVisible(4);
        } else {
            const u = easeInOut((tNorm - 0.82) / 0.18);
            x = lerp(loadPos.x, pickPos.x, u);
            z = lerp(loadPos.z, pickPos.z, u);
            yaw = lerp(-0.15, 0, u);
            facing = u < 0.5 ? -1 : 1;
            forkY = 0.55;
            cargoVisible = false;
            if (u > 0.95) {
                loadCount = 0;
                setLoadedVisible(0);
            }
        }

        forklift.position.set(x, 0, z);
        forklift.rotation.y = yaw + (facing < 0 ? Math.PI : 0);
        forks.position.y = forkY - 0.55;
        cargo.visible = cargoVisible;
        cargo.position.y = forkY - 0.55;

        // Subtle live camera sway
        if (!reduced) {
            const sway = Math.sin(performance.now() * 0.00035) * 0.18;
            camera.position.x = 7.5 + sway;
            camera.position.y = 5.2 + Math.cos(performance.now() * 0.00028) * 0.08;
            camera.lookAt(-0.2, 1.1, 0);
        }

        // Idle truck micro-bounce
        truck.position.y = Math.sin(performance.now() * 0.002) * 0.01;
    }

    function frame(now) {
        const elapsed = (now - start) % cycleMs;
        const tNorm = reduced ? 0.65 : elapsed / cycleMs;
        update(tNorm);
        renderer.render(scene, camera);
        raf = requestAnimationFrame(frame);
    }

    if (reduced) {
        update(0.65);
        setLoadedVisible(4);
        renderer.render(scene, camera);
    } else {
        raf = requestAnimationFrame(frame);
    }

    root._freightTeardown = () => {
        cancelAnimationFrame(raf);
        ro.disconnect();
        renderer.dispose();
        canvasHost.replaceChildren();
    };
}

function boot() {
    document.querySelectorAll('[data-freight-scene]').forEach((el) => {
        if (el.dataset.freightReady) return;
        el.dataset.freightReady = '1';
        mountFreightScene(el);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
