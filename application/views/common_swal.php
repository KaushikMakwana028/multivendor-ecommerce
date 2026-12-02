<!-- SweetAlert2 Universal CDN & Theme Module -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Universal SweetAlert2 Premium Theme Styling (Website-wide & Mobile Friendly) */
    .swal2-container {
        z-index: 99999 !important;
    }

    .swal2-popup.custom-swal-popup,
    .swal2-popup {
        background: #18181b !important;
        border: 1px solid rgba(224, 16, 32, 0.4) !important;
        border-radius: 14px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8), 0 0 20px rgba(224, 16, 32, 0.15) !important;
        padding: 24px 20px !important;
        max-width: 440px !important;
        width: 90% !important;
        color: #ffffff !important;
        font-family: inherit !important;
    }

    .swal2-popup.order-details-swal-popup {
        max-width: 860px !important;
        width: 95% !important;
    }

    .swal2-title.custom-swal-title,
    .swal2-title {
        color: #ffffff !important;
        font-size: 19px !important;
        font-weight: 700 !important;
        margin-bottom: 8px !important;
    }

    .swal2-html-container.custom-swal-html,
    .swal2-html-container {
        color: #d0d0d0 !important;
        font-size: 13.5px !important;
        line-height: 1.6 !important;
        margin: 12px 0 20px !important;
    }

    .swal2-actions {
        gap: 12px !important;
        width: 100% !important;
        justify-content: center !important;
        margin-top: 10px !important;
    }

    .swal2-actions button {
        border-radius: 8px !important;
        font-weight: 600 !important;
        font-size: 13.5px !important;
        padding: 10px 22px !important;
        transition: all 0.2s ease !important;
        min-width: 110px !important;
    }

    .swal2-confirm.btn-swal-confirm,
    .swal2-confirm {
        background: #E01020 !important;
        color: #ffffff !important;
        border: 1px solid #E01020 !important;
        box-shadow: 0 4px 12px rgba(224, 16, 32, 0.35) !important;
    }

    .swal2-confirm.btn-swal-confirm:hover,
    .swal2-confirm:hover {
        background: #b00c18 !important;
        transform: translateY(-1px) !important;
    }

    .swal2-cancel.btn-swal-cancel,
    .swal2-cancel {
        background: #252528 !important;
        color: #e0e0e0 !important;
        border: 1px solid #3f3f46 !important;
    }

    .swal2-cancel.btn-swal-cancel:hover,
    .swal2-cancel:hover {
        background: #333338 !important;
        color: #ffffff !important;
    }

    .swal2-icon.swal2-warning {
        border-color: #f59e0b !important;
        color: #f59e0b !important;
    }

    .swal2-icon.swal2-error {
        border-color: #E01020 !important;
        color: #E01020 !important;
    }

    .swal2-icon.swal2-success {
        border-color: #10b981 !important;
        color: #10b981 !important;
    }

    .swal2-icon.swal2-info {
        border-color: #3b82f6 !important;
        color: #3b82f6 !important;
    }

    /* Toast styling */
    .swal2-toast {
        background: #18181b !important;
        border: 1px solid rgba(224, 16, 32, 0.3) !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.5) !important;
        color: #ffffff !important;
        border-radius: 10px !important;
    }

    .swal2-toast .swal2-title {
        color: #ffffff !important;
        font-size: 13.5px !important;
        font-weight: 500 !important;
        margin: 0 !important;
    }
</style>

<script>
    (function() {
        if (typeof Swal === 'undefined') return;

        // Toast helper
        window.swalToast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            background: '#18181b',
            color: '#ffffff',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        window.showToast = function(message, type) {
            window.swalToast.fire({
                icon: type || 'success',
                title: String(message)
            });
        };

        // Override native browser alert() with SweetAlert2
        window.alert = function(message) {
            return Swal.fire({
                title: 'Notice',
                html: String(message),
                icon: 'info',
                confirmButtonText: 'OK',
                confirmButtonColor: '#E01020',
                background: '#18181b',
                color: '#ffffff',
                customClass: {
                    popup: 'custom-swal-popup',
                    title: 'custom-swal-title',
                    htmlContainer: 'custom-swal-html',
                    confirmButton: 'btn-swal-confirm'
                }
            });
        };

        // Global async confirm helper
        window.swalConfirm = function(options) {
            const defaults = {
                title: 'Are you sure?',
                html: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#E01020',
                cancelButtonColor: '#252528',
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                focusCancel: true,
                customClass: {
                    popup: 'custom-swal-popup',
                    title: 'custom-swal-title',
                    htmlContainer: 'custom-swal-html',
                    confirmButton: 'btn-swal-confirm',
                    cancelButton: 'btn-swal-cancel'
                }
            };
            const config = Object.assign({}, defaults, typeof options === 'string' ? {
                html: options
            } : options);
            return Swal.fire(config);
        };

        // Global Click Interceptor for inline onclick="return confirm(...)" and delete buttons
        document.addEventListener('click', function(e) {
            const el = e.target.closest('[onclick*="confirm("], a.delete, a[href*="/delete/"], button.delete:not(.delete-single-btn), [data-confirm]');
            if (!el) return;

            // If user already confirmed this specific action, let it proceed normally
            if (el.dataset.swalBypass === 'true') {
                el.dataset.swalBypass = '';
                return;
            }

            // Intercept and prevent the browser's native synchronous confirm()
            e.preventDefault();
            e.stopImmediatePropagation();

            // Extract message from onclick or title or data-confirm
            let msg = el.getAttribute('data-confirm') || '';
            if (!msg) {
                const onclickAttr = el.getAttribute('onclick') || '';
                const match = onclickAttr.match(/confirm\s*\(\s*(['"])(.*?)\1\s*\)/);
                if (match && match[2]) {
                    msg = match[2];
                } else if (el.title) {
                    msg = 'Are you sure you want to ' + el.title.toLowerCase() + '?';
                } else {
                    msg = 'Are you sure you want to proceed? This action cannot be undone.';
                }
            }

            window.swalConfirm({
                title: 'Confirmation',
                html: msg,
                icon: 'warning'
            }).then((result) => {
                if (result.isConfirmed) {
                    el.dataset.swalBypass = 'true';
                    if (el.tagName === 'A' && el.href && !el.href.startsWith('javascript:')) {
                        window.location.href = el.href;
                    } else if (el.tagName === 'BUTTON' && el.type === 'submit' && el.form) {
                        el.form.submit();
                    } else {
                        const originalOnclick = el.getAttribute('onclick');
                        el.removeAttribute('onclick');
                        el.click();
                        if (originalOnclick) {
                            setTimeout(() => el.setAttribute('onclick', originalOnclick), 100);
                        }
                    }
                }
            });
        }, true);
    })();
</script>