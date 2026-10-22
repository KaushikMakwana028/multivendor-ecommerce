    <!-- Footer -->
    <?php
    $CI =& get_instance();
    $admin_info = null;

    // 1. Check if retail_admins table exists and query it
    if ($CI->db->table_exists('retail_admins')) {
        $admin_info = $CI->db->order_by('id', 'ASC')->get('retail_admins')->row();
    }
    
    // 2. Fallback to retail_users role 1 (Admin/Retail Owner, NOT customer role 0)
    if (!$admin_info && $CI->db->table_exists('retail_users')) {
        $admin_info = $CI->db->get_where('retail_users', array('role' => 1))->row();
    }

    // 3. Fallback to users role 1 (B2C Admin)
    if (!$admin_info && $CI->db->table_exists('users')) {
        $admin_info = $CI->db->get_where('users', array('role' => 1))->row();
    }

    // Assign fallback constants if fields are empty
    $footer_address = !empty($admin_info->address) ? $admin_info->address : 'Rajkot, Gujarat, India';
    $footer_email   = !empty($admin_info->email) ? $admin_info->email : 'support@ghanshyammurtibhandar.com';
    $footer_phone   = !empty($admin_info->mobile) ? $admin_info->mobile : (!empty($admin_info->phone_number) ? $admin_info->phone_number : '+91 81603 48894');
    ?>

    <footer class="footer-custom pt-5 pb-4 mt-5" style="border-top: 1px solid var(--border-dark); background-color: rgba(9, 9, 11, 0.95) !important;">
        <div class="container text-center text-md-start">
            <div class="row">
                <!-- Brand details -->
                <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                    <img src="<?php echo base_url('uploads/ghanshyam-murti-logo-dark-bg.png'); ?>" alt="Ghanshyam Murti Bhandar" class="mb-3" style="max-height: 40px;">
                    <p class="text-secondary" style="font-size: 13.5px; line-height: 1.8;">
                        Traditional murti craftsmanship, devotional essentials, and trusted service for homes, temples, and spiritual spaces. Fine art handcrafted in Rajkot, Gujarat, India.
                    </p>
                </div>
                <!-- Links -->
                <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold text-danger" style="font-size: 14px; letter-spacing: 1.5px; font-weight: 700; font-family: 'Outfit', sans-serif;">Explore</h5>
                    <p><a href="<?php echo site_url('/'); ?>" class="text-secondary text-decoration-none hover-link" style="font-size: 13.5px;">Home</a></p>
                    <p><a href="<?php echo site_url('categories'); ?>" class="text-secondary text-decoration-none hover-link" style="font-size: 13.5px;">Categories</a></p>
                    <p><a href="<?php echo site_url('products'); ?>" class="text-secondary text-decoration-none hover-link" style="font-size: 13.5px;">Products</a></p>
                </div>
                <!-- Policies -->
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold text-danger" style="font-size: 14px; letter-spacing: 1.5px; font-weight: 700; font-family: 'Outfit', sans-serif;">Policies</h5>
                    <p><a href="<?php echo site_url('privacy_policy'); ?>" class="text-secondary text-decoration-none hover-link" style="font-size: 13.5px;">Privacy Policy</a></p>
                    <p><a href="<?php echo site_url('terms_conditions'); ?>" class="text-secondary text-decoration-none hover-link" style="font-size: 13.5px;">Terms & Conditions</a></p>
                    <p><a href="<?php echo site_url('refund_policy'); ?>" class="text-secondary text-decoration-none hover-link" style="font-size: 13.5px;">Refund Policy</a></p>
                </div>
                <!-- Contact info -->
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold text-danger" style="font-size: 14px; letter-spacing: 1.5px; font-weight: 700; font-family: 'Outfit', sans-serif;">Contact Us</h5>
                    <p class="text-secondary" style="font-size: 13.5px;"><i class="fas fa-home me-2"></i> <?php echo htmlspecialchars($footer_address); ?></p>
                    <p class="text-secondary" style="font-size: 13.5px;"><i class="fas fa-envelope me-2"></i> <?php echo htmlspecialchars($footer_email); ?></p>
                    <p class="text-secondary" style="font-size: 13.5px;"><i class="fas fa-phone me-2"></i> <?php echo htmlspecialchars($footer_phone); ?></p>
                </div>
            </div>
            
            <hr class="mb-4 bg-secondary" style="opacity: 0.15;">
            
            <div class="row align-items-center">
                <div class="col-md-7 col-lg-8 text-md-start">
                    <p class="text-secondary" style="font-size: 12px; margin: 0;">
                        &copy; <?php echo date('Y'); ?> <strong>Ghanshyam Murti Bhandar</strong>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-5 col-lg-4 text-md-end mt-2 mt-md-0">
                    <div class="d-inline-flex gap-3">
                        <a href="#" class="text-secondary hover-icon" style="font-size: 16px;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-secondary hover-icon" style="font-size: 16px;"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-secondary hover-icon" style="font-size: 16px;"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-secondary hover-icon" style="font-size: 16px;"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JavaScript Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        .hover-link:hover {
            color: var(--primary-red) !important;
            text-decoration: underline !important;
        }
        .hover-icon:hover {
            color: var(--gold) !important;
        }
    </style>
<?php $this->load->view('common_swal'); ?>
</body>
</html>
