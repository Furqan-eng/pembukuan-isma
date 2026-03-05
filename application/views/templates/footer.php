</div> 
    <footer class="footer mt-auto py-4 bg-transparent">
        <div class="container-fluid">
            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between small text-secondary">
                <div class="mb-2 mb-md-0 text-center text-md-start">
                    &copy; <?= date('Y'); ?> <span class="fw-semibold text-primary">ISMA</span>. All rights reserved.
                </div>
                <div class="d-flex flex-column flex-md-row align-items-center text-center text-md-start mt-2 mt-md-0">
                    <span class="me-md-3 mb-1 mb-md-0">Pembukuan Tahun 1447 H / 2026 M</span>
                    
                    <div class="vr me-3 d-none d-md-block"></div>
                    <span class="d-none d-md-inline me-md-3">Sistem Informasi Keuangan Terpadu</span>
                    
                    <div class="vr me-3 d-none d-md-block"></div>
                    <span>Dev by <span class="fw-semibold text-dark">Furqan</span></span>
                </div>
            </div>
        </div>
    </footer>
</div> 
</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const wrapper = document.getElementById("wrapper");
        const sidebarToggle = document.getElementById("sidebarToggle");

        // Fungsi Toggle Sidebar (Terutama untuk tampilan Mobile)
        if (sidebarToggle) {
            sidebarToggle.addEventListener("click", function(e) {
                e.preventDefault();
                // Menambah/menghapus class 'toggled' pada wrapper utama
                wrapper.classList.toggle("toggled");
            });
        }

        // Menutup sidebar secara otomatis jika layar di-resize ke ukuran besar
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                wrapper.classList.remove("toggled");
            }
        });

        // Efek Shadow pada Navbar saat halaman di-scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 10) {
                navbar.style.boxShadow = "0 4px 12px rgba(0, 0, 0, 0.08)";
            } else {
                navbar.style.boxShadow = "0 2px 10px rgba(0, 0, 0, 0.05)";
            }
        });
    });
</script>

<style>
    /* CSS Tambahan untuk Animasi Toggle Sidebar */
    #wrapper.toggled #sidebar-wrapper {
        margin-left: 0 !important;
        box-shadow: 10px 0 30px rgba(0,0,0,0.1);
    }

    /* Styling teks footer */
    .footer {
        border-top: 1px solid rgba(0,0,0,0.05);
    }
    
    @media (max-width: 768px) {
        #wrapper.toggled {
            overflow: hidden; /* Mencegah scroll saat menu mobile terbuka */
        }
    }
</style>
</body>
</html>