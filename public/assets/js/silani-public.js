/**
 * SILANI POLMAN - Public Portal Script
 */

// Global handler for photo selection (supports camera & file pick across all pages)
window.handlePhotoSelect = function (input) {
  const container = document.getElementById('photo_preview_container') || document.getElementById('photo_preview_grid');
  if (!container || !input.files || input.files.length === 0) return;
  container.innerHTML = '';

  if (input.files.length > 3) {
    alert('Perhatian: Maksimal 3 foto yang dapat dilampirkan. Hanya 3 foto pertama yang akan diproses.');
  }

  const files = Array.from(input.files).slice(0, 3);
  files.forEach((file, index) => {
    const reader = new FileReader();
    reader.onload = function (event) {
      const thumb = document.createElement('div');
      thumb.className = 'preview-thumb';
      thumb.style.cssText = 'position:relative; border-radius:10px; overflow:hidden; border:2px solid #3b82f6; aspect-ratio:4/3; background:#0f172a; box-shadow:0 4px 12px rgba(0,0,0,0.12);';
      const sizeKB = (file.size / 1024).toFixed(0);
      thumb.innerHTML = `
        <img src="${event.target.result}" alt="Preview ${index + 1}" style="width:100%; height:100%; object-fit:cover;">
        <span style="position:absolute; bottom:4px; left:4px; font-size:11px; font-weight:700; color:#fff; background:rgba(15,23,42,0.85); padding:2px 8px; border-radius:6px;">Foto ${index + 1} (${sizeKB} KB)</span>
        <button type="button" onclick="clearPhotoSelection()" style="position:absolute; top:4px; right:4px; background:#ef4444; color:#fff; border:none; border-radius:999px; width:24px; height:24px; cursor:pointer; font-size:13px; font-weight:800; line-height:1; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 6px rgba(0,0,0,0.3);" title="Hapus Foto">✕</button>
      `;
      container.appendChild(thumb);
    };
    reader.readAsDataURL(file);
  });
};

window.clearPhotoSelection = function () {
  const p1 = document.getElementById('photo_input');
  if (p1) p1.value = '';
  const p2 = document.getElementById('complaint_photos');
  if (p2) p2.value = '';
  const c1 = document.getElementById('photo_preview_container');
  if (c1) c1.innerHTML = '';
  const c2 = document.getElementById('photo_preview_grid');
  if (c2) c2.innerHTML = '';
};

document.addEventListener('DOMContentLoaded', function () {
  // 1. Multiple Photo Preview (Max 3)
  const photoInput = document.getElementById('complaint_photos');
  if (photoInput) {
    photoInput.addEventListener('change', function (e) {
      window.handlePhotoSelect(e.target);
    });
  }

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
