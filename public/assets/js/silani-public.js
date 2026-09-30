/**
 * SILANI POLMAN - Public Portal Script
 */
document.addEventListener('DOMContentLoaded', function () {
  // 1. Multiple Photo Preview (Max 3)
  const photoInput = document.getElementById('complaint_photos');
  const previewGrid = document.getElementById('photo_preview_grid');

  if (photoInput && previewGrid) {
    photoInput.addEventListener('change', function (e) {
      previewGrid.innerHTML = '';
      const files = Array.from(e.target.files).slice(0, 3);

      if (e.target.files.length > 3) {
        alert('Maksimal 3 foto yang dapat dilampirkan. Hanya 3 foto pertama yang akan diproses.');
      }

      files.forEach((file, index) => {
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function (event) {
          const thumb = document.createElement('div');
          thumb.className = 'preview-thumb';
          thumb.style.cssText = 'position:relative; border-radius:8px; overflow:hidden; border:1px solid #cbd5e1; aspect-ratio:4/3; background:#1e293b;';
          thumb.innerHTML = `
            <img src="${event.target.result}" alt="Preview ${index + 1}" style="width:100%; height:100%; object-fit:cover;">
            <span style="position:absolute; bottom:4px; left:4px; font-size:10px; font-weight:700; color:#fff; background:rgba(0,0,0,0.7); padding:2px 6px; border-radius:4px;">Foto ${index + 1}</span>
          `;
          previewGrid.appendChild(thumb);
        };
        reader.readAsDataURL(file);
      });
    });
  }

  // Global handler for photo selection (supports camera & file pick)
  window.handlePhotoSelect = function (input) {
    const container = document.getElementById('photo_preview_container') || document.getElementById('photo_preview_grid');
    if (!container || !input.files) return;
    container.innerHTML = '';
    const files = Array.from(input.files).slice(0, 3);
    if (input.files.length > 3) {
      alert('Maksimal 3 foto yang dapat dilampirkan. Hanya 3 foto pertama yang akan diproses.');
    }
    files.forEach((file, index) => {
      if (!file.type.startsWith('image/')) return;
      const reader = new FileReader();
      reader.onload = function (event) {
        const thumb = document.createElement('div');
        thumb.className = 'preview-thumb';
        thumb.style.cssText = 'position:relative; border-radius:8px; overflow:hidden; border:1px solid #cbd5e1; aspect-ratio:4/3; background:#1e293b;';
        thumb.innerHTML = `
          <img src="${event.target.result}" alt="Preview ${index + 1}" style="width:100%; height:100%; object-fit:cover;">
          <span style="position:absolute; bottom:4px; left:4px; font-size:10px; font-weight:700; color:#fff; background:rgba(0,0,0,0.7); padding:2px 6px; border-radius:4px;">Foto ${index + 1}</span>
        `;
        container.appendChild(thumb);
      };
      reader.readAsDataURL(file);
    });
  };

  // 2. Set default incident date & time to right now (Makassar/WITA)
  const dateInput = document.getElementById('incident_date');
  const timeInput = document.getElementById('incident_time');
  if (dateInput && !dateInput.value) {
    const now = new Date();
    const yyyy = now.getFullYear();
    const mm = String(now.getMonth() + 1).padStart(2, '0');
    const dd = String(now.getDate()).padStart(2, '0');
    dateInput.value = `${yyyy}-${mm}-${dd}`;
  }
  if (timeInput && !timeInput.value) {
    const now = new Date();
    const hh = String(now.getHours()).padStart(2, '0');
    const min = String(now.getMinutes()).padStart(2, '0');
    timeInput.value = `${hh}:${min}`;
  }

  // 3. Mobile Navbar Toggle
  const navToggleBtn = document.getElementById('nav_mobile_toggle');
  const navContainer = document.getElementById('nav_container');
  if (navToggleBtn && navContainer) {
    navToggleBtn.addEventListener('click', function () {
      navToggleBtn.classList.toggle('active');
      navContainer.classList.toggle('open');
      document.body.classList.toggle('nav-open');
    });

    // Close mobile nav when clicking a link
    navContainer.querySelectorAll('.nav-link, .btn-nav-primary').forEach(link => {
      link.addEventListener('click', () => {
        navToggleBtn.classList.remove('active');
        navContainer.classList.remove('open');
        document.body.classList.remove('nav-open');
      });
    });
  }

  // 4. Form submit loading state
  const complaintForm = document.getElementById('complaint_form');
  if (complaintForm) {
    complaintForm.addEventListener('submit', function () {
      const submitBtn = document.getElementById('btn_submit_complaint') || document.getElementById('btn_submit_aduan');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
          <svg style="animation: spin 1s linear infinite; width:18px; height:18px; display:inline-block; vertical-align:middle; margin-right:8px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
          </svg>
          Sedang Mengirim Laporan...
        `;
      }
    });
  }
});
