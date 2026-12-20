<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $user->name }} - RONIX Avatar Preview</title>
<style>
*{box-sizing:border-box}
html,body{margin:0;width:100%;height:100%;overflow:hidden;background:#c5a078;font-family:Arial,sans-serif}
.preview-card{position:relative;width:100%;height:100%;overflow:hidden}
#wrap{position:absolute;inset:0;overflow:hidden;background:radial-gradient(ellipse at 52% 38%,rgba(255,244,210,.78) 0%,rgba(244,215,170,.24) 37%,transparent 61%),linear-gradient(135deg,#d7b98f 0%,#b58e65 58%,#815d40 100%)}
#wrap:before,#wrap:after{content:"";position:absolute;width:3px;height:3px;border-radius:50%;background:#fff4d5;box-shadow:0 0 7px 3px rgba(255,242,207,.5);z-index:2;pointer-events:none}
#wrap:before{left:14%;top:21%}
#wrap:after{left:75%;top:15%;width:2px;height:2px}
#wrap canvas{display:block;width:100%;height:100%;touch-action:pan-y}
.rig-switch{position:absolute;top:10px;right:10px;z-index:4;display:flex;gap:0;padding:2px;background:#fff;border-radius:18px;box-shadow:0 1px 2px #0002}
.rig-switch button{border:0;border-radius:15px;background:transparent;color:#555;font-size:12px;line-height:20px;padding:0 10px;cursor:default}
.rig-switch button.active{background:#0875ad;color:#fff}
.preview-action{position:absolute;bottom:10px;z-index:4;width:40px;height:39px;border:0;border-radius:3px;background:#fff;color:#222;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:16px;box-shadow:0 1px 2px #0002}
.preview-action.hat{left:10px}
.preview-action.mode{right:10px;font-size:16px}
.preview-action svg{width:21px;height:21px;fill:#222}
#viewer-error{position:absolute;z-index:5;left:10px;right:10px;top:48%;transform:translateY(-50%);padding:10px;background:#fff;color:#333;text-align:center;font-size:12px}
</style>
</head>
<body>
<div class="preview-card">
  <div id="wrap" aria-label="RONIX classic avatar preview"></div>
  <div class="rig-switch" aria-label="Avatar rig">
    <button type="button" class="active" aria-pressed="true">R6</button>
    <button type="button" disabled aria-pressed="false" title="The R15 model is not available yet">R15</button>
  </div>
  <a class="preview-action hat" href="/shop" title="Browse avatar items" aria-label="Browse avatar items">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 16.7c.2-1.1 1.1-1.8 2.3-2l2.1-.3 1.1-4.1c.4-1.4 1.7-2.3 3.5-2.3s3.1.9 3.5 2.3l1.1 4.1 2.1.3c1.2.2 2.1.9 2.3 2l.2 1.3H2.8l.2-1.3Zm2.1 3h13.8v1.2H5.1v-1.2Z"/></svg>
  </a>
  <button class="preview-action mode" id="threeD" type="button" title="Open the full 3D preview">3D</button>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
<script>
(function(){
  const wrap=document.getElementById('wrap');
  const fail=(message)=>{const box=document.createElement('div');box.id='viewer-error';box.textContent=message;wrap.appendChild(box);};
  if(!window.THREE||!THREE.GLTFLoader){fail('The 3D viewer could not load. Please refresh.');return;}

  const female=@json(($user->body_type ?? 'man') === 'girl');
  const scene=new THREE.Scene();
  const camera=new THREE.PerspectiveCamera(32,1,.1,100);
  camera.position.set(0,2.15,8.5);
  const renderer=new THREE.WebGLRenderer({antialias:true,alpha:true});
  renderer.setPixelRatio(Math.min(window.devicePixelRatio||1,2));
  renderer.outputEncoding=THREE.sRGBEncoding;
  renderer.toneMapping=THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure=1.25;
  wrap.appendChild(renderer.domElement);

  scene.add(new THREE.HemisphereLight(0xffffff,0x8c6949,1.25));
  scene.add(new THREE.AmbientLight(0xffffff,.7));
  const keyLight=new THREE.DirectionalLight(0xffffff,1.35);
  keyLight.position.set(-4,7,8);scene.add(keyLight);
  const fillLight=new THREE.DirectionalLight(0xffffff,.45);
  fillLight.position.set(5,2,4);scene.add(fillLight);

  const avatar=new THREE.Group();scene.add(avatar);
  const loader=new THREE.GLTFLoader();
  let baseScale=1,headTargets=[];
  const modelUrl=female?'/models/ronixgirl.glb':'/models/ronixboy.glb';

  function applyScaling(values){
    const height=Number(values.height??100)/100;
    const width=Number(values.width??100)/100;
    const head=Number(values.head??100)/100;
    const proportion=Number(values.proportion??0)/100;
    const bodyType=Number(values.bodyType??0)/100;
    avatar.scale.set(width*(1+bodyType*.12),height*(1+proportion*.08),width);
    headTargets.forEach(({object,scale})=>{
      object.scale.set(scale.x*head,scale.y*head,scale.z*head);
    });
  }

  loader.load(modelUrl,function(gltf){
    const model=gltf.scene;
    const bounds=new THREE.Box3().setFromObject(model);
    const size=bounds.getSize(new THREE.Vector3());
    const center=bounds.getCenter(new THREE.Vector3());
    const maxDimension=Math.max(size.x,size.y,size.z)||1;
    baseScale=3.5/maxDimension;
    model.scale.setScalar(baseScale);
    model.position.set(-center.x*baseScale,-center.y*baseScale,-center.z*baseScale);
    avatar.add(model);

    const normalizedBounds=new THREE.Box3().setFromObject(model);
    const normalizedSize=normalizedBounds.getSize(new THREE.Vector3());
    const normalizedCenter=normalizedBounds.getCenter(new THREE.Vector3());
    const headFloor=normalizedCenter.y+normalizedSize.y*.24;
    model.traverse(object=>{
      if(!object.isMesh)return;
      const namedHead=/head/i.test(object.name||'');
      const objectBounds=new THREE.Box3().setFromObject(object);
      const objectCenter=objectBounds.getCenter(new THREE.Vector3());
      if(namedHead||objectCenter.y>=headFloor){
        headTargets.push({object,scale:object.scale.clone()});
      }
      if(object.material){
        const materials=Array.isArray(object.material)?object.material:[object.material];
        materials.forEach(material=>{material.needsUpdate=true});
      }
    });
    applyScaling({height:100,width:100,head:100,proportion:0,bodyType:0});
  },undefined,function(){
    fail('The original RONIX avatar model could not be loaded. Check the model files and refresh.');
  });

  function resize(){
    const w=Math.max(1,wrap.clientWidth),h=Math.max(1,wrap.clientHeight);
    renderer.setSize(w,h,false);
    camera.aspect=w/h;
    camera.updateProjectionMatrix();
    camera.lookAt(0,0,0);
  }
  window.addEventListener('resize',resize);resize();

  window.addEventListener('message',event=>{
    if(event.source!==window.parent||!event.data||event.data.type!=='ronix-avatar-scale')return;
    applyScaling(event.data.values||{});
  });

  document.getElementById('threeD').addEventListener('click',()=>{
    window.open('/avatar3d','_blank','noopener');
  });

  function render(){requestAnimationFrame(render);renderer.render(scene,camera);}
  render();
})();
</script>
</body>
</html>