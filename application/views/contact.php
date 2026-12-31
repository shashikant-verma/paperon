
<section class="contact-split-section">
    <div class="container">
        <div class="contact-unified-card">
            <div class="row g-0">
                <!-- Left Panel: Vibrant Red-Orange Info Card -->
                <div class="col-lg-5">
                    <div class="contact-info-panel">
                        <div class="contact-info-content">
                            <span class="contact-eyebrow">GET IN TOUCH</span>
                            <h1 class="contact-panel-title">Let's Talk Bulk Orders</h1>
                            <p class="contact-panel-subtitle">Have questions about sizes, customization, or wholesale pricing? We're here to help.</p>

                            <div class="contact-info-list">
                                <div class="contact-info-item">
                                    <span class="contact-info-badge">
                                        <i class="fi fi-rr-phone-call"></i>
                                    </span>
                                    <div>
                                        <span class="contact-info-label">Sales &amp; Support</span>
                                        <p class="contact-info-value">
                                            <a href="tel:+919695816979">+91 96958 16979</a>
                                        </p>
                                    </div>
                                </div>

                                <div class="contact-info-item">
                                    <span class="contact-info-badge">
                                        <i class="fi fi-rr-envelope"></i>
                                    </span>
                                    <div>
                                        <span class="contact-info-label">General Enquiry</span>
                                        <p class="contact-info-value">
                                            <a href="mailto:paperonindia@gmail.com">paperonindia@gmail.com</a>
                                        </p>
                                    </div>
                                </div>

                                <div class="contact-info-item">
                                    <span class="contact-info-badge">
                                        <i class="fi fi-rr-marker"></i>
                                    </span>
                                    <div>
                                        <span class="contact-info-label">Our Office</span>
                                        <p class="contact-info-value">29, 3rd Floor, Atlanta Business Hub, Vesu, Surat - 395007</p>
                                    </div>
                                </div>

                                <div class="contact-info-item">
                                    <span class="contact-info-badge">
                                        <i class="fi fi-rr-clock"></i>
                                    </span>
                                    <div>
                                        <span class="contact-info-label">Business Hours</span>
                                        <p class="contact-info-value">Mon - Sat: 10:00 AM - 7:00 PM</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="contact-panel-actions">
                            <a href="https://wa.me/919695816979?text=Hi%20PaperOn%20Team%2C%20I%20would%20like%20to%20enquire%20about%20bulk%20thermal%20paper%20rolls%20and%20labels." target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp-outline">
                                <i class="fi fi-brands-whatsapp me-2"></i>Chat on WhatsApp
                            </a>

                            <div class="contact-panel-socials">
                                <a href="https://www.instagram.com" class="contact-panel-social" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                                    <i class="fi fi-brands-instagram"></i>
                                </a>
                                <a href="https://www.facebook.com" class="contact-panel-social" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                                    <i class="fi fi-brands-facebook"></i>
                                </a>
                                <a href="https://www.linkedin.com" class="contact-panel-social" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn">
                                    <i class="fi fi-brands-linkedin"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Panel: Spacious Pure White Form -->
                <div class="col-lg-7">
                    <div class="contact-form-panel">
                        <h2 class="contact-form-heading">Send Us a Message</h2>
                        <p class="contact-form-subtitle">Fill out the form below and our team will get back to you within 2 hours.</p>

                        <?php if ( ! empty($contact_success)): ?>
                            <div class="alert alert-success mb-3" role="alert" aria-live="polite">
                                <?php echo html_escape($contact_success); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( ! empty($contact_error)): ?>
                            <div class="alert alert-danger mb-3" role="alert" aria-live="polite">
                                <?php echo html_escape($contact_error); ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( ! empty($contact_errors)): ?>
                            <div class="alert alert-danger mb-3" role="alert" aria-live="polite">
                                <ul class="mb-0 ps-3"><?php echo $contact_errors; ?></ul>
                            </div>
                        <?php endif; ?>

                        <div id="contactClientAlert" class="alert alert-danger d-none mb-3" role="alert" aria-live="polite"></div>

                        <?php
                            $old_full_name = isset($contact_old['full_name']) ? $contact_old['full_name'] : '';
                            $old_email     = isset($contact_old['email']) ? $contact_old['email'] : '';
                            $old_phone     = isset($contact_old['phone']) ? $contact_old['phone'] : '';
                            $old_message   = isset($contact_old['message']) ? $contact_old['message'] : '';
                            $old_interests = isset($contact_old['product_interest']) && is_array($contact_old['product_interest']) ? $contact_old['product_interest'] : array();
                        ?>

                        <form id="contactForm" action="<?php echo base_url('Contact/submit'); ?>" method="post" class="contact-form contact-page-form" novalidate>
                            <input type="hidden" name="<?php echo html_escape($this->security->get_csrf_token_name()); ?>" value="<?php echo html_escape($this->security->get_csrf_hash()); ?>">
                            <div class="row gy-3">
                                <div class="col-12">
                                    <label for="contactFullName" class="form-label">Full Name</label>
                                    <input type="text" id="contactFullName" name="full_name" class="form-control" placeholder="Enter your full name" value="<?php echo html_escape($old_full_name); ?>" minlength="2" maxlength="100" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="contactEmail" class="form-label">Email Address</label>
                                    <input type="email" id="contactEmail" name="email" class="form-control" placeholder="you@company.com" value="<?php echo html_escape($old_email); ?>" maxlength="150" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="contactPhone" class="form-label">Phone Number</label>
                                    <input type="tel" id="contactPhone" name="phone" class="form-control" placeholder="+91 98765 43210" value="<?php echo html_escape($old_phone); ?>" maxlength="20" required>
                                </div>

                                <div class="col-12">
                                    <span class="form-label d-block">Product Interest</span>
                                    <div class="interest-chips-group">
                                        <div class="interest-chip-item">
                                            <input type="checkbox" id="interestThermal" name="product_interest[]" value="Thermal Paper Rolls" class="interest-chip-input" <?php echo in_array('Thermal Paper Rolls', $old_interests, TRUE) ? 'checked' : ''; ?>>
                                            <label for="interestThermal" class="interest-chip-label">Thermal Paper Rolls</label>
                                        </div>
                                        <div class="interest-chip-item">
                                            <input type="checkbox" id="interestBarcode" name="product_interest[]" value="Barcode &amp; Shipping Labels" class="interest-chip-input" <?php echo in_array('Barcode & Shipping Labels', $old_interests, TRUE) ? 'checked' : ''; ?>>
                                            <label for="interestBarcode" class="interest-chip-label">Barcode &amp; Shipping Labels</label>
                                        </div>
                                        <div class="interest-chip-item">
                                            <input type="checkbox" id="interestCustom" name="product_interest[]" value="Custom Printed Rolls" class="interest-chip-input" <?php echo in_array('Custom Printed Rolls', $old_interests, TRUE) ? 'checked' : ''; ?>>
                                            <label for="interestCustom" class="interest-chip-label">Custom Printed Rolls</label>
                                        </div>
                                        <div class="interest-chip-item">
                                            <input type="checkbox" id="interestKot" name="product_interest[]" value="KOT Rolls" class="interest-chip-input" <?php echo in_array('KOT Rolls', $old_interests, TRUE) ? 'checked' : ''; ?>>
                                            <label for="interestKot" class="interest-chip-label">KOT Rolls</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="contactMessage" class="form-label">Message / Requirement</label>
                                    <textarea id="contactMessage" name="message" class="form-control" rows="4" placeholder="Tell us about your required roll sizes, quantity, or bulk specifications..." minlength="10" maxlength="2000" required><?php echo html_escape($old_message); ?></textarea>
                                </div>

                                <div class="col-12 pt-1">
                                    <button type="submit" id="contactSubmitBtn" class="btn btn-primary contact-submit-btn">Send Message &rarr;</button>
                                    <p class="contact-privacy-note">By submitting, you agree to our <a href="<?php echo base_url('privacy'); ?>">Privacy Policy</a>.</p>
                                    <div class="contact-trust-strip">
                                        <span><span class="contact-trust-check">&#10003;</span>Pan-India Delivery</span>
                                        <span class="contact-trust-dot">&bull;</span>
                                        <span><span class="contact-trust-check">&#10003;</span>GST Billing Available</span>
                                        <span class="contact-trust-dot">&bull;</span>
                                        <span><span class="contact-trust-check">&#10003;</span>Bulk Wholesale Pricing</span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Embedded Google Map Strip -->
        <div class="contact-map-card">
            <iframe
                src="https://maps.google.com/maps?q=Atlanta%20Business%20Hub%2C%20Vesu%2C%20Surat%2C%20Gujarat&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="PaperOn Office Location - Atlanta Business Hub, Vesu, Surat"></iframe>
        </div>
    </div>
</section>
