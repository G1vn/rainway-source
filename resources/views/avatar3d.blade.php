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
#wrap canvas{display:block;width:100%;height:100%;touch-action:none;cursor:grab}#wrap canvas:active{cursor:grabbing}#threeD{width:auto;min-width:40px;padding:0 11px;font-size:13px;white-space:nowrap}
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
  camera.position.set(0,2.4,-9.8);
  const renderer=new THREE.WebGLRenderer({antialias:true,alpha:true});
  renderer.setPixelRatio(Math.min(window.devicePixelRatio||1,2));
  renderer.outputEncoding=THREE.sRGBEncoding;
  renderer.toneMapping=THREE.NoToneMapping;
  wrap.appendChild(renderer.domElement);

  scene.add(new THREE.HemisphereLight(0xffffff,0x8c6949,1.5));
  scene.add(new THREE.AmbientLight(0xffffff,1.0));
  const keyLight=new THREE.DirectionalLight(0xffffff,1.2);
  keyLight.position.set(-4,7,-8);scene.add(keyLight);
  const fillLight=new THREE.DirectionalLight(0xffffff,.45);
  fillLight.position.set(5,2,-4);scene.add(fillLight);

  const avatar=new THREE.Group();scene.add(avatar);
  const loader=new THREE.GLTFLoader();
  let baseScale=1,headTargets=[],headAccessoryTargets=[];
  const modelUrl=female?'/models/ronixgirl.glb':'/models/ronixboy.glb';
  const wornItems=@json($wornItems);
  const wearsPalHair=Array.isArray(wornItems)&&wornItems.some(item=>{
    const names=[item.itemname,item.name,item.catalog_name]
      .map(value=>String(value||'').toLowerCase().replace(/[^a-z0-9]/g,''));
    const assetIds=[item.robloxid,item.asset_id,item.catalog_robloxid]
      .map(value=>String(value||''));
    return names.some(name=>name.includes('palhair')||name.includes('baconhair'))||
      assetIds.some(id=>id==='63690008'||id==='83293901'||id.includes('83293901'));
  });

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
    headAccessoryTargets.forEach(object=>object.scale.setScalar(head));
  }

  function addClassicFace(headBounds){
    const headSize=headBounds.getSize(new THREE.Vector3());
    const headCenter=headBounds.getCenter(new THREE.Vector3());
    const faceTexture=new THREE.TextureLoader().load('/models/ronix-face.png');
    faceTexture.encoding=THREE.sRGBEncoding;
    const faceMaterial=new THREE.MeshBasicMaterial({
      map:faceTexture,
      transparent:true,
      alphaTest:0.02,
      depthWrite:false,
      side:THREE.DoubleSide
    });
    const face=new THREE.Mesh(
      new THREE.PlaneGeometry(headSize.x*.62,headSize.y*.86),
      faceMaterial
    );
    face.name='ClassicFaceDecal';
    face.position.set(headCenter.x,headCenter.y,headBounds.min.z-.008);
    face.renderOrder=5;
    avatar.add(face);
    headTargets.push({object:face,scale:face.scale.clone()});
  }

  function loadPalHair(headBounds){
    if(!wearsPalHair)return;
    loader.load('/models/palhair.glb',function(hairGltf){
      const hair=hairGltf.scene;
      const headCenter=headBounds.getCenter(new THREE.Vector3());
      const anchor=new THREE.Group();
      anchor.name='PalHairAttachment';

      // Exact HairAttachment position from the user's Pal Hair RBXM:
      // Handle.CFrame * HairAttachment.CFrame, in the same coordinates
      // preserved by the original Roblox OBJ export.
      const palHairAttachment=new THREE.Vector3(
        -10.3325901031,
        1.0066155195,
        -30.8815824989
      );
      const headHairAttachment=new THREE.Vector3(
        headCenter.x,
        headBounds.max.y,
        headCenter.z
      );

      // Align the accessory's real HairAttachment to the top-center of the R6 head.
      // Do not align its bounding-box edge; that leaves the attachment point floating.
      hair.scale.setScalar(baseScale);
      hair.position.set(
        -palHairAttachment.x*baseScale,
        -palHairAttachment.y*baseScale,
        -palHairAttachment.z*baseScale
      );
      anchor.position.copy(headHairAttachment);
      anchor.add(hair);
      avatar.add(anchor);
      headAccessoryTargets.push(anchor);

      const hairTextureLoader=new THREE.TextureLoader();
      hairTextureLoader.load('/api/ronix-palhair-texture',function(texture){
        // GLTF UV coordinates use an unflipped image; TextureLoader defaults to flipY=true.
        // Keep the Roblox Pal Hair texture aligned with the exact UVs from the uploaded mesh.
        texture.flipY=false;
        texture.encoding=THREE.sRGBEncoding;
        texture.needsUpdate=true;
        hair.traverse(part=>{
          if(!part.isMesh)return;
          const materials=Array.isArray(part.material)?part.material:[part.material];
          materials.forEach(material=>{
            material.map=texture;
            material.transparent=false;
            material.opacity=1;
            material.depthTest=true;
            material.depthWrite=true;
            material.needsUpdate=true;
          });
        });
      },undefined,function(){
        console.warn('The original Pal Hair texture could not be loaded; keeping the mesh material.');
      });

      applyScaling({height:100,width:100,head:100,proportion:0,bodyType:0});
    },undefined,function(){
      console.warn('The uploaded Pal Hair mesh could not be loaded.');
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
    model.updateMatrixWorld(true);

    let bodyMesh=null;
    model.traverse(object=>{
      if(!object.isMesh)return;
      if(!bodyMesh || /Rig1Mtl|ronixboy/i.test(object.name||''))bodyMesh=object;
      if(object.material){
        const materials=Array.isArray(object.material)?object.material:[object.material];
        materials.forEach(material=>{material.needsUpdate=true});
      }
    });

    if(bodyMesh&&bodyMesh.geometry&&bodyMesh.geometry.attributes.position&&bodyMesh.geometry.index){
      const geometry=bodyMesh.geometry;
      const positions=geometry.attributes.position;
      const originalIndex=geometry.index.array;
      const headTriangleCount=846;

      // The supplied R6 boy and girl GLB exports preserve the original Head
      // as the final 846 triangles of the combined rig mesh. Split those
      // existing triangles into their own material group; no replacement
      // geometry is created.
      const headIndexStart=originalIndex.length-headTriangleCount*3;
      if(headIndexStart>0){
        const bodyIndices=Array.from(originalIndex.slice(0,headIndexStart));
        const headIndices=Array.from(originalIndex.slice(headIndexStart));
        geometry.setIndex(bodyIndices.concat(headIndices));
        geometry.clearGroups();
        geometry.addGroup(0,bodyIndices.length,0);
        geometry.addGroup(bodyIndices.length,headIndices.length,1);

        const originalMaterials=Array.isArray(bodyMesh.material)
          ? bodyMesh.material
          : [bodyMesh.material];
        const greyHeadMaterial=new THREE.MeshBasicMaterial({
          color:0x808080,
          side:THREE.DoubleSide,
          transparent:false,
          opacity:1,
          depthTest:true,
          depthWrite:true
        });
        bodyMesh.material=[originalMaterials[0],greyHeadMaterial];

        // Measure the real head triangles after the model's world transform.
        const headBounds=new THREE.Box3();
        for(let i=0;i<headIndices.length;i++){
          const point=new THREE.Vector3()
            .fromBufferAttribute(positions,headIndices[i])
            .applyMatrix4(bodyMesh.matrixWorld);
          headBounds.expandByPoint(point);
        }

        if(!headBounds.isEmpty()){
          addClassicFace(headBounds);
          loadPalHair(headBounds);
        }
      }
    }
    applyScaling({height:100,width:100,head:100,proportion:0,bodyType:0});
  },undefined,function(){
    fail('The original RONIX avatar model could not be loaded. Check the model files and refresh.');
  });

  function resize(){
    const w=Math.max(1,wrap.clientWidth),h=Math.max(1,wrap.clientHeight);
    renderer.setSize(w,h,false);
    camera.aspect=w/h;
    camera.updateProjectionMatrix();
    camera.lookAt(0,.22,0);
  }
  window.addEventListener('resize',resize);resize();

  window.addEventListener('message',event=>{
    if(event.source!==window.parent||!event.data||event.data.type!=='ronix-avatar-scale')return;
    applyScaling(event.data.values||{});
  });

  const threeDButton=document.getElementById('threeD');
  let spin3D=false;
  let dragging=false;
  let lastPointerX=0;
  let lastPointerY=0;

  threeDButton.setAttribute('aria-pressed','false');
  threeDButton.title='Start slow 3D rotation';
  threeDButton.addEventListener('click',()=>{
    spin3D=!spin3D;
    threeDButton.textContent=spin3D?'Stay still':'3D';
    threeDButton.setAttribute('aria-pressed',String(spin3D));
    threeDButton.title=spin3D?'Stop automatic rotation':'Start slow 3D rotation';
  });

  renderer.domElement.addEventListener('pointerdown',event=>{
    if(event.pointerType==='mouse'&&event.button!==0)return;
    dragging=true;
    lastPointerX=event.clientX;
    lastPointerY=event.clientY;
    renderer.domElement.setPointerCapture(event.pointerId);
  });

  renderer.domElement.addEventListener('pointermove',event=>{
    if(!dragging)return;
    const deltaX=event.clientX-lastPointerX;
    const deltaY=event.clientY-lastPointerY;
    lastPointerX=event.clientX;
    lastPointerY=event.clientY;
    avatar.rotation.y+=deltaX*.008;
    avatar.rotation.x=Math.max(-.45,Math.min(.45,avatar.rotation.x+deltaY*.006));
  });

  function endDrag(event){
    if(!dragging)return;
    dragging=false;
    if(renderer.domElement.hasPointerCapture(event.pointerId)){
      renderer.domElement.releasePointerCapture(event.pointerId);
    }
  }
  renderer.domElement.addEventListener('pointerup',endDrag);
  renderer.domElement.addEventListener('pointercancel',endDrag);
  renderer.domElement.addEventListener('lostpointercapture',()=>{dragging=false;});

  function render(){
    requestAnimationFrame(render);
    if(spin3D&&!dragging)avatar.rotation.y+=.002;
    renderer.render(scene,camera);
  }
  render();
})();
</script>
</body>
</html>