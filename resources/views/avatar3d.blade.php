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
        #wrap { width: 100%; height: min(68vh, 560px); min-height: 340px; background: #e8ecf2; }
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
        <h1 class="preview-title">{{ $user->name }}'s Avatar</h1>
        <div id="wrap" aria-label="Interactive block-style avatar preview"></div>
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
    const wrap = document.getElementById('wrap');
    const scene = new THREE.Scene();
    scene.background = new THREE.Color('#e8ecf2');
    const camera = new THREE.PerspectiveCamera(35, 1, 0.1, 100);
    camera.position.set(0, 0.4, 8);
    const renderer = new THREE.WebGLRenderer({antialias:true});
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    wrap.appendChild(renderer.domElement);
    scene.add(new THREE.AmbientLight(0xffffff, 0.85));
    const light = new THREE.DirectionalLight(0xffffff, 0.75);
    light.position.set(3, 5, 6); scene.add(light);
    const character = new THREE.Group();
    const addBox = (w,h,d,color,x,y) => {
        const mesh = new THREE.Mesh(new THREE.BoxGeometry(w,h,d), new THREE.MeshLambertMaterial({color}));
        mesh.position.set(x,y,0); character.add(mesh);
    };
    addBox(0.88,1.35,0.72,colorFor(parts.LeftLeg),-0.47,-1.45);
    addBox(0.88,1.35,0.72,colorFor(parts.RightLeg),0.47,-1.45);
    addBox(1.75,1.55,0.78,colorFor(parts.Torso),0,0.0);
    addBox(0.62,1.5,0.68,colorFor(parts.LeftArm),-1.18,0.0);
    addBox(0.62,1.5,0.68,colorFor(parts.RightArm),1.18,0.0);
    addBox(1.05,1.05,0.9,colorFor(parts.Head),0,1.35);
    scene.add(character);
    function resize() {
        const w = Math.max(1,wrap.clientWidth), h = Math.max(1,wrap.clientHeight);
        renderer.setSize(w,h,false); camera.aspect=w/h; camera.updateProjectionMatrix();
    }
    window.addEventListener('resize',resize); resize();
    let dragging=false,lastX=0;
    renderer.domElement.addEventListener('pointerdown',e=>{dragging=true;lastX=e.clientX;renderer.domElement.setPointerCapture(e.pointerId);});
    renderer.domElement.addEventListener('pointermove',e=>{if(dragging){character.rotation.y+=(e.clientX-lastX)*0.01;lastX=e.clientX;}});
    renderer.domElement.addEventListener('pointerup',()=>dragging=false);
    renderer.domElement.addEventListener('pointercancel',()=>dragging=false);
    function animate(){requestAnimationFrame(animate);if(!dragging)character.rotation.y+=0.003;renderer.render(scene,camera);}
    animate();
})();
</script>
</body>
</html>