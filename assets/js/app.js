document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('registrationForm');
  if (!form) return;

  const modalElement = document.getElementById('confirmationModal');
  const confirmButton = document.getElementById('confirmButton');
  const editButton = document.getElementById('editButton');
  const closeModalButton = document.getElementById('closeModalButton');
  const jurusan = document.getElementById('jurusan');
  const nama = document.getElementById('nama_lengkap');
  const nisn = document.getElementById('nisn');
  let modalInstance = null;

  function showModal() {
    if (window.bootstrap && window.bootstrap.Modal) {
      modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
      modalInstance.show();
    } else {
      modalElement.classList.add('show', 'modal-fallback-open');
      modalElement.style.display = 'block';
      modalElement.setAttribute('aria-modal', 'true');
      modalElement.removeAttribute('aria-hidden');
    }
  }
  function hideModal() {
    if (modalInstance) modalInstance.hide();
    else {
      modalElement.classList.remove('show', 'modal-fallback-open');
      modalElement.style.display = 'none';
      modalElement.setAttribute('aria-hidden', 'true');
      modalElement.removeAttribute('aria-modal');
    }
  }
  function valueOf(name) {
    if (name === 'jenis_kelamin') return form.querySelector('input[name="jenis_kelamin"]:checked')?.value || 'Belum dipilih';
    return form.elements[name]?.value?.trim() || '—';
  }
  function fillSummary() {
    const fields = [
      ['Nama lengkap', valueOf('nama_lengkap')], ['NISN', valueOf('nisn')],
      ['Tempat lahir', valueOf('tempat_lahir')], ['Tanggal lahir', valueOf('tanggal_lahir')],
      ['Jenis kelamin', valueOf('jenis_kelamin')], ['Alamat', valueOf('alamat')],
      ['Asal sekolah', valueOf('asal_sekolah')], ['Nomor HP', valueOf('no_hp')],
      ['Pilihan jurusan', valueOf('jurusan')]
    ];
    const grid = document.getElementById('summaryGrid');
    grid.replaceChildren();
    fields.forEach(([label, value]) => {
      const item = document.createElement('div');
      item.className = 'summary-item';
      const small = document.createElement('small'); small.textContent = label;
      const strong = document.createElement('strong'); strong.textContent = value;
      item.append(small, strong); grid.append(item);
    });
  }

  // onchange: perubahan jurusan langsung memberi umpan balik.
  jurusan.addEventListener('change', () => {
    const preview = document.getElementById('majorPreview');
    const previewIcon = document.getElementById('majorPreviewIcon');
    previewIcon.hidden = !jurusan.value;
    if (jurusan.value) previewIcon.src = `assets/images/jurusan/${jurusan.value}.svg`;
    preview.textContent = jurusan.value
      ? `${jurusan.value} dipilih — ${jurusan.selectedOptions[0].textContent.split(' - ').slice(1).join(' - ')}.`
      : 'Pilihan jurusan akan ditampilkan di sini.';
    preview.classList.toggle('is-selected', Boolean(jurusan.value));
  });

  // oninput: nama calon siswa memberi umpan balik langsung.
  nama.addEventListener('input', () => {
    const feedback = document.getElementById('namaFeedback');
    feedback.textContent = nama.value.trim() ? `Nama yang akan didaftarkan: ${nama.value.trim()}` : 'Nama akan ditampilkan pada ringkasan pendaftaran.';
  });

  // onkeyup: penghitung NISN merespons saat tombol keyboard dilepas.
  nisn.addEventListener('keyup', () => {
    const feedback = document.getElementById('nisnFeedback');
    const count = nisn.value.length;
    feedback.textContent = `${count}/10 digit ${count === 10 && /^[0-9]{10}$/.test(nisn.value) ? '— format sesuai' : '— NISN harus tepat 10 angka'}`;
    feedback.classList.toggle('text-success', count === 10 && /^[0-9]{10}$/.test(nisn.value));
  });

  // onsubmit: tahan pengiriman pertama, validasi, kemudian tampilkan konfirmasi.
  form.addEventListener('submit', (event) => {
    event.preventDefault();
    form.classList.add('was-validated');
    const phone = document.getElementById('no_hp');
    const nisnPattern = /^[0-9]{10}$/;
    const phonePattern = /^[0-9]{8,15}$/;
    nisn.setCustomValidity(nisnPattern.test(nisn.value) ? '' : 'NISN harus tepat 10 digit angka.');
    phone.setCustomValidity(phonePattern.test(phone.value) ? '' : 'Nomor HP harus terdiri dari 8 sampai 15 digit angka.');
    if (!form.checkValidity()) {
      form.querySelector(':invalid')?.focus();
      return;
    }
    fillSummary();
    showModal();
  });

  // onclick: tombol persetujuan mengirim data setelah ringkasan disetujui.
  confirmButton.addEventListener('click', () => {
    document.getElementById('konfirmasi').value = '1';
    confirmButton.disabled = true;
    confirmButton.innerHTML = 'Mengirim...';
    hideModal();
    form.submit(); // Server tetap melakukan validasi ulang sebelum INSERT.
  });
  editButton.addEventListener('click', hideModal);
  closeModalButton.addEventListener('click', hideModal);
  modalElement.addEventListener('click', (event) => { if (event.target === modalElement) hideModal(); });

  // Isi umpan balik awal jika form kembali dengan data sebelumnya.
  if (nama.value.trim()) nama.dispatchEvent(new Event('input'));
  if (jurusan.value) jurusan.dispatchEvent(new Event('change'));
});
