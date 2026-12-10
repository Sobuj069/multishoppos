import * as THREE from 'https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js';

/**
 * DialedCoffee-inspired Scroll-Driven 3D Solar Hardware Showcase
 * Features:
 * - Scroll-scrubbed 360° 3D rotation (Front Glass -> Rear Engineering -> Full 360° Lock)
 * - 3 high-detail procedural PBR hardware models:
 *     0: LONGi Hi-MO 7 620W Bifacial Solar Panel (front cells + rear junction boxes & MC4)
 *     1: Haier Energy HS3P Hybrid Inverter (OLED telemetry + rear aluminum heatsinks)
 *     2: HiTHIUM C&I LFP BESS Cabinet (illuminated battery stack + HVAC unit)
 * - Floating depth-layered orbiting props per SKU
 * - Pointer grab-to-rotate + inertial damping + subtle pointer parallax
 * - Dynamic background palette, huge depth-layered typography, live spec callouts & Quote HUD
 * - Visibility pausing via IntersectionObserver for 60fps efficiency
 */

const HARDWARE_SKUS = [
    {
        id: 'longi-620',
        index: 0,
        brand: 'LONGi Solar',
        name: 'Hi-MO 7 Bifacial 620W',
        power: '620W • 22.8% Efficiency',
        watermark: 'HI-MO 7 BIFACIAL',
        quoteInterest: 'LONGi PV',
        thumb: '/images/webcontent/solar/product-longi-620w.jpg',
        bgGradient: 'radial-gradient(circle at 50% 42%, #133566 0%, #091832 52%, #030814 100%)',
        accent: '#f59e0b',
        accentSoft: 'rgba(245, 158, 11, 0.2)',
        lightColor: 0x38bdf8,
        rimColor: 0xf59e0b,
        phases: [
            {
                tag: '01 / FRONT ARCHITECTURE',
                title: 'N-Type HPDC Dual-Glass Array',
                desc: '144 half-cut monocrystalline cells with anti-reflective tempered solar glass engineered for Bangladesh high-irradiance rooftops.',
                specA: { label: 'Module Efficiency', value: '22.8% Peak' },
                specB: { label: 'Bifacial Gain', value: '+25% Rear Yield' },
            },
            {
                tag: '02 / REAR ENGINEERING',
                title: 'IP68 Junction Box & Reinforced Frame',
                desc: 'Rotate 180° to inspect anodized 6005-T6 aluminum rails, triple split IP68 bypass junction boxes, and genuine MC4 high-voltage leads.',
                specA: { label: 'Ingress Protection', value: 'IP68 Sealed' },
                specB: { label: 'Power Warranty', value: '30-Year Linear' },
            },
            {
                tag: '03 / 360° STUDIO INSPECT',
                title: 'Drag Anywhere to Inspect in 3D',
                desc: 'Built for industrial textile mills, garments rooftops, and utility-scale solar parks with ultra-low thermal degradation (-0.28%/°C).',
                specA: { label: 'Max System Voltage', value: '1500V DC' },
                specB: { label: 'Wind / Load Rating', value: '2400 / 5400 Pa' },
            },
        ],
    },
    {
        id: 'haier-hs3p',
        index: 1,
        brand: 'Haier Energy',
        name: 'HS3P Three-Phase Hybrid',
        power: '10kW – 50kW • 98.2% Eff.',
        watermark: 'HYBRID INVERTER',
        quoteInterest: 'Haier & BESS',
        thumb: '/images/webcontent/solar/product-haier-inverter.jpg',
        bgGradient: 'radial-gradient(circle at 50% 42%, #0d4549 0%, #072226 52%, #030d10 100%)',
        accent: '#10b981',
        accentSoft: 'rgba(16, 185, 129, 0.2)',
        lightColor: 0x34d399,
        rimColor: 0x38bdf8,
        phases: [
            {
                tag: '01 / INTELLIGENT CORE',
                title: 'Ultra-Fast 10ms UPS Switchover',
                desc: 'Three-phase hybrid inverter with live OLED telemetry, dual/quad MPPT string tracking, and zero-interruption factory backup.',
                specA: { label: 'Max Efficiency', value: '98.2% Euro' },
                specB: { label: 'Transfer Time', value: '< 10 ms UPS' },
            },
            {
                tag: '02 / THERMAL CHASSIS',
                title: 'Die-Cast Fin Heatsink Cooling',
                desc: 'Full rear aluminum thermal dissipation fins rated IP66 outdoor-ready for dust, monsoon humidity, and 45°C ambient industrial heat.',
                specA: { label: 'Chassis Rating', value: 'IP66 Outdoor' },
                specB: { label: 'Smart Monitoring', value: '4G / WiFi SCADA' },
            },
            {
                tag: '03 / GRID + BESS SYNC',
                title: 'Seamless Peak-Shaving Control',
                desc: 'Supports 100% unbalanced three-phase loads, diesel generator sync, and high-voltage LFP battery expansion up to megawatt scale.',
                specA: { label: 'PV Input Ratio', value: '150% Oversize' },
                specB: { label: 'Warranty', value: '10-Year OEM' },
            },
        ],
    },
    {
        id: 'hithium-bess',
        index: 2,
        brand: 'HiTHIUM Storage',
        name: 'C&I Liquid-Cooled BESS',
        power: '215 kWh – 5 MWh • LFP',
        watermark: 'ENERGY STORAGE',
        quoteInterest: 'HiTHIUM BESS',
        thumb: '/images/webcontent/solar/product-hithium-bess.jpg',
        bgGradient: 'radial-gradient(circle at 50% 42%, #4e270a 0%, #241105 52%, #0c0602 100%)',
        accent: '#fbbf24',
        accentSoft: 'rgba(251, 191, 36, 0.22)',
        lightColor: 0xfbbf24,
        rimColor: 0xf97316,
        phases: [
            {
                tag: '01 / HIGH-DENSITY LFP',
                title: '8-Tier Smart Lithium Rack Stack',
                desc: 'Automotive-grade 314Ah LiFePO4 cells delivering 11,000+ deep cycles for industrial load shifting and nighttime solar dispatch.',
                specA: { label: 'Cycle Life', value: '11,000+ Cycles' },
                specB: { label: 'Cell Chemistry', value: '314Ah LFP' },
            },
            {
                tag: '02 / ACTIVE THERMAL',
                title: 'Integrated HVAC & Fire Safety',
                desc: 'Rear precision air/liquid cooling louvers, pack-level aerosol suppression, and multi-layer BMS keep cell delta under 2.5°C.',
                specA: { label: 'Safety Standard', value: 'UL9540A / IEC' },
                specB: { label: 'Enclosure', value: 'IP55 C4-Anti-Corr' },
            },
            {
                tag: '03 / MODULAR SCALING',
                title: 'Factory Peak-Demand Elimination',
                desc: 'Connect parallel cabinets from 215kWh C&I units up to 5MWh utility containers with automated tariff arbitrage scheduling.',
                specA: { label: 'Round-Trip Eff.', value: '93.5% System' },
                specB: { label: 'Design Life', value: '20 Years' },
            },
        ],
    },
];

