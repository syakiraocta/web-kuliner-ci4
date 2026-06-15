<footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>Store</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
</footer><script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function checkNotifications() {
    // DISESUAIKAN: Mengikuti route asli kamu yaitu api/notifications
    fetch('<?= site_url("api/notifications") ?>') 
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success' && data.count > 0) {
                data.notifications.forEach(nota => {
                    
                    let swalIcon = 'info';
                    if (nota.type === 'moderasi_tutup') swalIcon = 'error';
                    if (nota.type === 'status_kuliner' && nota.icon.includes('success')) swalIcon = 'success';

                    Swal.fire({
                        title: nota.title,
                        text: nota.message,
                        icon: swalIcon,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: true,
                        confirmButtonText: 'Cek',
                        timer: 7000,
                        timerProgressBar: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = nota.link;
                        }
                    });
                });
            }
        })
        .catch(error => console.error('Gagal mengambil notifikasi:', error));
}

document.addEventListener('DOMContentLoaded', function() {
    checkNotifications();
    setInterval(checkNotifications, 30000); // Cek ulang otomatis setiap 30 detik
});
</script>