(() => {
 const dialog=document.getElementById('lead-dialog');
 if (!dialog) return;
 const open=()=>{if(!dialog.open) dialog.showModal();};
 document.querySelectorAll('[data-lead-open]').forEach(el=>el.addEventListener('click',e=>{e.preventDefault();open();}));
 dialog.querySelector('[data-lead-close]').addEventListener('click',()=>dialog.close());
 if(document.currentScript?.dataset.reopen==='1'||location.hash==='#product-inquiry')open();
})();
