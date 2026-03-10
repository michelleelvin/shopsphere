// Theme
function toggleTheme(){
  var b=document.getElementById('body');
  b.classList.toggle('dark');
  localStorage.setItem('theme',b.classList.contains('dark')?'dark':'light');
  document.getElementById('themeBtn').textContent=b.classList.contains('dark')?'☀️':'🌙';
}
(function(){
  var t=localStorage.getItem('theme');
  if(t==='dark'){document.getElementById('body').classList.add('dark');}
  var btn=document.getElementById('themeBtn');
  if(btn) btn.textContent=t==='dark'?'☀️':'🌙';
})();

// Toast
function showToast(msg, type='success'){
  var c=document.getElementById('toast-container');
  if(!c)return;
  var t=document.createElement('div');
  t.className='toast toast-'+type;
  var icons={success:'✓',error:'✕',info:'ℹ'};
  t.innerHTML='<span>'+icons[type]+'</span><span>'+msg+'</span>';
  c.appendChild(t);
  setTimeout(()=>t.remove(),3200);
}

// Auto-show success toast if URL has ?added or after cart actions
if(window.location.search.includes('added=1')) showToast('Added to cart!','success');
