// Filter projects
const filterBtns = document.querySelectorAll('.filter-btn');
const projects = document.querySelectorAll('.project-card');

filterBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    filterBtns.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const category = btn.getAttribute('data-filter');

    projects.forEach(project => {
      if (category === 'all' || project.classList.contains(category)) {
        project.style.display = 'block';
      } else {
        project.style.display = 'none';
      }
    });
  });
});

// Lightbox
const lightbox = document.getElementById('lightbox');
const lightboxImg = document.getElementById('lightbox-img');
const lightboxTitle = document.getElementById('lightbox-title');
const lightboxDesc = document.getElementById('lightbox-desc');
const closeBtn = document.querySelector('.close');

document.querySelectorAll('.view-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    lightbox.style.display = 'flex';
    lightboxImg.src = btn.getAttribute('data-image');
    lightboxTitle.textContent = btn.getAttribute('data-title');
    lightboxDesc.textContent = btn.getAttribute('data-desc');
  });
});

closeBtn.addEventListener('click', () => lightbox.style.display = 'none');
lightbox.addEventListener('click', e => {if(e.target === lightbox) lightbox.style.display='none';});

// Animate progress bar
document.querySelectorAll('.progress').forEach(bar=>{
  let w = bar.style.width;
  bar.style.width='0';
  setTimeout(()=>{bar.style.width=w;},500);
});
