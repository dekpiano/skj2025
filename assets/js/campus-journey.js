'use strict';
function installMotion(){
 const sections=[...document.querySelectorAll('.hero-carousel-wrapper,.recommend-section,.welcome-section,.skj-spotlight-section,.counter-parallax-section,.news-section,.management-section,.news-reward-section,.skj-group-section,.slogan-section,.stdio-section')];
 const reduced=matchMedia('(prefers-reduced-motion: reduce)');
 const themes=[
  ['#fff0cf','#ffbb96','#e18991','#905986','#453963'],
  ['#dff6ff','#9edbec','#75bace','#4288ac','#214d74'],
  ['#ffedf5','#fcbcd3','#db93bd','#9365a3','#493965'],
  ['#edeaff','#b9bced','#9698d6','#6865aa','#353361']
 ];
 const repeat=(n,draw)=>Array.from({length:n},(_,j)=>draw(j)).join('');
 function scenery(index){
  const [sky,haze,far,mid,near]=themes[index%themes.length];
  const scene=document.createElement('div');
  scene.className='campus-depth';
  scene.setAttribute('aria-hidden','true');
  scene.style.cssText='position:absolute;inset:0;z-index:-1;isolation:isolate;overflow:hidden;pointer-events:none;background:linear-gradient('+sky+','+haze+' 68%)';
  const sun=index%2?340:1070;
  const ridge=(base,amp,phase)=>'M-10 650 '+repeat(82,j=>{
   const y=base+amp*(Math.sin(j*.17+phase)+.32*Math.cos(j*.59+index)+.12*Math.sin(j*2));
   return 'L'+(j*18-10)+' '+y;
  })+' V650Z';
  function tree(x,y,size,color){
   return `<path transform="translate(${x} ${y}) scale(${size})" fill="${color}" d="M-6 0L-4-35Q-18-35-25-48A33 33 0 0 1-36-112A36 36 0 0 1 36-112A31 31 0 0 1 26-52Q18-36 4-35L7 0Z"/>`;
  }
  function school(){
   const art=['gym','gate','walkway','monument','court','shelter','academic','classroom'][index-3];
   const style='position:absolute;bottom:16%;width:80%;height:78%;'+(index%2?'right':'left')+':-3%;overflow:hidden';
   if(art==='monument'){
    // Keep generated lettering out of the portrait backdrop.
    return `<svg class="campus-art" viewBox="0 0 1774 458" preserveAspectRatio="xMidYMax meet" style="${style};max-width:1774px"><image href="/assets/img/campus-hd/monument.webp" width="1774" height="458"/><path fill="#353338" d="M508 207 Q880 146 1260 207 L1278 349 H493Z"/></svg>`;
   }
   if(art){
    return `<img alt="" decoding="async" loading="lazy" class="campus-art" src="/assets/img/campus-hd/${art}.webp" style="${style};object-fit:contain;object-position:center bottom;max-width:1774px;mask-image:linear-gradient(90deg,transparent,#000 7%,#000 93%,transparent)">`;
   }
   const [y,h]=[[0,451],[862,392],[456,399]][index];
   return `<svg class="campus-art" viewBox="0 ${y} 1254 ${h}" preserveAspectRatio="xMidYMax meet" style="${style};max-width:1254px"><svg y="${y}" width="1254" height="${h}" viewBox="0 ${y} 1254 ${h}" overflow="hidden"><image href="/assets/img/campus-preview.png" width="1254" height="1254"/></svg></svg>`;
  }
  const layers=[
   `<circle cx="${sun}" cy="134" r="92" fill="#fff" opacity=".22"/><circle cx="${sun}" cy="134" r="67" fill="#fffadd"/>`,
   repeat(6,j=>`<path fill="white" opacity=".55" transform="translate(${(j*319+index*135)%1510-150} ${72+(j*47)%115})" d="M0 0q15-13 57-12q36-45 82-7q42-1 59 19Z"/>`)+repeat(5,j=>`<path transform="translate(${565+j*46} ${80+Math.sin(j)*24})" stroke="${mid}" fill="none" stroke-width="3" d="M0 0q10-1 16 8q8-10 18-9"/>`),
   `<path fill="${far}" opacity=".66" d="${ridge(220,53,index)}"/>`,
   `<path fill="${far}" d="${ridge(273,35,index+3)}"/>`+repeat(48,j=>tree(j*31,319+24*Math.sin(j*.4),.44+.32*Math.sin(j*4)**2,far)),
   `<path fill="${mid}" d="${ridge(368,8,index)}"/>`,
   school(),
   repeat(32,j=>tree(j*49,401+14*Math.sin(j),.23+.66*Math.abs(Math.cos(j*.1))**8,mid)),
   `<path fill="${near}" d="${ridge(399,24,index)}"/>`+repeat(12,j=>tree(j<6?j*49:1440-(j-6)*49,442,1.97-(j%6)*.26,near))
  ];
  scene.innerHTML=layers.map((art,j)=>j===5?art:`<svg viewBox="0 0 1440 440" preserveAspectRatio="none" style="position:absolute;inset:0;width:100%;height:100%;overflow:visible">${art}</svg>`).join('');
  return scene;
 }
 const edge=n=>themes[n%themes.length][0];
 document.querySelector('.footer-main')?.style.setProperty('--studio-edge',edge(sections.length));
 const scenes=sections.map((section,i)=>{
  const scene=scenery(i);
  if(getComputedStyle(section).position==='static')section.style.position='relative';
  section.classList.add('journey-section');
  section.style.setProperty('--edge-in',edge(i));
  section.style.setProperty('--edge-out',edge(i+1));
  section.append(scene);
  return scene;
 });
 const speeds=[.36,.29,.21,.14,.09,.09,.04,-.045];
 const compact=matchMedia('(max-width:991px)');
 const mobileSpeeds=[.22,.15,0,0,0,.06,0,0];
 const active=new Set();
 const observer=new IntersectionObserver(entries=>{
  for(const {target,isIntersecting} of entries){
   if(isIntersecting)active.add(target);
   else {
    active.delete(target);
    for(const layer of target.children)layer.style.transform='';
   }
  }
  schedule();
 },{rootMargin:'160px 0px'});
 scenes.forEach(scene=>observer.observe(scene));
 let pending=false;
 function paint(){
  pending=false;
  const h=innerHeight;
  const visible=Array.from(active);
  const boxes=visible.map(scene=>scene.getBoundingClientRect());
  const rates=compact.matches?mobileSpeeds:speeds;
  visible.forEach((scene,i)=>{
   const box=boxes[i];
   if(!box.height)return;
   const management=scene.parentElement.classList.contains('management-section');
   const progress=reduced.matches?0:(h/2-box.top-box.height/2)*2/(h+box.height);
   Array.from(scene.children).forEach((layer,j)=>{
    const rate=management ? (j===5 ? .055 : 0) : rates[j];
    if(!rate||reduced.matches){
     if(layer.style.transform)layer.style.transform='';
     return;
    }
    layer.style.transform='translate3d(0,'+(progress*rate*Math.min(h,box.height))+'px,0)';
   });
  });
 }
 function schedule(){if(!pending){pending=true;requestAnimationFrame(paint)}}
 addEventListener('scroll',schedule,{passive:true});
 addEventListener('resize',schedule);
 reduced.addEventListener('change',schedule);
 new ResizeObserver(schedule).observe(document.body);
 const index=Number(/^#s(\d+)$/.exec(location.hash)?.[1]);
 if(sections[index])addEventListener('load',()=>sections[index].scrollIntoView({behavior:'instant'}),{once:true});
 schedule();
}

installMotion();
