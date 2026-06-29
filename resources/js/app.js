import './bootstrap';
import * as bootstrap from 'bootstrap';

// Pastikan Bootstrap tersedia secara global jika ada script inline
window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', function () {
    // Inisialisasi semua elemen collapse secara manual jika otomatisnya gagal
    var collapseElementList = [].slice.call(document.querySelectorAll('.collapse'))
    var collapseList = collapseElementList.map(function (collapseEl) {
      return new bootstrap.Collapse(collapseEl, {
        toggle: false
      })
    })
});