/* --------------------------------------------------------------------------
 * Procedural High-Resolution PBR Texture Generators
 * ------------------------------------------------------------------------ */

function createSolarFrontTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 1024;
    canvas.height = 1536;
    const ctx = canvas.getContext('2d');

    // Deep dark backing between cells
    ctx.fillStyle = '#e5ebf2';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    const padX = 28;
    const padY = 28;
    const cols = 6;
    const rows = 12;
    const gapX = 6;
    const gapY = 6;
    const midSplitGap = 18;

    const cellW = (canvas.width - padX * 2 - gapX * (cols - 1)) / cols;
    const cellH = (canvas.height - padY * 2 - gapY * (rows - 1) - midSplitGap) / rows;

    for (let r = 0; r < rows; r++) {
        const extraY = r >= rows / 2 ? midSplitGap : 0;
        for (let c = 0; c < cols; c++) {
            const x = padX + c * (cellW + gapX);
            const y = padY + r * (cellH + gapY) + extraY;

            // Rich monocrystalline deep blue-indigo silicon gradient per cell
            const grad = ctx.createLinearGradient(x, y, x + cellW, y + cellH);
            const tintShift = ((r * 7 + c * 13) % 5) * 3;
            grad.addColorStop(0, `rgb(${11 + tintShift}, ${26 + tintShift}, ${58 + tintShift * 2})`);
            grad.addColorStop(0.5, `rgb(${16 + tintShift}, ${38 + tintShift}, ${82 + tintShift * 2})`);
            grad.addColorStop(1, `rgb(${9 + tintShift}, ${22 + tintShift}, ${49 + tintShift * 2})`);

            // Chamfered silicon cell polygon
            const ch = 10;
            ctx.beginPath();
            ctx.moveTo(x + ch, y);
            ctx.lineTo(x + cellW - ch, y);
            ctx.lineTo(x + cellW, y + ch);
            ctx.lineTo(x + cellW, y + cellH - ch);
            ctx.lineTo(x + cellW - ch, y + cellH);
            ctx.lineTo(x + ch, y + cellH);
            ctx.lineTo(x, y + cellH - ch);
            ctx.lineTo(x, y + ch);
            ctx.closePath();
            ctx.fillStyle = grad;
            ctx.fill();

            // Subtle horizontal micro-finger grid lines
            ctx.strokeStyle = 'rgba(186, 214, 245, 0.14)';
            ctx.lineWidth = 1;
            for (let fy = y + 8; fy < y + cellH - 4; fy += 9) {
                ctx.beginPath();
                ctx.moveTo(x + 2, fy);
                ctx.lineTo(x + cellW - 2, fy);
                ctx.stroke();
            }

            // Fine silver SMBB vertical busbars (5 per cell)
            ctx.strokeStyle = 'rgba(226, 238, 250, 0.42)';
            ctx.lineWidth = 1.3;
            for (let b = 1; b <= 5; b++) {
                const bx = x + (cellW / 6) * b;
                ctx.beginPath();
                ctx.moveTo(bx, y + 2);
                ctx.lineTo(bx, y + cellH - 2);
                ctx.stroke();
            }
        }
    }

    // Center white horizontal ribbon bus strip
    const midY = padY + (rows / 2) * cellH + ((rows / 2) - 1) * gapY + 5;
    ctx.fillStyle = '#d4dde8';
    ctx.fillRect(padX, midY, canvas.width - padX * 2, midSplitGap - 4);

    // Subtle glass sheen diagonal highlight
    const sheen = ctx.createLinearGradient(0, 0, canvas.width, canvas.height * 0.75);
    sheen.addColorStop(0, 'rgba(255,255,255,0.14)');
    sheen.addColorStop(0.35, 'rgba(255,255,255,0.02)');
    sheen.addColorStop(0.65, 'rgba(56,189,248,0.06)');
    sheen.addColorStop(1, 'rgba(255,255,255,0.0)');
    ctx.fillStyle = sheen;
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 8;
    return tex;
}

function createSolarBackTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 1024;
    canvas.height = 1536;
    const ctx = canvas.getContext('2d');

    // Bifacial translucent white-silver backsheet grid
    ctx.fillStyle = '#eef2f7';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    // Subtle rear bifacial cell silhouette grid
    const padX = 36;
    const padY = 36;
    const cols = 6;
    const rows = 12;
    const cellW = (canvas.width - padX * 2 - 30) / cols;
    const cellH = (canvas.height - padY * 2 - 80) / rows;
    ctx.fillStyle = 'rgba(20, 42, 74, 0.16)';
    for (let r = 0; r < rows; r++) {
        for (let c = 0; c < cols; c++) {
            ctx.fillRect(padX + c * (cellW + 6), padY + r * (cellH + 6) + (r >= 6 ? 12 : 0), cellW, cellH);
        }
    }

    // Technical Nameplate Sticker (just like DialedCoffee's nutrition label on rear!)
    const lx = 330;
    const ly = 210;
    const lw = 364;
    const lh = 250;
    ctx.fillStyle = '#ffffff';
    ctx.strokeStyle = '#0f172a';
    ctx.lineWidth = 4;
    ctx.fillRect(lx, ly, lw, lh);
    ctx.strokeRect(lx, ly, lw, lh);

    ctx.fillStyle = '#0f172a';
    ctx.fillRect(lx, ly, lw, 46);
    ctx.fillStyle = '#ffffff';
    ctx.font = 'bold 22px sans-serif';
    ctx.fillText('LONGi Hi-MO 7  |  620W', lx + 20, ly + 31);

    ctx.fillStyle = '#1e293b';
    ctx.font = 'bold 17px monospace';
    ctx.fillText('MODEL: LR7-72HGD-620M', lx + 20, ly + 82);
    ctx.font = '16px monospace';
    ctx.fillText('MAX POWER (Pmax) : 620 W', lx + 20, ly + 114);
    ctx.fillText('EFFICIENCY       : 22.8%', lx + 20, ly + 142);
    ctx.fillText('BIFACIALITY      : 80 ± 5%', lx + 20, ly + 170);
    ctx.fillText('MAX SYS VOLTAGE  : 1500V DC', lx + 20, ly + 198);
    ctx.fillStyle = '#b45309';
    ctx.font = 'bold 15px sans-serif';
    ctx.fillText('SREDA APPROVED • TRIEDGE VENTURES', lx + 20, ly + 232);

    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    tex.anisotropy = 4;
    return tex;
}

function createInverterScreenTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 384;
    const ctx = canvas.getContext('2d');

    ctx.fillStyle = '#06131c';
    ctx.fillRect(0, 0, 512, 384);

    // Subtle border frame
    ctx.strokeStyle = '#10b981';
    ctx.lineWidth = 6;
    ctx.strokeRect(14, 14, 484, 356);

    ctx.fillStyle = '#34d399';
    ctx.font = 'bold 24px sans-serif';
    ctx.fillText('HAIER ENERGY • HS3P HYBRID', 36, 62);

    ctx.fillStyle = '#ffffff';
    ctx.font = 'bold 78px monospace';
    ctx.fillText('18.4 kW', 36, 168);

    ctx.fillStyle = '#38bdf8';
    ctx.font = 'bold 22px monospace';
    ctx.fillText('PV ARRAY : 19.1 kW   EFF: 98.2%', 36, 224);

    ctx.fillStyle = '#fbbf24';
    ctx.fillText('BESS SOC : 96% [CHARGING]', 36, 266);

    // Status bar pills
    ctx.fillStyle = '#064e3b';
    ctx.fillRect(36, 298, 200, 44);
    ctx.fillStyle = '#34d399';
    ctx.font = 'bold 20px sans-serif';
    ctx.fillText('● GRID SYNC OK', 54, 327);

    ctx.fillStyle = '#0c4a6e';
    ctx.fillRect(256, 298, 216, 44);
    ctx.fillStyle = '#7dd3fc';
    ctx.fillText('UPS MODE: 10ms', 274, 327);

    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

/* --------------------------------------------------------------------------
 * 3D Hardware Builders
 * ------------------------------------------------------------------------ */

