document.querySelectorAll('[data-role-select]').forEach(s=>{const t=document.querySelector(s.dataset.roleSelect);const f=()=>{if(t)t.hidden=s.value!=='student'};s.addEventListener('change',f);f()});
