/**
 * PaperOn Website - Global Configuration
 * Business WhatsApp Number and other settings
 */

const CONFIG = {
    // Business WhatsApp Number (with country code, without + or spaces)
    WHATSAPP_NUMBER: '919695816979',
    
    // Business Name
    BUSINESS_NAME: 'PaperOn',
    
    // Website Name
    WEBSITE_NAME: 'PaperOn Thermal Paper',
    
    // Message Templates
    MESSAGES: {
        // Generic enquiry message (used when product details not available)
        GENERIC: 'Hi, I want to know more about your products. Please share details.',
        
        // Product-specific enquiry message template
        // Variables: {productName}, {price}, {originalPrice}
        PRODUCT: 'Hi, I am interested in: {productName}\n\nPrice: {price}\nMRP: {originalPrice}\n\nPlease provide more details and availability.'
    }
};
