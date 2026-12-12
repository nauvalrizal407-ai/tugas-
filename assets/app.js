document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('#registrationForm');
  const modal = new bootstrap.Modal('#confirmModal');
  const alertBox = document.querySelector('#clientAlert');
  const showAlert = (message, type='danger') => { alertBox.className = `alert alert-${type}`; alertBox.textContent = message; };
  const setField = (el, valid) => { el.classList.toggle('field-ok', valid); el.classList.toggle('field-bad', !valid); };
  document.querySelector('#jurusan').addEventListener('change', e => { document.querySelector('#jurusanHelp').textContent = e.target.value ? `Jurusan ${e.target.value} dipilih.` : 'Pilih salah satu kompetensi keahlian.'; });
  document.querySelector('#nama').addEventListener('input', e => { document.querySelector('#namaHelp').textContent = `${e.target.value.trim().length} karakter terisi.`; setField(e.target, e.target.value.trim().length >= 3); });
  document.querySelector('#nisn').addEventListener('keyup', e => { e.target.value = e.target.value.replace(/\D/g,'').slice(0,10); document.querySelector('#nisnHelp').textContent = `${e.target.value.length}/10 digit`; setField(e.target, /^\d{10}$/.test(e.target.value)); });
  form.addEventListener('submit', e => { e.preventDefault(); alertBox.className='alert d-none'; if (!form.checkValidity() || !/^\d{10}$/.test(form.nisn.value) || form.nama.value.trim().length < 3) { form.classList.add('was-validated'); showAlert('Periksa kembali data yang belum lengkap atau format yang salah.'); return; } const values = {nisn:form.nisn.value,nama:form.nama.value,asal_sekolah:form.asal_sekolah.value,jurusan:form.jurusan.value,jenis_kelamin:form.jenis_kelamin.value,alamat:form.alamat.value}; document.querySelector('#summary').innerHTML = Object.entries(values).map(([k,v]) => `<dt class="col-5">${k.replace('_',' ')}</dt><dd class="col-7">${v.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]))}</dd>`).join(''); modal.show(); });
  document.querySelector('#confirmBtn').addEventListener('click', () => { document.querySelector('#confirmBtn').disabled=true; form.submit(); });
});
