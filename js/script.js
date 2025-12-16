// script.js

document.addEventListener("DOMContentLoaded", function() {
    console.log("PMI Medan System is fully loaded.");

    // Inisialisasi tooltip Bootstrap
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(tooltipTriggerEl => {
        if (window.bootstrap && bootstrap.Tooltip) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        }
    });

    // Konfirmasi Hapus (untuk tombol dengan atribut data-confirm="delete")
    document.querySelectorAll('[data-confirm="delete"]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm("PERINGATAN! Anda yakin ingin menghapus data ini secara permanen?")) {
                e.preventDefault();
            }
        });
    });

    // Tombol Scroll-to-Top (dibuat dinamis agar tersedia di semua halaman)
    const scrollButton = document.createElement('button');
    scrollButton.innerHTML = '<i class="fas fa-arrow-up"></i>';
    scrollButton.className = 'scroll-top-btn';
    document.body.appendChild(scrollButton);

    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            scrollButton.classList.add('show');
        } else {
            scrollButton.classList.remove('show');
        }
    });

    scrollButton.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Animasi masuk (scroll reveal) untuk elemen dengan class .reveal
    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        revealElements.forEach(el => observer.observe(el));
    } else {
        // Fallback sederhana: tampilkan semua tanpa animasi ketika observer tidak didukung
        revealElements.forEach(el => el.classList.add('visible'));
    }
});