function buildSolarPanelModel() {
    const group = new THREE.Group();
    const W = 2.05;
    const H = 3.25;
    const D = 0.085;
    const frameThick = 0.065;

    // Materials
    const aluMat = new THREE.MeshStandardMaterial({
        color: 0xd8e0e8,
        metalness: 0.88,
        roughness: 0.24,
    });
    const darkAluMat = new THREE.MeshStandardMaterial({
        color: 0x1e293b,
        metalness: 0.72,
        roughness: 0.34,
    });
    const frontMat = new THREE.MeshPhysicalMaterial({
        map: createSolarFrontTexture(),
        metalness: 0.18,
        roughness: 0.14,
        clearcoat: 1.0,
        clearcoatRoughness: 0.06,
        reflectivity: 0.95,
    });
    const backMat = new THREE.MeshStandardMaterial({
        map: createSolarBackTexture(),
        metalness: 0.12,
        roughness: 0.38,
    });

    // Front glass panel face
    const frontMesh = new THREE.Mesh(new THREE.PlaneGeometry(W - frameThick, H - frameThick), frontMat);
    frontMesh.position.z = D * 0.42;
    group.add(frontMesh);

    // Rear bifacial backsheet face
    const backMesh = new THREE.Mesh(new THREE.PlaneGeometry(W - frameThick, H - frameThick), backMat);
    backMesh.rotation.y = Math.PI;
    backMesh.position.z = -D * 0.32;
    group.add(backMesh);

    // Core sandwich slab
    const core = new THREE.Mesh(
        new THREE.BoxGeometry(W - frameThick * 1.1, H - frameThick * 1.1, D * 0.65),
        darkAluMat
    );
    group.add(core);

    // 4 Anodized Aluminum Frame Rails
    const topBar = new THREE.Mesh(new THREE.BoxGeometry(W, frameThick, D), aluMat);
    topBar.position.y = H / 2 - frameThick / 2;
    group.add(topBar);

    const botBar = topBar.clone();
    botBar.position.y = -H / 2 + frameThick / 2;
    group.add(botBar);

    const leftBar = new THREE.Mesh(new THREE.BoxGeometry(frameThick, H - frameThick * 2, D), aluMat);
    leftBar.position.x = -W / 2 + frameThick / 2;
    group.add(leftBar);

    const rightBar = leftBar.clone();
    rightBar.position.x = W / 2 - frameThick / 2;
    group.add(rightBar);

    // Rear Structural Mounting Rails (2 horizontal cross-bars)
    const railGeo = new THREE.BoxGeometry(W - 0.12, 0.075, 0.055);
    [-0.85, 0.85].forEach((ry) => {
        const rail = new THREE.Mesh(railGeo, aluMat);
        rail.position.set(0, ry, -D * 0.62);
        group.add(rail);
    });

    // Rear Triple Split IP68 Junction Boxes
    const jboxMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, metalness: 0.3, roughness: 0.55 });
    [-0.45, 0, 0.45].forEach((jx) => {
        const jb = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.24, 0.075), jboxMat);
        jb.position.set(jx, 0.12, -D * 0.62);
        group.add(jb);
    });

    // Twin MC4 Cables & Connectors on rear
    const cableMat = new THREE.MeshStandardMaterial({ color: 0x111827, roughness: 0.65 });
    const redRingMat = new THREE.MeshStandardMaterial({ color: 0xef4444, roughness: 0.4 });
    const blueRingMat = new THREE.MeshStandardMaterial({ color: 0x3b82f6, roughness: 0.4 });

    [
        { x: -0.45, curveX: -0.58, ringMat: redRingMat },
        { x: 0.45, curveX: 0.58, ringMat: blueRingMat },
    ].forEach(({ x, curveX, ringMat }) => {
        const curve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(x, 0.02, -D * 0.72),
            new THREE.Vector3(curveX, -0.28, -D * 0.92),
            new THREE.Vector3(x * 0.85, -0.55, -D * 0.82),
        ]);
        const cable = new THREE.Mesh(new THREE.TubeGeometry(curve, 16, 0.018, 8, false), cableMat);
        group.add(cable);

        const connector = new THREE.Mesh(new THREE.CylinderGeometry(0.032, 0.032, 0.14, 12), jboxMat);
        connector.position.set(x * 0.85, -0.61, -D * 0.82);
        group.add(connector);

        const ring = new THREE.Mesh(new THREE.CylinderGeometry(0.035, 0.035, 0.025, 12), ringMat);
        ring.position.set(x * 0.85, -0.58, -D * 0.82);
        group.add(ring);
    });

    return group;
}

