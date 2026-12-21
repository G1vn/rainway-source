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
 #asset-status{display:none;position:absolute;left:10px;bottom:56px;z-index:5;max-width:calc(100% - 70px);padding:6px 9px;border-radius:4px;background:rgba(255,255,255,.94);color:#344054;font-size:10px;line-height:1.4;box-shadow:0 1px 3px #0002;pointer-events:none}
 #asset-status[data-state="error"]{color:#9b1c1c}
</style>
</head>
<body>
<div class="preview-card">
  <div id="wrap" aria-label="RONIX classic avatar preview"></div>
  <div id="asset-status" aria-live="polite"></div>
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
  const assetStatus=document.getElementById('asset-status');
  const setAssetStatus=(message,isError=false)=>{
    if(!assetStatus)return;
    assetStatus.textContent=message;
    assetStatus.dataset.state=isError?'error':'ok';
    assetStatus.style.display='block';
  };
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
  let baseScale=1,headTargets=[],headAccessoryTargets=[],currentHeadScale=1;
  const fireSystems=[];
  const fireClock=new THREE.Clock();
  const modelUrl=female?'/models/ronixgirl.glb':'/models/ronixboy.glb';
  const wornItems=@json($wornItems);
  const wearableRobloxHats=Array.isArray(wornItems)?wornItems.filter(item=>{
    const type=String(item.type||'').toLowerCase();
    const names=[item.itemname,item.name,item.catalog_name]
      .map(value=>String(value||'').toLowerCase().replace(/[^a-z0-9]/g,''));
    return type==='hat'&&!names.some(name=>name.includes('palhair')||name.includes('baconhair'));
  }):[];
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
    currentHeadScale=head;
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

  function parseRobloxFileMeshV100(meshText){
    const lines=String(meshText||'').replace(/^\uFEFF/,'').split(/\r?\n/);
    const version=(lines[0]||'').trim();
    if(!/^version 1\.0[01]$/.test(version)){
      throw new Error('This accessory uses a FileMesh version the viewer does not support yet.');
    }
    const faceCount=Number((lines[1]||'').trim());
    if(!Number.isInteger(faceCount)||faceCount<1||faceCount>100000){
      throw new Error('The original Roblox mesh has an invalid face count.');
    }

    const data=lines.slice(2).join('');
    const vectors=[];
    const vectorPattern=/\[([^\]]+)\]/g;
    let match;
    while((match=vectorPattern.exec(data))!==null){
      const values=match[1].split(',').map(value=>Number(value.trim()));
      if(values.length!==3||!values.every(Number.isFinite)){
        throw new Error('The original Roblox mesh contains an invalid vertex value.');
      }
      vectors.push(values);
      if(vectors.length>faceCount*9){
        throw new Error('The original Roblox mesh contains more vertex data than expected.');
      }
    }
    if(vectors.length!==faceCount*9){
      throw new Error('The original Roblox mesh is incomplete: expected '+(faceCount*9)+' vector triples, received '+vectors.length+'.');
    }

    const vertexCount=faceCount*3;
    const positions=new Float32Array(vertexCount*3);
    const normals=new Float32Array(vertexCount*3);
    const uvs=new Float32Array(vertexCount*2);
    for(let vertex=0;vertex<vertexCount;vertex++){
      const position=vectors[vertex*3];
      const normal=vectors[vertex*3+1];
      const uv=vectors[vertex*3+2];
      const p=vertex*3,u=vertex*2;
      // FileMesh v1.00 positions are stored at twice their intended size.
      const positionScale=version==='version 1.00' ? 0.5 : 1.0;
      positions[p]=position[0]*positionScale;
      positions[p+1]=position[1]*positionScale;
      positions[p+2]=position[2]*positionScale;
      normals[p]=normal[0];
      normals[p+1]=normal[1];
      normals[p+2]=normal[2];
      // v1.00 stores its V texture coordinate upside down.
      uvs[u]=uv[0];
      uvs[u+1]=version==='version 1.00'?1-uv[1]:uv[1];
    }

    const geometry=new THREE.BufferGeometry();
    geometry.setAttribute('position',new THREE.BufferAttribute(positions,3));
    geometry.setAttribute('normal',new THREE.BufferAttribute(normals,3));
    geometry.setAttribute('uv',new THREE.BufferAttribute(uvs,2));
    geometry.computeBoundingBox();
    geometry.computeBoundingSphere();
    return geometry;
  }

  async function fetchRobloxAsset(assetId,parentId,inspect){
    const query=inspect?'?inspect=1':'?parent='+encodeURIComponent(String(parentId));
    const response=await fetch('/api/ronix/roblox-assets/'+encodeURIComponent(String(assetId))+query,{
      credentials:'same-origin',
      cache:'no-store'
    });
    if(!response.ok){
      let detail='HTTP '+response.status;
      try{const body=await response.json();if(body&&body.message)detail=body.message;}catch(_){}
      throw new Error(detail);
    }
    return inspect?response.json():response;
  }

  function robloxColorFromPacked(value,fallback){
    const packed=Number(value);
    if(!Number.isFinite(packed)||packed<0)return new THREE.Color(fallback);
    const red=(packed>>>16)&255;
    const green=(packed>>>8)&255;
    const blue=packed&255;
    return new THREE.Color(red/255,green/255,blue/255);
  }

  function makeFireParticleTexture(color,innerLayer){
    const canvas=document.createElement('canvas');
    canvas.width=96;canvas.height=128;
    const ctx=canvas.getContext('2d');
    if(!ctx)return null;

    const red=Math.round(color.r*255);
    const green=Math.round(color.g*255);
    const blue=Math.round(color.b*255);
    const rgba=alpha=>'rgba('+red+','+green+','+blue+','+alpha+')';

    const glow=ctx.createRadialGradient(48,94,3,48,80,48);
    glow.addColorStop(0,rgba(.52));
    glow.addColorStop(1,rgba(0));
    ctx.fillStyle=glow;
    ctx.fillRect(0,0,96,128);

    ctx.save();
    ctx.globalAlpha=innerLayer ? 0.88 : 0.82;
    ctx.beginPath();
    if(innerLayer){
      ctx.moveTo(48,120);
      ctx.bezierCurveTo(25,99,33,67,48,41);
      ctx.bezierCurveTo(49,56,61,65,58,81);
      ctx.bezierCurveTo(75,66,73,101,48,120);
    }else{
      ctx.moveTo(48,124);
      ctx.bezierCurveTo(10,98,19,56,43,16);
      ctx.bezierCurveTo(40,43,65,42,65,5);
      ctx.bezierCurveTo(91,48,93,92,48,124);
    }
    ctx.closePath();
    const flameGradient=ctx.createLinearGradient(48,innerLayer ? 35 : 8,48,124);
    flameGradient.addColorStop(0,rgba(0));
    flameGradient.addColorStop(.32,rgba(.8));
    flameGradient.addColorStop(1,rgba(1));
    ctx.fillStyle=flameGradient;
    ctx.fill();
    ctx.restore();

    const texture=new THREE.CanvasTexture(canvas);
    texture.encoding=THREE.sRGBEncoding;
    texture.needsUpdate=true;
    return texture;
  }

  function addBrowserFireEffect(handle,fireInstance){
    const properties=fireInstance&&fireInstance.placement_properties
      ?fireInstance.placement_properties
      :{};
    const enabled=String(properties.Enabled??'true').toLowerCase()==='true';
    if(!enabled)return;

    const outerColor=robloxColorFromPacked(properties.Color,0xec8b46);
    const innerColor=robloxColorFromPacked(properties.SecondaryColor,0x8b5037);
    const rawSize=Number(properties.Size??5);
    const rawHeat=Number(properties.Heat??9);
    const rawTimeScale=Number(properties.TimeScale??1);
    const sizeValue=Math.max(2,Math.min(30,Number.isFinite(rawSize)?rawSize:5));
    const heatValue=Math.max(-25,Math.min(25,Number.isFinite(rawHeat)?rawHeat:9));
    const timeScale=Math.max(0,Math.min(1,Number.isFinite(rawTimeScale)?rawTimeScale:1));
    if(timeScale===0)return;

    const outerTexture=makeFireParticleTexture(outerColor,false);
    const innerTexture=makeFireParticleTexture(innerColor,true);
    if(!outerTexture||!innerTexture)return;

    const fireSize=sizeValue*baseScale;
    const riseHeight=fireSize*(.48+Math.max(0,heatValue)/18);
    const spread=fireSize*.11;
    const particles=[];

    const addParticles=(count,texture,inner)=>{
      for(let i=0;i<count;i++){
        const material=new THREE.SpriteMaterial({
          map:texture,
          transparent:true,
          opacity:0,
          depthWrite:false,
          blending:THREE.AdditiveBlending,
          color:0xffffff
        });
        const sprite=new THREE.Sprite(material);
        const phase=(i/count+(inner ? 0.19 : 0))%1;
        const width=fireSize*(inner ? 0.12 : 0.25)*(0.82+(i%4)*0.08);
        const height=fireSize*(inner ? 0.43 : 0.78)*(0.86+(i%3)*0.1);
        sprite.scale.set(width,height,1);
        handle.add(sprite);
        particles.push({
          sprite,phase,width,height,
          duration:inner ? 1.18 : 0.78,
          drift:(i%2===0?1:-1)*spread*(.5+(i%3)*.18),
          depth:(i%3-1)*spread*.35,
          maxOpacity:inner ? 0.68 : 0.78
        });
      }
    };

    // The Roblox Fire class has a primary outer emitter and a smaller,
    // longer-lived inner emitter. This is a browser-side visual equivalent.
    addParticles(12,outerTexture,false);
    addParticles(8,innerTexture,true);
    fireSystems.push({particles,origin:new THREE.Vector3(0,0,0),riseHeight,spread,timeScale});
  }

  function updateFireSystems(elapsed){
    fireSystems.forEach(system=>{
      system.particles.forEach(particle=>{
        const progress=(elapsed*system.timeScale/particle.duration+particle.phase)%1;
        const fade=Math.sin(Math.PI*progress);
        const sway=Math.sin(progress*6.28318+particle.phase*9);
        particle.sprite.position.set(
          system.origin.x+sway*system.spread*.42+particle.drift*progress,
          system.origin.y+progress*system.riseHeight,
          system.origin.z+particle.depth
        );
        particle.sprite.scale.set(
          particle.width*(1-.24*progress),
          particle.height*(.5+.5*progress),
          1
        );
        particle.sprite.material.opacity=particle.maxOpacity*fade;
      });
    });
  }

  async function loadRobloxFileMeshHat(item,headBounds,index){
    const parentId=String(item.robloxid||item.catalog_robloxid||'');
    if(!/^[1-9][0-9]*$/.test(parentId))return;

    try{
      const metadata=await fetchRobloxAsset(parentId,parentId,true);
      const meshInstance=Array.isArray(metadata.instances)
        ?metadata.instances.find(instance=>instance.class==='SpecialMesh'&&instance.mesh_id)
        :null;
      if(!meshInstance)throw new Error('Roblox did not provide a FileMesh reference for this hat.');

      const idFromContent=value=>{
        const found=String(value||'').match(/[?&]id=([0-9]+)/i);
        return found?found[1]:null;
      };
      const meshId=idFromContent(meshInstance.mesh_id);
      const textureId=idFromContent(meshInstance.texture_id);
      if(!meshId||!textureId)throw new Error('The original hat is missing its mesh or texture reference.');

      const [meshResponse,textureResponse]=await Promise.all([
        fetchRobloxAsset(meshId,parentId,false),
        fetchRobloxAsset(textureId,parentId,false)
      ]);
      const [meshText,textureBuffer]=await Promise.all([
        meshResponse.text(),
        textureResponse.arrayBuffer()
      ]);
      const geometry=parseRobloxFileMeshV100(meshText);
      const pngBlob=new Blob([textureBuffer],{type:'image/png'});
      const textureUrl=URL.createObjectURL(pngBlob);

      const anchor=new THREE.Group();
      anchor.name='RobloxAccessoryAttachment_'+parentId;
      const handle= new THREE.Group();
      handle.name='OriginalRobloxHandle_'+parentId;

      const textureLoader=new THREE.TextureLoader();
      textureLoader.load(textureUrl,function(texture){
        URL.revokeObjectURL(textureUrl);
        texture.encoding=THREE.sRGBEncoding;
        texture.needsUpdate=true;
        const material=new THREE.MeshStandardMaterial({
          map:texture,
          transparent:true,
          alphaTest:0.02,
          metalness:0,
          roughness:1,
          side:THREE.DoubleSide
        });
        const originalMesh=new THREE.Mesh(geometry,material);
        originalMesh.name='OriginalRobloxFileMesh_'+meshId;
        originalMesh.scale.set(baseScale*meshScale.x,baseScale*meshScale.y,baseScale*meshScale.z);
        handle.add(originalMesh);
        const fireInstance=Array.isArray(metadata.instances)
          ?metadata.instances.find(instance=>instance.class==='Fire')
          :null;
        addBrowserFireEffect(handle,fireInstance);
        setAssetStatus(fireInstance
          ?'Original Roblox hat + browser-rendered Fire effect loaded.'
          :'Original Roblox hat loaded.');
      },undefined,function(){
        URL.revokeObjectURL(textureUrl);
        console.warn('RONIX could not decode the original Roblox accessory texture '+textureId+'.');
        setAssetStatus('Original Roblox hat texture could not be displayed.',true);
      });

      const placement=meshInstance.placement_properties||{};
      const scale=placement.Scale||{X:'1',Y:'1',Z:'1'};
      const meshScale=new THREE.Vector3(Number(scale.X??1),Number(scale.Y??1),Number(scale.Z??1));
      const attachmentInstance=Array.isArray(metadata.instances)
        ?metadata.instances.find(instance=>instance.class==='Attachment'&&instance.name==='HatAttachment')
        :null;
      const attachmentCFrame=attachmentInstance&&attachmentInstance.placement_properties
        ?attachmentInstance.placement_properties.CFrame||{}
        :{};
      const localAttachment=new THREE.Vector3(
        Number(attachmentCFrame.X??0),
        Number(attachmentCFrame.Y??-.7),
        Number(attachmentCFrame.Z??0)
      ).multiply(meshScale).multiplyScalar(baseScale);

      // Align the real Roblox HatAttachment with the top-center of the avatar head.
      const headCenter=headBounds.getCenter(new THREE.Vector3());
      const targetAttachment=new THREE.Vector3(headCenter.x,headBounds.max.y,headCenter.z);
      anchor.position.copy(targetAttachment).sub(localAttachment);
      anchor.scale.setScalar(currentHeadScale);
      anchor.add(handle);
      avatar.add(anchor);
      headAccessoryTargets.push(anchor);
    }catch(error){
      setAssetStatus('Original Roblox hat could not load: '+error.message,true);
      console.warn('RONIX could not load original Roblox hat '+parentId+':',error);
    }
  }

  function loadWornRobloxHats(headBounds){
    if(wearableRobloxHats.length>0)setAssetStatus('Loading original Roblox hat…');
    wearableRobloxHats.slice(0,5).forEach((item,index)=>{
      loadRobloxFileMeshHat(item,headBounds,index);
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
          loadWornRobloxHats(headBounds);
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
    updateFireSystems(fireClock.getElapsedTime());
    renderer.render(scene,camera);
  }
  render();
})();
</script>
</body>
</html>