<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $user->name }} - RONIX Avatar Preview</title>
    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; font-family: Arial, sans-serif; background: #e9e9e9; color: #444; }
        .preview-page { max-width: 900px; margin: 24px auto; padding: 16px; }
        .preview-card { background: #fff; border: 1px solid #d5d5d5; padding: 16px; }
        .preview-title { font-size: 21px; margin: 0 0 12px; }
        #wrap { width: 100%; height: min(68vh, 560px); min-height: 340px; background: radial-gradient(circle at 50% 35%, #ffffff, #dce5f0); border: 1px solid #d5dce5; border-radius: 8px; overflow: hidden; }
        .preview-controls { display:flex; flex-wrap:wrap; justify-content:center; align-items:center; gap:10px; margin:12px 0; }
        .preview-controls button { border:0; border-radius:5px; padding:9px 13px; background:#0875ad; color:#fff; cursor:pointer; }
        .preview-controls button[aria-pressed="true"] { background:#24516b; }
        .preview-controls label { display:flex; align-items:center; gap:8px; color:#555; font-size:13px; }
        .preview-controls input { width:120px; }
        .preview-error { padding:24px; text-align:center; color:#8a3030; }
        #wrap canvas { display: block; width: 100%; height: 100%; touch-action: none; }
        .hint { color: #666; text-align: center; margin: 10px 0 14px; }
        .back { display: inline-block; padding: 9px 14px; background: #0875ad; color: white; text-decoration: none; border-radius: 3px; }

        .equipped { margin-top: 18px; padding-top: 14px; border-top: 1px solid #ddd; }
        .equipped h2 { font-size: 18px; margin: 0 0 12px; }
        .equipped-grid { display: grid; grid-template-columns: repeat(auto-fill,minmax(110px,1fr)); gap: 12px; }
        .equipped-item { min-width: 0; padding: 8px; border: 1px solid #ddd; border-radius: 6px; text-align: center; background: #fafafa; }
        .equipped-item img { width: 100%; max-width: 110px; aspect-ratio: 1; object-fit: contain; display: block; margin: 0 auto 6px; }
        .equipped-item strong, .equipped-item small { display: block; overflow-wrap: anywhere; }
        .equipped-item strong { font-size: 13px; }
        .equipped-item small { color: #777; margin-top: 3px; }
        .item-placeholder { height: 110px; display: grid; place-items: center; color: #888; }
        @media(max-width:600px) { .preview-page { margin: 8px auto; padding: 8px; } #wrap { min-height: 300px; } }
    </style>
</head>
<body>
<div class="preview-page">
    <section class="preview-card">
        <h1 class="preview-title">Classic Roblox Bacon Avatar</h1>
        <div id="wrap" aria-label="Interactive 3D Roblox avatar preview"><p class="hint">Loading the real Roblox avatar…</p></div>
        <div class="preview-controls">
            <button type="button" id="rotateToggle" aria-pressed="true">Pause Rotation</button>
            <button type="button" id="resetView">Reset View</button>
            <label for="zoom">Zoom <input id="zoom" type="range" min="6" max="18" step="0.2" value="12"></label>
        </div>
        <section class="equipped">
            <h2>Equipped Items</h2>
            @if ($wornItems->isEmpty())
                <p class="hint">You are not wearing any catalog items yet. Wear items on the Avatar page and return here.</p>
            @else
                <div class="equipped-grid">
                    @foreach ($wornItems as $item)
                        <article class="equipped-item">
                            @if (!empty($item->thumbnail))
                                <img src="{{ $item->thumbnail }}" alt="{{ $item->itemname }}">
                            @else
                                <div class="item-placeholder">RONIX</div>
                            @endif
                            <strong>{{ $item->itemname }}</strong>
                            <small>{{ ucfirst($item->type) }}</small>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
        <p class="hint">This preview loads the actual 3D avatar worn by Roblox profile 12207076713. Drag to rotate.</p>
        <a class="back" href="{{ route('avatar') }}">Back to Avatar</a>
    </section>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/MTLLoader.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/OBJLoader.js"></script>
<script>
(function () {
    const wrap = document.getElementById("wrap");
    const apiUrl = @json(route("roblox.bacon-avatar"));
    const assetBaseUrl = @json(url("/api/ronix-bacon-assets"));
    if (!window.THREE || !THREE.MTLLoader || !THREE.OBJLoader) {
        wrap.innerHTML = '<p class="preview-error">The 3D viewer could not load. Please refresh the page.</p>';
        return;
    }

    const scene = new THREE.Scene();
    scene.background = new THREE.Color("#e8ecf2");
    const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 2000);
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.outputEncoding = THREE.sRGBEncoding;
    wrap.innerHTML = "";
    wrap.appendChild(renderer.domElement);

    // Use soft, balanced lighting so the avatar textures retain their intended colors.
    scene.add(new THREE.AmbientLight(0xffffff, 0.45));
    scene.add(new THREE.HemisphereLight(0xffffff, 0x777777, 0.35));
    const keyLight = new THREE.DirectionalLight(0xffffff, 0.45);
    keyLight.position.set(-4, 6, 8);
    scene.add(keyLight);
    const fillLight = new THREE.DirectionalLight(0xffffff, 0.12);
    fillLight.position.set(5, 2, -6);
    scene.add(fillLight);

    const character = new THREE.Group();
    scene.add(character);
    const wait = ms => new Promise(resolve => window.setTimeout(resolve, ms));
    function assetUrl(hash, type) {
        if (typeof hash !== "string" || !/^[a-f0-9]{32}$/i.test(hash)) {
            throw new Error("Roblox returned an invalid avatar asset reference.");
        }
        return assetBaseUrl + "/" + type + "/" + hash;
    }
    function loadWith(loader, url) {
        return new Promise((resolve, reject) => loader.load(url, resolve, undefined, reject));
    }
    async function getCompletedAvatar() {
        for (let attempt = 0; attempt < 10; attempt++) {
            const response = await fetch(apiUrl, { credentials: "same-origin", cache: "no-store" });
            const payload = await response.json().catch(() => ({}));
            if (!response.ok) throw new Error(payload.message || ("Avatar service returned HTTP " + response.status));
            if (payload.state === "Completed" && payload.model) return payload.model;
            if (payload.state !== "Pending" && payload.state !== "InReview") {
                throw new Error("Roblox avatar status: " + (payload.state || "Unavailable"));
            }
            wrap.querySelector(".hint")?.replaceChildren(document.createTextNode("Roblox is preparing the avatar…"));
            await wait(1200);
        }
        throw new Error("Roblox is still preparing this avatar. Please try again shortly.");
    }

    async function loadAvatar() {
        try {
            const details = await getCompletedAvatar();
            const manager = new THREE.LoadingManager();
            const materialLoader = new THREE.MTLLoader(manager);
            materialLoader.setCrossOrigin("anonymous");
            const materials = await loadWith(materialLoader, assetUrl(details.mtl, "mtl"));

            // Roblox textures are separate CDN files. Resolve every MTL texture through
            // the same-origin proxy so no texture silently falls back to the wrong host.
            materials.manager.setURLModifier(url => {
                const cleanUrl = String(url).split(/[?#]/)[0];
                let hash = cleanUrl.substring(cleanUrl.lastIndexOf("/") + 1);
                hash = hash.replace(/\\.(png|jpe?g|webp)$/i, "");
                return assetUrl(hash, "texture");
            });
            materials.preload();
            Object.keys(materials.materials).forEach(name => {
                const material = materials.materials[name];
                material.transparent = false;
                material.opacity = 1;
                material.alphaTest = 0;
                if (material.map) {
                    material.map.encoding = THREE.sRGBEncoding;
                    material.map.needsUpdate = true;
                }
                material.needsUpdate = true;
            });

            const objectLoader = new THREE.OBJLoader();
            objectLoader.setMaterials(materials);
            const object = await loadWith(objectLoader, assetUrl(details.obj, "obj"));
            const min = details.aabb.min, max = details.aabb.max;
            const center = new THREE.Vector3(
                (min.x + max.x) / 2,
                (min.y + max.y) / 2,
                (min.z + max.z) / 2
            );
            object.position.sub(center);
            object.traverse(node => {
                if (!node.isMesh) return;
                const list = Array.isArray(node.material) ? node.material : [node.material];
                list.forEach(material => {
                    if (!material) return;
                    material.side = THREE.DoubleSide;
                    material.transparent = false;
                    material.opacity = 1;
                    material.needsUpdate = true;
                });
            });
            character.add(object);

            const cameraData = details.camera.position;
            const baseCamera = new THREE.Vector3(
                cameraData.x - center.x,
                cameraData.y - center.y,
                cameraData.z - center.z
            );
            camera.fov = Math.max(18, Math.min(55, Number(details.camera.fov) || 32));
            const zoom = document.getElementById("zoom");
            function applyZoom(value) {
                camera.position.copy(baseCamera).multiplyScalar(12 / Number(value));
                camera.lookAt(0, 0, 0);
            }
            applyZoom(zoom.value);
            zoom.addEventListener("input", event => applyZoom(event.target.value));
            document.getElementById("resetView").addEventListener("click", () => {
                character.rotation.set(0, 0, 0);
                zoom.value = 12;
                applyZoom(12);
            });
            camera.updateProjectionMatrix();
        } catch (error) {
            console.error("RONIX real Roblox avatar failed to load:", error);
            wrap.innerHTML = '<p class="preview-error"></p>';
            wrap.querySelector(".preview-error").textContent = error.message || "The real Roblox avatar could not be loaded.";
        }
    }

    function resize() {
        const width = Math.max(1, wrap.clientWidth);
        const height = Math.max(1, wrap.clientHeight);
        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    }
    window.addEventListener("resize", resize);
    resize();

    let dragging = false, lastX = 0, lastY = 0, autoRotate = true;
    const canvas = renderer.domElement;
    canvas.addEventListener("pointerdown", event => {
        dragging = true;
        lastX = event.clientX;
        lastY = event.clientY;
        canvas.setPointerCapture(event.pointerId);
    });
    canvas.addEventListener("pointermove", event => {
        if (!dragging) return;
        character.rotation.y += (event.clientX - lastX) * 0.01;
        character.rotation.x = Math.max(-0.35, Math.min(0.35, character.rotation.x + (event.clientY - lastY) * 0.005));
        lastX = event.clientX;
        lastY = event.clientY;
    });
    const stopDrag = () => { dragging = false; };
    canvas.addEventListener("pointerup", stopDrag);
    canvas.addEventListener("pointercancel", stopDrag);
    document.getElementById("rotateToggle").addEventListener("click", function () {
        autoRotate = !autoRotate;
        this.textContent = autoRotate ? "Pause Rotation" : "Resume Rotation";
        this.setAttribute("aria-pressed", String(autoRotate));
    });
    function animate() {
        requestAnimationFrame(animate);
        if (autoRotate && !dragging) character.rotation.y += 0.004;
        renderer.render(scene, camera);
    }
    animate();
    loadAvatar();
})();
</script>
</body>
</html>