function buildHybridInverterModel() {
    const group = new THREE.Group();
    const W = 2.0;
    const H = 2.65;
    const D = 0.62;

    const bodyMat = new THREE.MeshPhysicalMaterial({
        color: 0xf1f5f9,
        metalness: 0.32,
        roughness: 0.22,
        clearcoat: 0.85,
        clearcoatRoughness: 0.15,
    });
    const darkTrimMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, metalness: 0.55, roughness: 0.35 });
    const heatsinkMat = new THREE.MeshStandardMaterial({ color: 0x475569, metalness: 0.85, roughness: 0.28 });
    const glowMat = new THREE.MeshStandardMaterial({
        color: 0x10b981,
        emissive: 0x10b981,
        emissiveIntensity: 1.8,
    });

    // Main die-cast enclosure
    const body = new THREE.Mesh(new THREE.BoxGeometry(W, H, D * 0.78), bodyMat);
    group.add(body);

    // Front recessed dark glass bezel
    const bezel = new THREE.Mesh(new THREE.BoxGeometry(W * 0.86, H * 0.86, 0.04), darkTrimMat);
    bezel.position.z = D * 0.39;
    group.add(bezel);

    // Front cover top accent strip (emerald glow)
    const accentStrip = new THREE.Mesh(new THREE.BoxGeometry(W * 0.72, 0.045, 0.05), glowMat);
    accentStrip.position.set(0, H * 0.34, D * 0.41);
    group.add(accentStrip);

    // Live OLED Display Screen
    const screenMat = new THREE.MeshBasicMaterial({ map: createInverterScreenTexture() });
    const screen = new THREE.Mesh(new THREE.PlaneGeometry(1.38, 1.04), screenMat);
    screen.position.set(0, 0.18, D * 0.415);
    group.add(screen);

    // Front lower ventilation slats
    for (let i = 0; i < 5; i++) {
        const slat = new THREE.Mesh(new THREE.BoxGeometry(1.36, 0.035, 0.05), heatsinkMat);
        slat.position.set(0, -0.62 - i * 0.085, D * 0.4);
        group.add(slat);
    }

    // Rear Aluminum Fin Heatsink Array (visible on 180° scroll rotation!)
    const finCount = 13;
    for (let f = 0; f < finCount; f++) {
        const fx = -W * 0.44 + (f / (finCount - 1)) * (W * 0.88);
        const fin = new THREE.Mesh(new THREE.BoxGeometry(0.035, H * 0.92, 0.22), heatsinkMat);
        fin.position.set(fx, 0, -D * 0.48);
        group.add(fin);
    }

    // Bottom DC PV Switch & Terminal Ports
    const switchKnob = new THREE.Mesh(new THREE.CylinderGeometry(0.11, 0.11, 0.14, 16), darkTrimMat);
    switchKnob.position.set(-0.55, -H / 2 - 0.06, 0.04);
    group.add(switchKnob);

    for (let p = 0; p < 5; p++) {
        const port = new THREE.Mesh(new THREE.CylinderGeometry(0.048, 0.048, 0.16, 12), heatsinkMat);
        port.position.set(-0.15 + p * 0.22, -H / 2 - 0.08, 0.02);
        group.add(port);
    }

    return group;
}

function buildBessCabinetModel() {
    const group = new THREE.Group();
    const W = 2.05;
    const H = 3.15;
    const D = 1.15;

    const cabinetMat = new THREE.MeshStandardMaterial({
        color: 0x1e293b,
        metalness: 0.65,
        roughness: 0.32,
    });
    const doorMat = new THREE.MeshStandardMaterial({
        color: 0x334155,
        metalness: 0.58,
        roughness: 0.28,
    });
    const amberAccent = new THREE.MeshStandardMaterial({
        color: 0xf59e0b,
        emissive: 0xd97706,
        emissiveIntensity: 0.5,
        metalness: 0.4,
        roughness: 0.3,
    });
    const cellGlowMat = new THREE.MeshStandardMaterial({
        color: 0x10b981,
        emissive: 0x10b981,
        emissiveIntensity: 1.5,
    });
    const glassMat = new THREE.MeshPhysicalMaterial({
        color: 0x0f172a,
        transparent: true,
        opacity: 0.35,
        roughness: 0.08,
        metalness: 0.1,
        clearcoat: 1.0,
    });

    // Main Steel Cabinet Shell
    const body = new THREE.Mesh(new THREE.BoxGeometry(W, H, D), cabinetMat);
    group.add(body);

    // Top HVAC Cooling Crown
    const hvac = new THREE.Mesh(new THREE.BoxGeometry(W * 0.94, 0.34, D * 0.94), doorMat);
    hvac.position.y = H / 2 + 0.17;
    group.add(hvac);

    // High-Voltage Amber Accent Band
    const band = new THREE.Mesh(new THREE.BoxGeometry(W + 0.03, 0.08, D + 0.03), amberAccent);
    band.position.y = H / 2 - 0.18;
    group.add(band);

    // Front Glass Window showing 8 Glowing LFP Battery Modules
    const winFrame = new THREE.Mesh(new THREE.BoxGeometry(W * 0.78, H * 0.72, 0.04), glassMat);
    winFrame.position.set(0, -0.08, D / 2 + 0.025);
    group.add(winFrame);

    for (let m = 0; m < 8; m++) {
        const my = 0.85 - m * 0.28;
        const mod = new THREE.Mesh(new THREE.BoxGeometry(W * 0.68, 0.19, 0.08), doorMat);
        mod.position.set(0, my, D / 2 - 0.02);
        group.add(mod);

        // Glowing SOC indicator bar on each battery rack
        const led = new THREE.Mesh(new THREE.BoxGeometry(0.45, 0.032, 0.09), cellGlowMat);
        led.position.set(0.32, my, D / 2 - 0.01);
        group.add(led);
    }

    // Rear Thermal Louvers & Industrial Fans (revealed mid-scroll!)
    const louverMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, metalness: 0.75, roughness: 0.35 });
    for (let i = 0; i < 10; i++) {
        const lv = new THREE.Mesh(new THREE.BoxGeometry(W * 0.76, 0.06, 0.06), louverMat);
        lv.position.set(0, 1.0 - i * 0.22, -D / 2 - 0.02);
        group.add(lv);
    }
    [-0.45, 0.45].forEach((fx) => {
        const fanRing = new THREE.Mesh(new THREE.TorusGeometry(0.28, 0.035, 12, 24), amberAccent);
        fanRing.position.set(fx, -0.95, -D / 2 - 0.03);
        group.add(fanRing);
    });

    return group;
}

