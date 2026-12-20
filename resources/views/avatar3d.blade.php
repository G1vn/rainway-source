<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $user->name }} - RONIX Avatar Preview</title>
<style>
*{box-sizing:border-box}html,body{margin:0;width:100%;height:100%;overflow:hidden!important;scrollbar-width:none;background:#fff;font-family:Arial,sans-serif}html::-webkit-scrollbar,body::-webkit-scrollbar{display:none}
.preview-card{width:100%;height:100%;display:flex;flex-direction:column;overflow:hidden}#wrap{flex:1;min-height:0;width:100%;overflow:hidden;background:radial-gradient(circle at 50% 35%,#fff,#dce5f0)}#wrap canvas{display:block;width:100%;height:100%;touch-action:none}
.preview-controls{flex:none;display:flex;justify-content:center;align-items:center;gap:14px;padding:8px}.preview-controls button{border:0;border-radius:4px;padding:9px 13px;background:#0875ad;color:white;cursor:pointer}.preview-controls label{display:flex;align-items:center;gap:8px;color:#555;font-size:13px}.preview-controls input{width:120px}
</style>
</head>
<body>
<div class="preview-card">
<div id="wrap" aria-label="Classic RONIX avatar preview"></div>
<div class="preview-controls">
<button type="button" id="rotateToggle" aria-pressed="true">Pause Rotation</button>
<label for="zoom">Zoom <input id="zoom" type="range" min="6" max="18" step=".2" value="12"></label>
</div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
<script>
(function(){
const wrap=document.getElementById('wrap');
if(!window.THREE||!THREE.GLTFLoader){wrap.textContent='The 3D viewer could not load. Please refresh.';return;}
const female=@json(($user->body_type ?? 'man') === 'girl');
const scene=new THREE.Scene();scene.background=new THREE.Color('#e8ecf2');
const camera=new THREE.PerspectiveCamera(32,1,.1,100);camera.position.set(0,2.2,8.5);
const renderer=new THREE.WebGLRenderer({antialias:true});renderer.setPixelRatio(Math.min(devicePixelRatio||1,2));renderer.outputEncoding=THREE.sRGBEncoding;wrap.appendChild(renderer.domElement);
scene.add(new THREE.AmbientLight(0xffffff,.8));const light=new THREE.DirectionalLight(0xffffff,.75);light.position.set(-4,7,8);scene.add(light);
const avatar=new THREE.Group();scene.add(avatar);
const modelUrl=female?'/models/ronixgirl.glb':'/models/ronixboy.glb';
const loader=new THREE.GLTFLoader();
loader.load(modelUrl,function(gltf){
  const model=gltf.scene;
  const bounds=new THREE.Box3().setFromObject(model);
  const size=bounds.getSize(new THREE.Vector3());
  const center=bounds.getCenter(new THREE.Vector3());
  const maxDimension=Math.max(size.x,size.y,size.z)||1;
  model.scale.setScalar(3.5/maxDimension);
  model.position.set(-center.x*model.scale.x,-center.y*model.scale.y,-center.z*model.scale.z);
  avatar.add(model);
},undefined,function(){
  wrap.textContent='The original RONIX avatar model could not be loaded. Please check the model files and refresh.';
});
let autoRotate=true,drag=false,lastX=0,lastY=0;
const canvas=renderer.domElement;
canvas.addEventListener('pointerdown',e=>{drag=true;lastX=e.clientX;lastY=e.clientY;canvas.setPointerCapture(e.pointerId)});
canvas.addEventListener('pointermove',e=>{if(!drag)return;avatar.rotation.y+=(e.clientX-lastX)*.01;avatar.rotation.x=Math.max(-.3,Math.min(.3,avatar.rotation.x+(e.clientY-lastY)*.005));lastX=e.clientX;lastY=e.clientY});
canvas.addEventListener('pointerup',()=>drag=false);canvas.addEventListener('pointercancel',()=>drag=false);
document.getElementById('rotateToggle').addEventListener('click',function(){autoRotate=!autoRotate;this.textContent=autoRotate?'Pause Rotation':'Resume Rotation';this.setAttribute('aria-pressed',String(autoRotate))});
document.getElementById('zoom').addEventListener('input',e=>{camera.position.z=Number(e.target.value)*.72;camera.lookAt(0,0,0)});
function resize(){const w=Math.max(1,wrap.clientWidth),h=Math.max(1,wrap.clientHeight);renderer.setSize(w,h,false);camera.aspect=w/h;camera.updateProjectionMatrix();camera.lookAt(0,0,0)}
window.addEventListener('resize',resize);resize();
function animate(){requestAnimationFrame(animate);if(autoRotate&&!drag)avatar.rotation.y+=.004;renderer.render(scene,camera)}animate();
})();
</script>
</body>
</html>