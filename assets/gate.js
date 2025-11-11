function setBarOpen(open) {
  const bar = document.getElementById('bar');
  if(!bar) return;
  if (open) bar.classList.add('open');
  else bar.classList.remove('open');
}
