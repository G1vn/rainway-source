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
<script>
(function(){
const wrap=document.getElementById('wrap');
if(!window.THREE){wrap.textContent='The 3D viewer could not load. Please refresh.';return;}
const female=@json(($user->body_type ?? 'man') === 'girl');
const scene=new THREE.Scene();scene.background=new THREE.Color('#e8ecf2');
const camera=new THREE.PerspectiveCamera(32,1,.1,100);camera.position.set(0,2.2,8.5);
const renderer=new THREE.WebGLRenderer({antialias:true});renderer.setPixelRatio(Math.min(devicePixelRatio||1,2));renderer.outputEncoding=THREE.sRGBEncoding;wrap.appendChild(renderer.domElement);
scene.add(new THREE.AmbientLight(0xffffff,.8));const light=new THREE.DirectionalLight(0xffffff,.75);light.position.set(-4,7,8);scene.add(light);
const avatar=new THREE.Group();scene.add(avatar);
const grey=new THREE.MeshStandardMaterial({color:0xb8b8b8,roughness:.9});
const blue=new THREE.MeshStandardMaterial({color:0x1769aa,roughness:.9});
const dark=new THREE.MeshStandardMaterial({color:0x222222});
function part(w,h,d,x,y,z,mat){const m=new THREE.Mesh(new THREE.BoxGeometry(w,h,d),mat);m.position.set(x,y,z);avatar.add(m);return m;}
// Classic R6 block proportions: grey head and arms, blue torso and legs.
part(1.05,1.05,1.05,0,2.55,0,grey);
if(female){
  // Classic blocky female torso silhouette, retaining the original square R6 style.
  part(1.22,1.38,.62,0,1.32,0,blue);
}else{
  part(1.35,1.45,.62,0,1.32,0,blue);
}
part(.48,1.42,.58,-.98,1.34,0,grey);part(.48,1.42,.58,.98,1.34,0,grey);
part(.62,1.42,.62,-.36,-.12,0,blue);part(.62,1.42,.62,.36,-.12,0,blue);
// Simple classic face: two eyes and a curved smile on the front of the grey head.
part(.10,.10,.025,-.22,2.68,.54,dark);part(.10,.10,.025,.22,2.68,.54,dark);
const smile=new THREE.Mesh(new THREE.TorusGeometry(.19,.025,6,24,Math.PI),dark);smile.rotation.z=Math.PI;smile.position.set(0,2.40,.535);avatar.add(smile);
avatar.position.y=-.25;
let autoRotate=true,drag=false,lastX=0,lastY=0;
const canvas=renderer.domElement;
canvas.addEventListener('pointerdown',e=>{drag=true;lastX=e.clientX;lastY=e.clientY;canvas.setPointerCapture(e.pointerId)});
canvas.addEventListener('pointermove',e=>{if(!drag)return;avatar.rotation.y+=(e.clientX-lastX)*.01;avatar.rotation.x=Math.max(-.3,Math.min(.3,avatar.rotation.x+(e.clientY-lastY)*.005));lastX=e.clientX;lastY=e.clientY});
canvas.addEventListener('pointerup',()=>drag=false);canvas.addEventListener('pointercancel',()=>drag=false);
document.getElementById('rotateToggle').addEventListener('click',function(){autoRotate=!autoRotate;this.textContent=autoRotate?'Pause Rotation':'Resume Rotation';this.setAttribute('aria-pressed',String(autoRotate))});
document.getElementById('zoom').addEventListener('input',e=>{camera.position.z=Number(e.target.value)*.72;camera.lookAt(0,1.25,0)});
function resize(){const w=Math.max(1,wrap.clientWidth),h=Math.max(1,wrap.clientHeight);renderer.setSize(w,h,false);camera.aspect=w/h;camera.updateProjectionMatrix();camera.lookAt(0,1.25,0)}
window.addEventListener('resize',resize);resize();
function animate(){requestAnimationFrame(animate);if(autoRotate&&!drag)avatar.rotation.y+=.004;renderer.render(scene,camera)}animate();
})();
</script>
</body>
</html>