function buildFloatingProps(skuIndex) {
    const group = new THREE.Group();
    const count = 14;

    const palette = [
        { color: 0xf59e0b, emissive: 0xd97706, geo: () => new THREE.OctahedronGeometry(0.11, 0) },
        { color: 0x10b981, emissive: 0x059669, geo: () => new THREE.TorusGeometry(0.11, 0.028, 10, 20) },
        { color: 0xfbbf24, emissive: 0xb45309, geo: () => new THREE.BoxGeometry(0.14, 0.22, 0.06) },
    ][skuIndex];

    const mat = new THREE.MeshStandardMaterial({
        color: palette.color,
        emissive: palette.emissive,
        emissiveIntensity: 0.45,
        metalness: 0.75,
        roughness: 0.22,
    });

    for (let i = 0; i < count; i++) {
        const mesh = new THREE.Mesh(palette.geo(), mat);
        const angle = (i / count) * Math.PI * 2;
        const radius = 2.0 + (i % 3) * 0.72;
        const y = ((i % 5) - 2) * 0.78;
        const z = ((i % 4) - 1.5) * 0.75;
        mesh.position.set(Math.cos(angle) * radius, y, z);
        mesh.rotation.set(i * 0.6, i * 0.9, i * 0.4);
        const s = 0.6 + (i % 4) * 0.28;
        mesh.scale.setScalar(s);
        mesh.userData = {
            basePos: mesh.position.clone(),
            speed: 0.5 + (i % 4) * 0.25,
            phase: i * 1.17,
        };
        group.add(mesh);
    }

    return group;
}

/* --------------------------------------------------------------------------
 * Main Showcase Bootstrap
 * ------------------------------------------------------------------------ */

