(() => {
 const audio=document.getElementById('audio'); if(!audio)return;
 const base=window.APP_BASE||''; let queue=[], index=-1;
 const title=document.getElementById('now-title'), artist=document.getElementById('now-artist');
 const play=document.getElementById('toggle-play'), seek=document.getElementById('seek');
 const fmt=n=>{if(!Number.isFinite(n))return '0:00';return Math.floor(n/60)+':'+String(Math.floor(n%60)).padStart(2,'0')};
 function load(i,autoplay=true){if(!queue.length)return;index=(i+queue.length)%queue.length;const s=queue[index];audio.src=base+'/stream.php?id='+s.id;title.textContent=s.title;artist.textContent=s.artist;audio.load();if(autoplay)audio.play().catch(()=>{});}
 document.querySelectorAll('[data-song]').forEach((b)=>b.addEventListener('click',()=>{
   const id=b.dataset.song; const cards=[...document.querySelectorAll('[data-song]')];
   queue=cards.map(x=>({id:x.dataset.song,title:x.dataset.title,artist:x.dataset.artist}));
   const found=queue.findIndex(x=>x.id===id);load(found,true);
 }));
 play?.addEventListener('click',()=>{if(!audio.src){const first=document.querySelector('[data-song]');first?.click();return;}if(audio.paused)audio.play();else audio.pause();});
 document.getElementById('next')?.addEventListener('click',()=>load(index+1));
 document.getElementById('prev')?.addEventListener('click',()=>{if(audio.currentTime>3)audio.currentTime=0;else load(index-1)});
 audio.addEventListener('play',()=>{play.textContent='Ⅱ'});audio.addEventListener('pause',()=>{play.textContent='▶'});
 audio.addEventListener('ended',()=>load(index+1));
 audio.addEventListener('timeupdate',()=>{document.getElementById('current-time').textContent=fmt(audio.currentTime);document.getElementById('duration').textContent=fmt(audio.duration);seek.value=audio.duration?(audio.currentTime/audio.duration)*100:0;});
 seek?.addEventListener('input',()=>{if(audio.duration)audio.currentTime=(Number(seek.value)/100)*audio.duration;});
})();
