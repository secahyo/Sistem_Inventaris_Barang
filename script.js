const form = document.getElementById('barang-form');
const formTitle = document.getElementById('form-title');
document.querySelectorAll('.edit-button').forEach((button) => {
  button.addEventListener('click', () => {
    const item = JSON.parse(button.dataset.item);
    for (const field of ['kode', 'nama', 'kategori', 'jumlah', 'kondisi']) {
      const input = document.getElementById(field);
      input.value = item[field];
    }
    document.getElementById('kode').readOnly = true;
    formTitle.textContent = 'Ubah Data Barang';
    document.getElementById('form-barang').scrollIntoView({ behavior: 'smooth' });
  });
});
document.getElementById('reset-button').addEventListener('click', () => {
  document.getElementById('kode').readOnly = false;
  formTitle.textContent = 'Tambah Barang';
});