function initSolar3DShowcase() {
    const trackEl = document.getElementById('solar3dTrack');
    const stageEl = document.getElementById('solar3dStage');
    const canvasEl = document.getElementById('solar3dCanvas');
    if (!trackEl || !stageEl || !canvasEl) return;

    // UI References
    const watermarkEl   = document.getElementById('s3dWatermark');
    const phaseTagEl    = document.getElementById('s3dPhaseTag');
    const phaseTitleEl  = document.getElementById('s3dPhaseTitle');
    const phaseDescEl   = document.getElementById('s3dPhaseDesc');
    const specALabelEl  = document.getElementById('s3dSpecALabel');
    const specAValEl    = document.getElementById('s3dSpecAVal');
    const specBLabelEl  = document.getElementById('s3dSpecBLabel');
    const specBValEl    = document.getElementById('s3dSpecBVal');
    const progressBarEl = document.getElementById('s3dProgressBar');
    const progressPctEl = document.getElementById('s3dProgressPct');
    const hudThumbEl    = document.getElementById('s3dHudThumb');
    const hudBrandEl    = document.getElementById('s3dHudBrand');
    const hudNameEl     = document.getElementById('s3dHudName');
    const hudPowerEl    = document.getElementById('s3dHudPower');
    const hudQuoteBtn   = document.getElementById('s3dHudQuoteBtn');
    const autoSpinBtn   = document.getElementById('s3dAutoSpinBtn');
    const switcherBtns  = document.querySelectorAll('[data-s3d-sku]');

    // Three.js Renderer
    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            canvas: canvasEl,
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance',
        });
    } catch (e) {
        return; // Graceful fallback if WebGL disabled
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.22;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(36, 1, 0.1, 100);
    camera.position.set(0, 0.15, 7.6);

    // Studio Lighting Rig
    const ambient = new THREE.AmbientLight(0xffffff, 0.95);
    scene.add(ambient);

    const keyLight = new THREE.DirectionalLight(0xffffff, 2.3);
    keyLight.position.set(4.5, 6, 6);
    scene.add(keyLight);

    const fillLight = new THREE.DirectionalLight(0x38bdf8, 1.35);
    fillLight.position.set(-5.5, 2.5, 4);
    scene.add(fillLight);

    const rimLight = new THREE.PointLight(0xf59e0b, 3.2, 22);
    rimLight.position.set(2.5, -2.5, -4.5);
    scene.add(rimLight);

    const backFill = new THREE.DirectionalLight(0xe2e8f0, 1.45);
    backFill.position.set(0, 2, -6);
    scene.add(backFill);

    // Build all 3 models + orbiting props
    const models = [
        buildSolarPanelModel(),
        buildHybridInverterModel(),
        buildBessCabinetModel(),
    ];
    const propsGroups = [
        buildFloatingProps(0),
        buildFloatingProps(1),
        buildFloatingProps(2),
    ];

    const heroRoot = new THREE.Group();
    scene.add(heroRoot);

    models.forEach((m, idx) => {
        m.visible = idx === 0;
        heroRoot.add(m);
    });
    propsGroups.forEach((p, idx) => {
        p.visible = idx === 0;
        scene.add(p);
    });

    // State
    let activeSkuIndex = 0;
    let lastPhaseIndex = -1;
    let scrollProgress = 0;
    let smoothProgress = 0;
    let autoSpin = false;
    let autoSpinAngle = 0;
    let isVisible = true;

    // Interactive Grab-to-Rotate + Pointer Parallax State
    let isDragging = false;
    let lastX = 0;
    let lastY = 0;
    let targetDragRotY = 0;
    let targetDragRotX = 0;
    let currentDragRotY = 0;
    let currentDragRotX = 0;
    let pointerNormX = 0;
    let pointerNormY = 0;
    let switchPopScale = 1;

    function resize() {
        const rect = stageEl.getBoundingClientRect();
        const w = Math.max(rect.width, 320);
        const h = Math.max(rect.height, 420);
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        // Pull camera slightly further back on narrow mobile screens
        camera.position.z = w < 640 ? 9.4 : w < 1024 ? 8.4 : 7.4;
        camera.updateProjectionMatrix();
    }
    resize();
    window.addEventListener('resize', resize, { passive: true });

    // Update UI Copy for active SKU + Scroll Phase
    function updatePhaseCopy(sku, phaseIdx, force = false) {
        if (!force && phaseIdx === lastPhaseIndex) return;
        lastPhaseIndex = phaseIdx;
        const ph = sku.phases[phaseIdx] || sku.phases[0];

        if (phaseTagEl) {
            phaseTagEl.textContent = ph.tag;
            phaseTagEl.style.color = sku.accent;
            phaseTagEl.style.background = sku.accentSoft;
        }
        if (phaseTitleEl) phaseTitleEl.textContent = ph.title;
        if (phaseDescEl) phaseDescEl.textContent = ph.desc;
        if (specALabelEl) specALabelEl.textContent = ph.specA.label;
        if (specAValEl) specAValEl.textContent = ph.specA.value;
        if (specBLabelEl) specBLabelEl.textContent = ph.specB.label;
        if (specBValEl) specBValEl.textContent = ph.specB.value;
    }

    function selectSku(idx) {
        if (idx < 0 || idx >= HARDWARE_SKUS.length) return;
        activeSkuIndex = idx;
        const sku = HARDWARE_SKUS[idx];

        // Swap 3D models & floating props with pop transition
        models.forEach((m, i) => { m.visible = i === idx; });
        propsGroups.forEach((p, i) => { p.visible = i === idx; });
        switchPopScale = 0.72;
        targetDragRotY = 0;
        targetDragRotX = 0;

        // Swap lighting accents & backdrop gradient
        fillLight.color.setHex(sku.lightColor);
        rimLight.color.setHex(sku.rimColor);
        stageEl.style.background = sku.bgGradient;

        if (watermarkEl) watermarkEl.textContent = sku.watermark;
        const activeBtn = document.querySelector(`[data-s3d-sku="${idx}"]`);
        const resolvedThumb = (activeBtn && activeBtn.dataset.thumb) ? activeBtn.dataset.thumb : sku.thumb;
        if (hudThumbEl) hudThumbEl.src = resolvedThumb;
        if (hudBrandEl) {
            hudBrandEl.textContent = sku.brand;
            hudBrandEl.style.color = sku.accent;
        }
        if (hudNameEl) hudNameEl.textContent = sku.name;
        if (hudPowerEl) hudPowerEl.textContent = sku.power;
        if (hudQuoteBtn) hudQuoteBtn.dataset.interest = sku.quoteInterest;

        switcherBtns.forEach((btn) => {
            const bIdx = Number(btn.getAttribute('data-s3d-sku'));
            const active = bIdx === idx;
            btn.classList.toggle('s3d-sku-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        const phaseIdx = scrollProgress < 0.34 ? 0 : scrollProgress < 0.74 ? 1 : 2;
        updatePhaseCopy(sku, phaseIdx, true);
    }

    // Bind Switcher Buttons
    switcherBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            selectSku(Number(btn.getAttribute('data-s3d-sku')));
        });
    });

    // Bind Auto-Spin button
    if (autoSpinBtn) {
        autoSpinBtn.addEventListener('click', () => {
            autoSpin = !autoSpin;
            autoSpinBtn.classList.toggle('s3d-btn-active', autoSpin);
            autoSpinBtn.textContent = autoSpin ? '⏸ Pause 360°' : '↻ Auto-Spin 360°';
        });
    }

    // Bind Sticky HUD Quote Button -> Pre-selects product in Contact form & scrolls smoothly
    if (hudQuoteBtn) {
        hudQuoteBtn.addEventListener('click', () => {
            const sku = HARDWARE_SKUS[activeSkuIndex];
            const contactSec = document.getElementById('contact');
            if (contactSec) {
                contactSec.scrollIntoView({ behavior: 'smooth' });
            }
            // Trigger Alpine chip selection if present
            setTimeout(() => {
                document.querySelectorAll('#contact button').forEach((btn) => {
                    if (btn.textContent && btn.textContent.trim() === sku.quoteInterest) {
                        btn.click();
                    }
                });
            }, 350);
        });
    }

    // Grab-to-Rotate Pointer Events (Desktop + Touch)
    canvasEl.addEventListener('pointerdown', (e) => {
        isDragging = true;
        lastX = e.clientX;
        lastY = e.clientY;
        canvasEl.style.cursor = 'grabbing';
        canvasEl.setPointerCapture(e.pointerId);
    });
    canvasEl.addEventListener('pointermove', (e) => {
        const rect = stageEl.getBoundingClientRect();
        pointerNormX = ((e.clientX - rect.left) / rect.width) * 2 - 1;
        pointerNormY = ((e.clientY - rect.top) / rect.height) * 2 - 1;

        if (!isDragging) return;
        const dx = e.clientX - lastX;
        const dy = e.clientY - lastY;
        lastX = e.clientX;
        lastY = e.clientY;
        targetDragRotY += dx * 0.011;
        targetDragRotX = Math.max(-0.55, Math.min(0.55, targetDragRotX + dy * 0.007));
    });
    const endDrag = () => {
        isDragging = false;
        canvasEl.style.cursor = 'grab';
    };
    canvasEl.addEventListener('pointerup', endDrag);
    canvasEl.addEventListener('pointercancel', endDrag);

    // Scroll Progress Calculation (works with GSAP ScrollTrigger or native scroll fallback)
    function computeScrollProgress() {
        const rect = trackEl.getBoundingClientRect();
        const scrollable = Math.max(1, trackEl.offsetHeight - window.innerHeight);
        const passed = -rect.top;
        scrollProgress = Math.max(0, Math.min(1, passed / scrollable));
    }

    if (window.gsap && window.ScrollTrigger) {
        window.gsap.registerPlugin(window.ScrollTrigger);
        window.ScrollTrigger.create({
            trigger: trackEl,
            start: 'top top',
            end: 'bottom bottom',
            scrub: true,
            onUpdate: (self) => {
                scrollProgress = self.progress;
            },
        });
    } else {
        window.addEventListener('scroll', computeScrollProgress, { passive: true });
    }
    computeScrollProgress();

    // Pause WebGL render loop when offscreen
    const io = new IntersectionObserver(
        (entries) => {
            isVisible = entries[0]?.isIntersecting ?? true;
        },
        { threshold: 0.01 }
    );
    io.observe(trackEl);

    // Initialize SKU 0
    selectSku(0);

    // Main 60fps Animation Loop
    const clock = new THREE.Clock();
    function animate() {
        requestAnimationFrame(animate);
        if (!isVisible) return;

        const dt = Math.min(clock.getDelta(), 0.05);
        const t = clock.elapsedTime;

        // Smooth scroll interpolation
        smoothProgress += (scrollProgress - smoothProgress) * 0.09;

        // Update progress bar & phase copy
        const pct = Math.round(smoothProgress * 100);
        if (progressBarEl) progressBarEl.style.width = `${pct}%`;
        if (progressPctEl) progressPctEl.textContent = `${pct}%`;

        const phaseIdx = smoothProgress < 0.34 ? 0 : smoothProgress < 0.74 ? 1 : 2;
        updatePhaseCopy(HARDWARE_SKUS[activeSkuIndex], phaseIdx);

        // Watermark kinetic parallax behind the 3D hardware
        if (watermarkEl) {
            const shiftX = (0.5 - smoothProgress) * 90;
            watermarkEl.style.transform = `translate3d(${shiftX.toFixed(1)}px, 0, 0)`;
        }

        // Smooth drag & auto-spin accumulation
        if (autoSpin && !isDragging) {
            autoSpinAngle += dt * 0.75;
        }
        currentDragRotY += (targetDragRotY - currentDragRotY) * 0.1;
        currentDragRotX += (targetDragRotX - currentDragRotX) * 0.1;
        switchPopScale += (1 - switchPopScale) * 0.12;

        // DialedCoffee-style 360° Scroll Choreography:
        // 0.0 -> 0.5 rotates smoothly to 180° (rear engineering), 0.5 -> 1.0 finishes full 360°
        const scrollRotY = smoothProgress * Math.PI * 2 + 0.32;
        const scrollTiltX = Math.sin(smoothProgress * Math.PI) * 0.24 - 0.06;
        const scrollTiltZ = Math.sin(smoothProgress * Math.PI * 2) * 0.1;
        const floatY = Math.sin(t * 1.65) * 0.09;

        heroRoot.rotation.y = scrollRotY + currentDragRotY + autoSpinAngle + pointerNormX * 0.14;
        heroRoot.rotation.x = scrollTiltX + currentDragRotX - pointerNormY * 0.09;
        heroRoot.rotation.z = scrollTiltZ;
        heroRoot.position.y = floatY;
        heroRoot.scale.setScalar(switchPopScale);

        // Animate orbiting depth props
        const activeProps = propsGroups[activeSkuIndex];
        if (activeProps) {
            activeProps.rotation.y = smoothProgress * 2.2 + t * 0.14;
            activeProps.children.forEach((child) => {
                const { basePos, speed, phase } = child.userData;
                child.position.y = basePos.y + Math.sin(t * speed + phase) * 0.18;
                child.rotation.x += dt * 0.45 * speed;
                child.rotation.y += dt * 0.65 * speed;
            });
        }

        renderer.render(scene, camera);
    }

    animate();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSolar3DShowcase);
} else {
    initSolar3DShowcase();
}
