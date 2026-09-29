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
          thumb.innerHTML = `
            <img src="${event.target.result}" alt="Preview ${index + 1}">
            <span style="position:absolute; bottom:2px; left:4px; font-size:10px; color:#fff; background:rgba(0,0,0,0.6); padding:1px 4px; border-radius:3px;">Foto ${index + 1}</span>
          `;
          previewGrid.appendChild(thumb);
        };
        reader.readAsDataURL(file);
      });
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

  // 3. Form submit loading state
  const complaintForm = document.getElementById('complaint_form');
  if (complaintForm) {
    complaintForm.addEventListener('submit', function () {
      const submitBtn = document.getElementById('btn_submit_complaint');
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
          <svg style="animation: spin 1s linear infinite; width:18px; height:18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
          </svg>
          Sedang Mengirim Laporan...
        `;
      }
    });
  }
});
