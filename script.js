// Interactive navigation, tab switching, scroll reveals and motion effects.
document.querySelectorAll('.tab').forEach(button=>button.addEventListener('click',()=>{
 document.querySelectorAll('.tab').forEach(item=>item.classList.toggle('active',item===button));
 document.querySelectorAll('.tab-content').forEach(panel=>panel.classList.toggle('active',panel.id===button.dataset.tab));
}));
const addForm=document.getElementById('projectForm');
document.getElementById('showProjectForm')?.addEventListener('click',()=>{addForm.classList.add('visible');addForm.scrollIntoView({behavior:'smooth',block:'center'});});
document.getElementById('hideProjectForm')?.addEventListener('click',()=>addForm.classList.remove('visible'));

// Reveal content as each section enters the viewport.
const revealTargets=document.querySelectorAll(
 '.education-experience,.mini-block,.about-section .section-title,.about-intro,.about-photo,.about-description,'+
 '.portfolio-section .section-title,.tabs,.portfolio-heading,.project-row,.certificate-card,'+
 '.achievement-list article,.tech-grid article,.contact-section .section-title,.contact-box,footer'
);
revealTargets.forEach((el,index)=>{
 el.classList.add('reveal');
 // Small stagger keeps rows feeling connected rather than appearing all at once.
 el.style.transitionDelay=(index%4)*85+'ms';
});
if('IntersectionObserver' in window){
 const revealObserver=new IntersectionObserver(entries=>{
  entries.forEach(entry=>{
   if(entry.isIntersecting){entry.target.classList.add('in-view');revealObserver.unobserve(entry.target);}
  });
 },{threshold:.12,rootMargin:'0px 0px -35px 0px'});
 revealTargets.forEach(el=>revealObserver.observe(el));
}else revealTargets.forEach(el=>el.classList.add('in-view'));

// Active navigation follows the visible section.
const sections=['home','about','portfolio','contact'].map(id=>document.getElementById(id)).filter(Boolean);
const navItems=[...document.querySelectorAll('.nav-pill a')];
if('IntersectionObserver' in window){
 const navObserver=new IntersectionObserver(entries=>entries.forEach(entry=>{
  if(entry.isIntersecting)navItems.forEach(link=>link.classList.toggle('active',link.getAttribute('href')==='#'+entry.target.id));
 }),{rootMargin:'-35% 0px -55% 0px'});
 sections.forEach(section=>navObserver.observe(section));
}

// Subtle pointer parallax on desktop profile card; disabled for touch/reduced motion.
const heroArt=document.querySelector('.hero-art');
const profileCard=document.querySelector('.profile-card');
if(heroArt&&profileCard&&window.matchMedia('(pointer:fine)').matches&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
 heroArt.addEventListener('pointermove',event=>{
  const rect=heroArt.getBoundingClientRect();
  const x=(event.clientX-rect.left)/rect.width-.5;
  const y=(event.clientY-rect.top)/rect.height-.5;
  profileCard.style.setProperty('--tilt-x',(-y*3)+'deg');
  profileCard.style.setProperty('--tilt-y',(x*4)+'deg');
  profileCard.style.transform=`perspective(800px) rotateX(${-y*3}deg) rotateY(${x*4}deg) rotate(2deg)`;
 });
 heroArt.addEventListener('pointerleave',()=>{profileCard.style.transform='';});
}
const notice=document.getElementById('notice');
if(notice)setTimeout(()=>notice.remove(),5000);
