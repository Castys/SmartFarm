// JavaScript untuk fungsionalitas tambahan
document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk search table
    const searchInputs = document.querySelectorAll('#searchInput');
    searchInputs.forEach(input => {
        input.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const table = this.closest('.card').querySelector('table');
            const rows = table.querySelectorAll('tbody tr');
            
            let visibleRows = 0;
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(filter)) {
                    row.style.display = '';
                    visibleRows++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Tampilkan pesan jika tidak ada data yang cocok
            const tbody = table.querySelector('tbody');
            let noResultsRow = tbody.querySelector('.no-results');
            
            if (visibleRows === 0 && !noResultsRow) {
                noResultsRow = document.createElement('tr');
                noResultsRow.className = 'no-results';
                noResultsRow.innerHTML = `<td colspan="100" class="text-center text-muted py-3">
                    <i class="bi bi-search"></i> Tidak ada data yang cocok dengan pencarian
                </td>`;
                tbody.appendChild(noResultsRow);
            } else if (visibleRows > 0 && noResultsRow) {
                noResultsRow.remove();
            }
        });
    });

    // Fungsi untuk show entries
    const entriesSelects = document.querySelectorAll('#entries');
    entriesSelects.forEach(select => {
        select.addEventListener('change', function() {
            const rowsPerPage = parseInt(this.value);
            const table = this.closest('.card').querySelector('table');
            const rows = table.querySelectorAll('tbody tr');
            const totalRows = rows.length;
            
            // Sembunyikan semua rows terlebih dahulu
            rows.forEach(row => row.style.display = 'none');
            
            // Tampilkan rows sesuai dengan halaman
            for (let i = 0; i < Math.min(rowsPerPage, totalRows); i++) {
                if (rows[i].style.display !== 'none') {
                    rows[i].style.display = '';
                }
            }
            
            // TODO: Implementasi pagination lengkap bisa ditambahkan di sini
            console.log('Show ' + this.value + ' entries');
        });
    });

    // Auto-hide alerts setelah 5 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
        
    // SweetAlert2 konfirmasi hapus produk
    const hapusProdukButtons = document.querySelectorAll('.js-hapus-produk');
    hapusProdukButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            // Prefer data-href (used in markup) but fallback to href
            const href = this.getAttribute('data-href') || this.getAttribute('href');
            const nama = this.getAttribute('data-nama') || this.getAttribute('data-name') || '';

            // If no target, show error and stop
            if (!href) {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan',
                    text: 'URL tujuan hapus tidak ditemukan.',
                    timer: 2000,
                    showConfirmButton: false
                });
                return;
            }

            Swal.fire({
                title: 'Yakin ingin menghapus?',
                html: nama ? `Produk <b>${nama}</b> akan dihapus!` : 'Item akan dihapus!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                  popup: 'swal2-animate swal2-fade-in',
                  confirmButton: 'btn btn-danger',
                  cancelButton: 'btn btn-secondary'
                },
                buttonsStyling: false,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    // disable all delete buttons to avoid double clicks
                    hapusProdukButtons.forEach(b => b.setAttribute('disabled', 'disabled'));
                    return new Promise((resolve) => {
                        // small delay for UX so user sees loader; then redirect
                        setTimeout(() => { resolve(true); }, 250);
                    });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Use location assign so it behaves like a normal navigation and preserves back history
                    window.location.assign(href);
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'info',
                        title: 'Aksi dibatalkan',
                        showConfirmButton: false,
                        timer: 800,
                        timerProgressBar: true,
                        customClass: {
                            popup: 'swal2-animate swal2-fade-in'
                        }
                    });
                }
                // re-enable buttons after choice (small delay to ensure navigation can start)
                setTimeout(() => { hapusProdukButtons.forEach(b => b.removeAttribute('disabled')); }, 500);
            });
        });
    });


    // Format input harga otomatis
    const hargaInputs = document.querySelectorAll('input[name="harga"]');
    hargaInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const value = parseInt(this.value.replace(/\D/g, ''));
            if (!isNaN(value)) {
                this.value = value.toLocaleString('id-ID');
            }
        });
        input.addEventListener('focus', function() {
            this.value = this.value.replace(/\D/g, '');
        });
    });

    // Validasi gambar pada tambah/edit produk (ukuran & tipe)
    const gambarInputs = document.querySelectorAll('input[type="file"][name="gambar"]');
    gambarInputs.forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) return;
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            const maxSize = 2 * 1024 * 1024; // 2MB
            if (!allowedTypes.includes(file.type)) {
                alert('Format gambar harus JPG, PNG, atau GIF.');
                this.value = '';
                return;
            }
            if (file.size > maxSize) {
                alert('Ukuran gambar maksimal 2MB.');
                this.value = '';
                return;
            }
        });
    });

       
});

// Fungsi helper untuk format angka
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}