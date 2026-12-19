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
        @if (!empty($embed))
        html, body { width:100%; height:100%; min-height:0; margin:0; overflow:hidden; background:#e8ecf2; }
        body.avatar-embed .preview-page { width:100%; max-width:none; height:100%; margin:0; padding:0; }
        body.avatar-embed .preview-card { width:100%; height:100%; padding:0; border:0; background:transparent; }
        body.avatar-embed .preview-title,
        body.avatar-embed .equipped,
        body.avatar-embed .preview-card > .hint,
        body.avatar-embed .back { display:none !important; }
        body.avatar-embed #wrap { width:100%; height:370px; min-height:370px; border:0; border-radius:0; }
        body.avatar-embed .preview-controls { margin:6px 4px; gap:6px; }
        body.avatar-embed .preview-controls button { padding:6px 9px; font-size:12px; }
        body.avatar-embed .preview-controls label { font-size:12px; }
        body.avatar-embed .preview-controls input { width:82px; }
        @endif
    </style>
</head>
<body class="{{ !empty($embed) ? 'avatar-embed' : '' }}">
<div class="preview-page">
    <section class="preview-card">
        <h1 class="preview-title">{{ $user->name }}'s Avatar</h1>
        <div id="wrap" aria-label="Interactive block-style avatar preview"><p class="hint">Loading avatar preview…</p></div>
        <div class="preview-controls">
            <button type="button" id="rotateToggle" aria-pressed="true">Pause Rotation</button>
            <button type="button" id="resetView">Reset View</button>
            <label for="zoom">Zoom <input id="zoom" type="range" min="5" max="11" step="0.2" value="8"></label>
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
        <p class="hint">Drag the avatar to rotate it. Body colors are shown on the model; equipped catalog items are listed below.</p>
        <a class="back" href="{{ route('avatar') }}">Back to Avatar</a>
    </section>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script>
(function () {
    const wrap = document.getElementById('wrap');
    if (!window.THREE) {
        wrap.innerHTML = '<p class="preview-error">The 3D library could not load. Please refresh the page or check your connection.</p>';
        return;
    }
    const PALETTE = {
        364:'#5A4C42',217:'#7C5C46',359:'#AF9483',18:'#CC8E69',125:'#EAB892',
        361:'#564236',192:'#694028',351:'#BC9B5D',352:'#C7AC78',5:'#D7C59A',
        153:'#957977',1007:'#A34B4B',101:'#DA867A',1025:'#FFC9C9',330:'#FF98DC',
        135:'#74869D',305:'#527CAE',11:'#80BBDC',1026:'#B1A7FF',321:'#A75E9B',
        107:'#008F9C',310:'#5B9A4C',317:'#7C9C6B',29:'#A1C48C',105:'#E29B40',
        24:'#F5CD30',334:'#F8D96D',199:'#635F62',1002:'#CDCDCD',1001:'#F8F8F8',
        26:'#1B2A35',1016:'#FF66CC',1004:'#FF0000',21:'#C4281C',1015:'#AA00AA',
        1010:'#0000FF',1012:'#2154B9',226:'#FDEA8D',37:'#4B974B'
    };
    const parts = @json([
        'Head' => $user->Head, 'Torso' => $user->Torso,
        'LeftArm' => $user->LeftArm, 'RightArm' => $user->RightArm,
        'LeftLeg' => $user->LeftLeg, 'RightLeg' => $user->RightLeg
    ]);
    const colorFor = value => PALETTE[String(value)] || '#EAB892';
    const scene = new THREE.Scene();
    scene.background = new THREE.Color('#e8ecf2');
    const camera = new THREE.PerspectiveCamera(35, 1, 0.1, 100);
    const defaultCameraZ = 8;
    camera.position.set(0, 0.35, defaultCameraZ);
    const renderer = new THREE.WebGLRenderer({antialias:true, alpha:false});
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    wrap.innerHTML = '';
    wrap.appendChild(renderer.domElement);
    scene.add(new THREE.HemisphereLight(0xffffff, 0x8794a5, 1.15));
    const light = new THREE.DirectionalLight(0xffffff, 1.0);
    light.position.set(-3, 6, 8); scene.add(light);
    const character = new THREE.Group();
    const material = color => new THREE.MeshLambertMaterial({color});
    const addBox = (w,h,d,color,x,y,z=0) => {
        const mesh = new THREE.Mesh(new THREE.BoxGeometry(w,h,d), material(color));
        mesh.position.set(x,y,z); character.add(mesh); return mesh;
    };
    const addSphere = (radius,color,x,y,z) => {
        const mesh = new THREE.Mesh(new THREE.SphereGeometry(radius,16,12), material(color));
        mesh.position.set(x,y,z); character.add(mesh);
    };
    // RONIX classic block body presets. Both keep the familiar blocky Roblox silhouette.
    const isGirlBody = @json(($user->body_type ?? 'man') === 'girl');
    const legWidth = isGirlBody ? 0.76 : 0.82;
    const torsoWidth = isGirlBody ? 1.48 : 1.65;
    const armWidth = isGirlBody ? 0.54 : 0.58;
    addBox(legWidth,1.28,0.72,colorFor(parts.LeftLeg),-0.41,-1.43);
    addBox(legWidth,1.28,0.72,colorFor(parts.RightLeg),0.41,-1.43);
    addBox(torsoWidth,1.48,0.76,colorFor(parts.Torso),0,0.05);
    addBox(armWidth,1.42,0.66,colorFor(parts.LeftArm),-1.08,0.04);
    addBox(armWidth,1.42,0.66,colorFor(parts.RightArm),1.08,0.04);
    addBox(1.02,1.02,0.9,colorFor(parts.Head),0,1.32);
    // Simple friendly face on the front of the head.
    addSphere(0.065,'#292929',-0.22,1.43,0.47);
    addSphere(0.065,'#292929',0.22,1.43,0.47);
    addBox(0.28,0.045,0.025,'#713f35',0,1.12,0.47);
    // Neck connector, mostly hidden between head and torso.
    addBox(0.34,0.22,0.34,colorFor(parts.Torso),0,0.86);
    scene.add(character);

    // Load the real Pal Hair mesh exported from Roblox Studio.
    // The source PNG texture was not included, so use a natural brown material.
    async function addDefaultBaconHair() {
        try {
            const response = await fetch('/models/palhair.mesh.deflate', { cache: 'no-cache' });
            if (!response.ok) throw new Error('Hair mesh request failed: ' + response.status);
            if (!('DecompressionStream' in window)) throw new Error('This browser cannot unpack the hair mesh.');

            const compressed = new Uint8Array(await response.arrayBuffer());
            let bytes = null;
            let unpackError = null;

            // A small trailing padding difference can occur when binary assets are stored.
            // Try the original bytes first, then trim at most four trailing bytes.
            for (let trim = 0; trim <= 4 && trim < compressed.length; trim++) {
                try {
                    const candidate = compressed.subarray(0, compressed.length - trim);
                    const stream = new Blob([candidate]).stream().pipeThrough(new DecompressionStream('deflate'));
                    const unpacked = await new Response(stream).arrayBuffer();
                    const probe = new DataView(unpacked);
                    const validHeader = unpacked.byteLength >= 8 &&
                        String.fromCharCode(probe.getUint8(0), probe.getUint8(1), probe.getUint8(2), probe.getUint8(3)) === 'RNXH';
                    if (validHeader) {
                        bytes = unpacked;
                        break;
                    }
                } catch (error) {
                    unpackError = error;
                }
            }
            if (!bytes) throw unpackError || new Error('The hair mesh file could not be unpacked.');
            const data = new DataView(bytes);

            const vertexCount = data.getUint16(4, true);
            const faceCount = data.getUint16(6, true);
            const expectedLength = 8 + (vertexCount * 6) + (faceCount * 6);
            if (data.byteLength !== expectedLength || !vertexCount || !faceCount) {
                throw new Error('The hair mesh data is incomplete.');
            }

            const positions = new Float32Array(vertexCount * 3);
            let offset = 8;
            for (let i = 0; i < positions.length; i++, offset += 2) {
                positions[i] = (data.getInt16(offset, true) / 32767) * 1.22;
            }

            const indices = new Uint16Array(faceCount * 3);
            for (let i = 0; i < indices.length; i++, offset += 2) {
                indices[i] = data.getUint16(offset, true);
            }

            const hairGeometry = new THREE.BufferGeometry();
            hairGeometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
            hairGeometry.setIndex(new THREE.BufferAttribute(indices, 1));
            hairGeometry.computeVertexNormals();
            hairGeometry.computeBoundingSphere();

            const hairMaterial = new THREE.MeshLambertMaterial({
                color: 0x8b572f,
                side: THREE.DoubleSide
            });
            const hair = new THREE.Mesh(hairGeometry, hairMaterial);
            hair.name = 'RONIX_Default_Pal_Hair';
            // The exported mesh is centered above the block head and faces the avatar.
            hair.rotation.y = Math.PI;
            hair.position.set(0, 1.62, 0);
            character.add(hair);
        } catch (error) {
            console.error('RONIX default Pal Hair could not be loaded:', error);
        }
    }
    addDefaultBaconHair();
    function resize() {
        const w=Math.max(1,wrap.clientWidth), h=Math.max(1,wrap.clientHeight);
        renderer.setSize(w,h,false); camera.aspect=w/h; camera.updateProjectionMatrix();
    }
    window.addEventListener('resize',resize); resize();
    let dragging=false,lastX=0,lastY=0,autoRotate=true;
    const canvas=renderer.domElement;
    canvas.addEventListener('pointerdown',e=>{dragging=true;lastX=e.clientX;lastY=e.clientY;canvas.setPointerCapture(e.pointerId);});
    canvas.addEventListener('pointermove',e=>{
        if(!dragging)return;
        character.rotation.y+=(e.clientX-lastX)*0.01;
        character.rotation.x=Math.max(-0.35,Math.min(0.35,character.rotation.x+(e.clientY-lastY)*0.005));
        lastX=e.clientX;lastY=e.clientY;
    });
    const stopDrag=()=>dragging=false;
    canvas.addEventListener('pointerup',stopDrag);canvas.addEventListener('pointercancel',stopDrag);
    canvas.addEventListener('wheel',e=>{
        e.preventDefault();camera.position.z=Math.max(5,Math.min(11,camera.position.z+Math.sign(e.deltaY)*0.45));
        document.getElementById('zoom').value=camera.position.z;
    },{passive:false});
    document.getElementById('rotateToggle').addEventListener('click',function(){
        autoRotate=!autoRotate;this.textContent=autoRotate?'Pause Rotation':'Resume Rotation';this.setAttribute('aria-pressed',String(autoRotate));
    });
    document.getElementById('resetView').addEventListener('click',()=>{
        character.rotation.set(0,0,0);camera.position.set(0,0.35,defaultCameraZ);document.getElementById('zoom').value=defaultCameraZ;
    });
    document.getElementById('zoom').addEventListener('input',e=>{camera.position.z=Number(e.target.value);});
    function animate(){requestAnimationFrame(animate);if(autoRotate&&!dragging)character.rotation.y+=0.004;renderer.render(scene,camera);}
    animate();
})();
</script>>
</body>
</html>