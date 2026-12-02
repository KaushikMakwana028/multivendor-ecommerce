    </main>
    <!-- Footer -->
    <?php
    $CI =& get_instance();
    $admin_info = null;

    if ($CI->db->table_exists('retail_admins')) {
        $admin_info = $CI->db->order_by('id', 'ASC')->get('retail_admins')->row();
    }
    if (!$admin_info && $CI->db->table_exists('retail_users')) {
        $admin_info = $CI->db->get_where('retail_users', array('role' => 1))->row();
    }
    if (!$admin_info && $CI->db->table_exists('users')) {
        $admin_info = $CI->db->get_where('users', array('role' => 1))->row();
    }

    $footer_address = !empty($admin_info->address) ? $admin_info->address : 'Rajkot, Gujarat, India';
    $footer_email   = !empty($admin_info->email) ? $admin_info->email : 'support@ghanshyammurtibhandar.com';
    $footer_phone   = !empty($admin_info->mobile) ? $admin_info->mobile : (!empty($admin_info->phone_number) ? $admin_info->phone_number : '+91 81603 48894');
    ?>

    <footer class="footer-custom pt-5 pb-4 mt-5" style="border-top: 1px solid var(--border-dark); background: linear-gradient(180deg, rgba(13, 13, 16, 0.96) 0%, #070709 100%);">
        <div class="container">
            <div class="row g-4">
                <!-- Brand details -->
                <div class="col-lg-4 col-md-6">
                    <a href="<?php echo site_url('/'); ?>" class="d-inline-block mb-3">
                        <img src="<?php echo base_url('uploads/ghanshyam-murti-logo-dark-bg.png'); ?>" alt="Ghanshyam Murti Bhandar" style="max-height: 40px;">
                    </a>
                    <p class="text-secondary mb-3" style="font-size: 13.5px; line-height: 1.75; max-width: 340px;">
                        Traditional murti craftsmanship, devotional essentials, and trusted service for homes, temples, and spiritual spaces. Fine art handcrafted in Rajkot, Gujarat, India.
                    </p>
                    <div class="d-inline-flex gap-2">
                        <a href="#" class="footer-social-btn" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="footer-social-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="footer-social-btn" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Links -->
                <div class="col-6 col-md-3 col-lg-2">
                    <h5 class="footer-heading">Explore</h5>
                    <ul class="list-unstyled footer-links-list">
                        <li><a href="<?php echo site_url('/'); ?>">Home</a></li>
                        <li><a href="<?php echo site_url('categories'); ?>">Categories</a></li>
                        <li><a href="<?php echo site_url('products'); ?>">All Products</a></li>
                        <li><a href="<?php echo site_url('cart'); ?>">Shopping Cart</a></li>
                    </ul>
                </div>

                <!-- Policies -->
                <div class="col-6 col-md-3 col-lg-3">
                    <h5 class="footer-heading">Policies</h5>
                    <ul class="list-unstyled footer-links-list">
                        <li><a href="<?php echo site_url('privacy_policy'); ?>">Privacy Policy</a></li>
                        <li><a href="<?php echo site_url('terms_conditions'); ?>">Terms & Conditions</a></li>
                        <li><a href="<?php echo site_url('refund_policy'); ?>">Refund Policy</a></li>
                    </ul>
                </div>

                <!-- Contact info -->
                <div class="col-lg-3 col-md-12">
                    <h5 class="footer-heading">Contact Us</h5>
                    <div class="footer-contact-list">
                        <div class="footer-contact-item">
                            <i class="fas fa-location-dot"></i>
                            <span><?php echo htmlspecialchars($footer_address); ?></span>
                        </div>
                        <div class="footer-contact-item">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?php echo htmlspecialchars($footer_email); ?>"><?php echo htmlspecialchars($footer_email); ?></a>
                        </div>
                        <div class="footer-contact-item">
                            <i class="fas fa-phone"></i>
                            <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $footer_phone); ?>"><?php echo htmlspecialchars($footer_phone); ?></a>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4" style="border-color: var(--border-dark); opacity: 1;">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
                <p class="text-secondary m-0" style="font-size: 12.5px;">
                    &copy; <?php echo date('Y'); ?> <strong class="text-white">Ghanshyam Murti Bhandar</strong>. All rights reserved.
                </p>
                <p class="text-muted m-0" style="font-size: 12px;">
                    Handcrafted with devotion in Rajkot, India
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JavaScript Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .footer-heading {
            font-family: 'Outfit', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 16px;
        }
        .footer-links-list li {
            margin-bottom: 10px;
        }
        .footer-links-list a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 13.5px;
            transition: color 0.2s, padding-left 0.2s;
        }
        .footer-links-list a:hover {
            color: var(--text-primary);
            padding-left: 4px;
        }
        .footer-contact-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13.5px;
            color: var(--text-secondary);
        }
        .footer-contact-item i {
            color: var(--primary-red);
            margin-top: 4px;
            width: 14px;
            flex-shrink: 0;
        }
        .footer-contact-item a {
            color: var(--text-secondary);
            text-decoration: none;
            word-break: break-word;
            transition: color 0.2s;
        }
        .footer-contact-item a:hover {
            color: var(--gold);
        }
        .footer-social-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-dark);
            color: var(--text-secondary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.25s;
        }
        .footer-social-btn:hover {
            border-color: var(--gold);
            color: var(--gold);
            background: rgba(212, 175, 55, 0.08);
            transform: translateY(-2px);
        }
    </style>
<?php $this->load->view('common_swal'); ?>
</body>
</html>
