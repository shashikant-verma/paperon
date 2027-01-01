<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Column 1: Brand -->
            <div class="footer-col-brand">
                <img src="<?php echo base_url('assets/images/logo-dark.webp'); ?>" alt="PaperOn logo" class="footer-logo" width="165" height="55" loading="lazy">
                <p class="footer-desc">PaperOn provides premium thermal paper rolls and labels for retail and business operations. Quality products, reliable service.</p>

                <!-- Social Icons -->
                <div class="footer-socials">
                    <a href="https://www.instagram.com" class="footer-social-icon" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                        <i class="fi fi-brands-instagram" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.facebook.com" class="footer-social-icon" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                        <i class="fi fi-brands-facebook" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.linkedin.com" class="footer-social-icon" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn">
                        <i class="fi fi-brands-linkedin" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <!-- Column 2: Product -->
            <div class="footer-col-nav">
                <h5 class="footer-section-heading">Product</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?php echo base_url('#use_cases'); ?>">Use Cases</a></li>
                    <li><a href="<?php echo base_url('#categories'); ?>">Categories</a></li>
                    <li><a href="<?php echo base_url('#products'); ?>">Products</a></li>
                    <li><a href="<?php echo base_url('#testimonial'); ?>">Testimonial</a></li>
                    <li><a href="<?php echo base_url('#clients'); ?>">Our Clients</a></li>
                </ul>
            </div>

            <!-- Column 3: Company -->
            <div class="footer-col-nav">
                <h5 class="footer-section-heading">Company</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?php echo base_url('About'); ?>">About Us</a></li>
                    <li><a href="<?php echo base_url('Contact'); ?>">Contact Us</a></li>
                    <li><a href="<?php echo base_url('privacy'); ?>">Privacy Policy</a></li>
                    <li><a href="<?php echo base_url('terms'); ?>">Terms &amp; Condition</a></li>
                    <li><a href="<?php echo base_url('refund'); ?>">Refund Policy</a></li>
                </ul>
            </div>

            <!-- Column 4: Contact Info -->
            <div class="footer-col-contact">
                <h5 class="footer-section-heading">Contact</h5>
                <div class="footer-contact-info">
                    <p>
                        <span class="footer-contact-badge" aria-hidden="true"><i class="fi fi-rr-phone-call"></i></span>
                        <span class="footer-contact-text"><strong>Sales:</strong> <a href="tel:+919695816979">+91 96958 16979</a></span>
                    </p>
                    <p>
                        <span class="footer-contact-badge" aria-hidden="true"><i class="fi fi-rr-user-headset"></i></span>
                        <span class="footer-contact-text"><strong>Support:</strong> <a href="tel:+919695816979">+91 96958 16979</a></span>
                    </p>
                    <p>
                        <span class="footer-contact-badge" aria-hidden="true"><i class="fi fi-rr-envelope"></i></span>
                        <span class="footer-contact-text"><strong>Email:</strong> <a href="mailto:paperonindia@gmail.com">paperonindia@gmail.com</a></span>
                    </p>
                    <p>
                        <span class="footer-contact-badge" aria-hidden="true"><i class="fi fi-rr-marker"></i></span>
                        <span class="footer-contact-text"><strong>Address:</strong> 29, 3rd Floor, Atlanta Business Hub, Vesu, Surat - 395007</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>
<div class="footer-bottom">
    <div class="container">
        <div class="footer-bottom-inner">
            <p class="text-center">&copy; <?php echo date('Y'); ?> PaperOn (DEFINE SOFTWARES PRIVATE LIMITED). All Rights Reserved.</p>
        </div>
    </div>
</div>


<a href="https://api.whatsapp.com/send/?phone=919695816979&text=Hi+PaperOn+Team%2C+I+would+like+to+enquire+about+thermal+paper+rolls+and+labels.&type=phone_number&app_absent=0" class="whatsapp_btn" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"><i class="fi fi-brands-whatsapp" aria-hidden="true"></i></a>

<button type="button" id="scrollTopBtn" class="scroll-top-btn" aria-label="Scroll to top" title="Back to top">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="18 15 12 9 6 15"></polyline>
    </svg>
</button>


<script src="<?php echo base_url('assets/js/jquery.min.js'); ?>" defer></script>
<script src="<?php echo base_url('assets/plugins/owl-carousel/owl.carousel.min.js'); ?>" defer></script>
<script src="<?php echo base_url('assets/js/bootstrap.min.js'); ?>" defer></script>
<script src="<?php echo base_url('assets/js/config.js'); ?>" defer></script>
<script src="<?php echo base_url('assets/js/whatsapp-enquiry.js'); ?>" defer></script>
<?php $script_js_ver = file_exists(FCPATH . 'assets/js/script.js') ? filemtime(FCPATH . 'assets/js/script.js') : '1'; ?>
<script src="<?php echo base_url('assets/js/script.js?v=' . $script_js_ver); ?>" defer></script>
</body>

</html>
