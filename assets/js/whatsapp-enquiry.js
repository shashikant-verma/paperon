/**
 * PaperOn Website - WhatsApp Enquiry Function
 * Reusable function for generating product-specific WhatsApp messages
 */

(function(window) {
    'use strict';

    /**
     * WhatsApp Enquiry Manager
     * Handles all WhatsApp interactions for the PaperOn website
     */
    const WhatsAppEnquiry = {
        /**
         * Get WhatsApp number from configuration
         */
        getWhatsAppNumber: function() {
            if (typeof CONFIG !== 'undefined' && CONFIG.WHATSAPP_NUMBER) {
                return CONFIG.WHATSAPP_NUMBER;
            }
            // Fallback if config not loaded
            return '919695816979';
        },

        /**
         * Generate product-specific WhatsApp message
         * @param {string} productName - Name of the product
         * @param {string} salePrice - Current sale price (e.g., "From Rs. 300")
         * @param {string} originalPrice - Original price/MRP (e.g., "Rs. 500")
         * @returns {string} - Formatted WhatsApp message
         */
        generateProductMessage: function(productName, salePrice, originalPrice) {
            if (!productName) {
                return this.getGenericMessage();
            }

            let message = `Hi, I am interested in:\n\n*${productName}*\n\n`;
            
            if (salePrice) {
                // Remove "From" prefix if present for cleaner display
                const cleanPrice = salePrice.replace(/^From\s+/i, '');
                message += `Price: ${cleanPrice}\n`;
            }
            
            message += `\nPlease provide more details and availability.`;
            
            return message;
        },

        /**
         * Get generic message (fallback)
         */
        getGenericMessage: function() {
            return 'Hi, I want to know more about your products. Please share details.';
        },

        /**
         * Open WhatsApp with product details
         * Uses wa.me API for better compatibility
         * @param {string} productName - Product name
         * @param {string} salePrice - Sale price
         * @param {string} originalPrice - Original price
         */
        sendEnquiry: function(productName, salePrice, originalPrice) {
            const message = this.generateProductMessage(productName, salePrice, originalPrice);
            const whatsappNumber = this.getWhatsAppNumber();
            
            // Create WhatsApp URL using wa.me API
            // wa.me is better than api.whatsapp.com for direct messaging
            const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
            
            // Open in new tab
            window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
        },

        /**
         * Open WhatsApp with generic message
         */
        sendGenericEnquiry: function() {
            const message = this.getGenericMessage();
            const whatsappNumber = this.getWhatsAppNumber();
            const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank', 'noopener,noreferrer');
        },

        /**
         * Initialize all Buy Now buttons with product-specific message
         */
        initializeBuyNowButtons: function() {
            const self = this;
            
            // Find all Buy Now buttons
            document.querySelectorAll('a.btn-primary, button.btn-primary').forEach(function(button) {
                if (button.textContent.includes('Buy Now')) {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        
                        // Check if button has product data attributes
                        const productName = this.getAttribute('data-buy-product');
                        const salePrice = this.getAttribute('data-buy-sale-price');
                        const originalPrice = this.getAttribute('data-buy-original-price');
                        
                        if (productName && salePrice && originalPrice) {
                            // Send product-specific enquiry message
                            self.sendEnquiry(productName, salePrice, originalPrice);
                        } else {
                            // Fallback to generic message if no product data
                            self.sendGenericEnquiry();
                        }
                    });
                }
            });
        },

        /**
         * Initialize all Enquire Now buttons with product-specific messages
         * Call this after DOM is loaded
         */
        initializeEnquireButtons: function() {
            const self = this;
            
            // Find all enquire buttons
            const enquireButtons = document.querySelectorAll('[data-enquire-product]');
            
            enquireButtons.forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Get product details from data attributes
                    const productName = this.getAttribute('data-enquire-product');
                    const salePrice = this.getAttribute('data-enquire-sale-price');
                    const originalPrice = this.getAttribute('data-enquire-original-price');
                    
                    // Send enquiry
                    self.sendEnquiry(productName, salePrice, originalPrice);
                });
            });
        },

        /**
         * Initialize modal enquire button
         * This will be called when modal is opened with product data
         */
        initializeModalEnquireButton: function() {
            const self = this;
            const modalEnquireBtn = document.getElementById('modalEnquireBtn');
            const modalBuyNowBtn = document.getElementById('modalBuyNowBtn');
            
            if (!modalEnquireBtn && !modalBuyNowBtn) return;
            
            // Handle modal Enquire Now button
            if (modalEnquireBtn) {
                modalEnquireBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Get product title and prices from modal content
                    const productTitle = document.getElementById('modalProductTitle').textContent;
                    const originalPrice = document.getElementById('modalOriginalPrice').textContent;
                    const salePrice = document.getElementById('modalSalePrice').textContent;
                    
                    // Send enquiry with product details
                    self.sendEnquiry(productTitle, salePrice, originalPrice);
                });
            }
            
            // Handle modal Buy Now button (same as Enquire Now - product-specific)
            if (modalBuyNowBtn) {
                modalBuyNowBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Get product title and prices from modal content
                    const productTitle = document.getElementById('modalProductTitle').textContent;
                    const originalPrice = document.getElementById('modalOriginalPrice').textContent;
                    const salePrice = document.getElementById('modalSalePrice').textContent;
                    
                    // Send product-specific message (same as Enquire Now)
                    self.sendEnquiry(productTitle, salePrice, originalPrice);
                });
            }
        }
    };

    /**
     * Initialize on DOM ready
     */
    document.addEventListener('DOMContentLoaded', function() {
        WhatsAppEnquiry.initializeEnquireButtons();
        WhatsAppEnquiry.initializeModalEnquireButton();
        WhatsAppEnquiry.initializeBuyNowButtons();
    });

    /**
     * Expose WhatsAppEnquiry globally for use in inline event handlers if needed
     */
    window.WhatsAppEnquiry = WhatsAppEnquiry;

})(window);
