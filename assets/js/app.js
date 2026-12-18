// Unique - Custom JS

document.addEventListener('DOMContentLoaded', function () {

    // Bootstrap form validation
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Toggle sidebar on mobile (jika ingin tombol tambahan)
    // Bisa dipanggil dari tombol di navbar jika diperlukan
    const sidebar = document.getElementById('sidebar');
    
    // Auto-hide flash message setelah 4 detik
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 4000);
    });

});
