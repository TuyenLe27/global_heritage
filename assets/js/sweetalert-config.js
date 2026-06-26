function showSweetAlert(icon, title, text, confirmButtonText, confirmButtonColor, onConfirm, timer = 1000) {
    Swal.fire({
        icon: icon,
        title: title,
        text: text,
        showConfirmButton: confirmButtonText ? true : false,
        confirmButtonText: confirmButtonText,
        confirmButtonColor: confirmButtonColor,
        timer: timer,
        timerProgressBar: true,
        width: 'auto',
        padding: '1rem',
        backdrop: true
    }).then(() => {
        if (typeof onConfirm === 'function') {
            onConfirm();
        }
    });
}