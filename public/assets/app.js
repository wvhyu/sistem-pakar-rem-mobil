(() => {
 const boxes=[...document.querySelectorAll('input[name="gejala[]"]')];
 const count=document.getElementById('jumlah'), list=document.getElementById('ringkasan');
 function refresh(){if(!count||!list)return;const selected=boxes.filter(x=>x.checked);count.textContent=selected.length;list.replaceChildren(...selected.map(x=>{const li=document.createElement('li');li.textContent=x.parentElement.innerText.trim();return li;}));}
 boxes.forEach(x=>x.addEventListener('change',refresh));refresh();
 const search=document.getElementById('cari');if(search)search.addEventListener('input',()=>{const term=search.value.toLocaleLowerCase();document.querySelectorAll('.symptom').forEach(el=>{el.hidden=!el.innerText.toLocaleLowerCase().includes(term);});});
})();
