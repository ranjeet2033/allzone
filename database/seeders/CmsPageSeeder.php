<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\CmsPage;
use Illuminate\Database\Seeder;

class CmsPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title' => 'About ALLZONE',
                'slug' => 'about-us',
                'meta_title' => 'About Us - ALLZONE',
                'meta_description' => 'Learn more about ALLZONE, an enterprise multi-vendor e-commerce marketplace connecting local stores with national commerce.',
                'content' => "Welcome to ALLZONE – Your Premier Multi-Vendor E-Commerce Marketplace.\n\nAt ALLZONE, we bridge the gap between traditional retail and modern digital commerce. Our unified platform connects customers with verified local neighborhood stores for 10-30 minute quick deliveries while providing nationwide access to trusted brands and authorized merchants.\n\nOur Mission:\nTo empower retailers with cutting-edge digital inventory tools, automated cargo logistics, and instant fulfillment capabilities while giving shoppers unparalleled speed, genuine products, and unbeatable prices.\n\nWhy ALLZONE?\n- Hyperlocal Speed: Partnering with local stores for under 30-minute delivery.\n- 100% Authenticity: Direct partnerships with authorized brand distributors.\n- Omnichannel Flexibility: Doorstep delivery, store pickup, and nationwide freight shipping.\n- Secure Payments: Protected transactions via UPI, Cards, NetBanking, and Cash on Delivery.",
                'is_active' => true,
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'meta_title' => 'Privacy Policy - ALLZONE',
                'meta_description' => 'Read ALLZONE\'s privacy policy regarding customer data protection, tracking, and compliance.',
                'content' => "ALLZONE (\"ALLZONE\", \"we\", \"us\", or \"our\") is committed to protecting your personal information and privacy rights.\n\n1. Information We Collect:\n- Personal Identification: Name, phone number, email address, and delivery addresses.\n- Geolocation Data: Precise or approximate GPS coordinates collected to locate nearby stores and calculate dynamic delivery times.\n- Transaction Information: Order history, items purchased, and payment method details (we do not store raw card numbers or CVVs).\n\n2. How We Use Your Data:\n- To fulfill and deliver orders from nearby partner stores and warehouses.\n- To provide live order tracking and rider updates.\n- To detect fraud and protect the security of our platform.\n- To send important transactional notifications regarding your orders.\n\n3. Data Protection & Sharing:\nWe never sell your personal data. We only share necessary delivery information (address and contact phone) with verified fulfillment partners and delivery riders for the sole purpose of delivering your orders.\n\n4. Your Rights:\nYou may request access to, correction of, or deletion of your personal account data at any time by contacting our privacy team at privacy@allzone.in.",
                'is_active' => true,
            ],
            [
                'title' => 'Terms of Service',
                'slug' => 'terms-of-service',
                'meta_title' => 'Terms & Conditions - ALLZONE',
                'meta_description' => 'ALLZONE Terms & Conditions governing sellers, customers, payments, shipping, returns, and dispute jurisdiction.',
                'content' => "ALLZONE\nTERMS & CONDITIONS\n\n1. Introduction to the Platform\nALLZONE is an online multi-vendor e-commerce platform through which various sellers can offer their products and services to customers. The platform provides an online marketplace facility connecting sellers and customers for business transactions.\n\n2. Rules for Sellers\n1. Every seller must provide accurate details, including their name, address, mobile number, bank details, and all necessary business documents.\n2. The respective seller shall be responsible for the quality, description, pricing, and legality of the products uploaded by them.\n3. Selling counterfeit, prohibited, illegal, or misleading products is strictly prohibited.\n4. In case of false information, fraudulent activities, or violations, ALLZONE reserves the right to suspend or terminate the seller's account.\n5. Sellers must comply with all policies, rules, and regulations of the platform.\n\n3. Rules for Customers (BUYERS)\n1. Customers must provide accurate name, address, and contact details while placing an order.\n2. Records of orders and payments made by customers may be maintained on the platform.\n3. Product delivery, quality, returns, and refunds shall be governed by the applicable policies and terms of the respective products.\n4. Appropriate action may be taken in cases of fraud, false claims, or intentional submission of incorrect information.\n\n4. Payment and Commission Policy\n1. ALLZONE may charge sellers a commission or service fee as per the applicable terms and conditions.\n2. Details regarding payments, settlements, and other applicable charges shall be communicated to sellers.\n3. In case of payment delays due to banking, payment gateway, or technical issues, the matter shall be investigated accordingly.\n4. All payments shall comply with applicable Indian laws and tax regulations.\n\n5. Orders, Shipping and Delivery\n1. The responsibility for order packaging and shipping shall lie with the respective seller or logistics partner, as per the applicable arrangement.\n2. Customers may raise complaints through the platform in case of delivery delays.\n3. Complaints regarding incorrect, damaged, or incomplete products must be submitted within the prescribed time limit.\n4. Delivery may be affected due to natural disasters, transportation disruptions, or other unavoidable circumstances.\n\n6. Returns, Refunds and Cancellations\n1. Returns and refunds shall be governed by the applicable return policy of the platform and the terms and conditions of the respective products.\n2. Customers may raise complaints if they receive incorrect, damaged, or defective products.\n3. Refunds shall be processed after appropriate verification and in accordance with applicable rules and regulations.\n4. Both customers and sellers must provide reasonable cooperation during the complaint and refund resolution process.\n\n7. Account and Platform Security\n1. Every user shall be responsible for maintaining the security of their account and login credentials.\n2. Fraudulent activities, fake accounts, or misuse of the platform are strictly prohibited.\n3. In case of violation of platform rules, ALLZONE reserves the right to restrict, suspend, or terminate accounts in accordance with applicable laws.\n\n8. Platform Responsibilities\nALLZONE operates as a multi-vendor marketplace, providing business facilities to sellers and customers. Responsibility concerning incorrect information provided by sellers, product quality, packaging, or other violations shall be determined in accordance with applicable laws and the role and responsibility of the respective parties.\n\n9. Privacy and Data Protection\nPersonal information of customers and sellers may be used for order processing, payments, delivery, customer support, and legal requirements. The use and protection of personal data shall be governed by applicable data protection laws and the platform's Privacy Policy.\n\n10. Dispute Resolution and Jurisdiction\nAny disputes relating to the ALLZONE online multi-vendor e-commerce platform, including business disputes, payment disputes, seller and customer disputes, service-related disputes, contractual disputes, or disputes concerning the operation of the platform, shall first be attempted to be resolved through mutual discussion and written complaints.\n\nSpecial Jurisdiction Clause:\nFor all disputes and legal matters arising between ALLZONE and its sellers, customers, and other business associates, where the courts at Pratapgarh, Uttar Pradesh, have jurisdiction under applicable law, the competent courts at Pratapgarh shall have exclusive and sole jurisdiction.\nThe parties agree that, wherever legally permissible, the competent courts at Pratapgarh shall be preferred over other courts having concurrent jurisdiction for the resolution of such disputes.\nThe jurisdiction of the Allahabad High Court shall remain in accordance with its appellate, revisional, writ, or other statutory jurisdiction under the Constitution of India and applicable laws.\nNothing in this clause shall exclude or restrict the jurisdiction of any court, consumer commission, or statutory authority whose jurisdiction cannot legally be excluded by contractual agreement.\n\n11. Changes to Terms and Conditions\nALLZONE reserves the right to modify or update these Terms & Conditions according to business requirements and changes in applicable laws. Any revised terms shall be published on the platform.\n\n12. Acceptance of Terms and Conditions\nBy creating an account, registering as a seller, or using the ALLZONE platform, the concerned individual agrees that they have read, understood, and accepted these Terms & Conditions, subject to applicable laws.",
                'is_active' => true,
            ],
            [
                'title' => 'Returns & Cancellation Policy',
                'slug' => 'returns-and-cancellation',
                'meta_title' => 'Returns, Refunds & Cancellations - ALLZONE',
                'meta_description' => 'Information on our hassle-free 7-day return policy and order cancellation guidelines.',
                'content' => "At ALLZONE, customer satisfaction is our top priority. We offer a transparent, customer-first return and refund experience.\n\n1. Cancellation:\n- Orders can be cancelled at any time before dispatch or packaging begins directly from the 'My Orders' section.\n- For Quick Commerce orders, cancellations must be made within 2 minutes of placement due to rapid picking and dispatch.\n\n2. Return Window:\n- General Merchandise & Electronics: 7 days from delivery date.\n- Perishables, Dairy & Fresh Groceries: Immediate inspection upon delivery; returns accepted on the spot or within 24 hours if damaged/spoiled.\n\n3. Refund Processing:\n- Instant refunds for UPI and wallet payments within 2-4 hours of return approval.\n- Credit/Debit cards & NetBanking: 3-5 business days as per banking standards.\n- Cash on Delivery orders: Refund credited directly to your bank account or store wallet.",
                'is_active' => true,
            ],
            [
                'title' => 'Shipping & Delivery Policy',
                'slug' => 'shipping-policy',
                'meta_title' => 'Shipping & Delivery Guidelines - ALLZONE',
                'meta_description' => 'Details on express quick commerce delivery, standard courier delivery, and shipping fees.',
                'content' => "ALLZONE operates a hybrid fulfillment model ensuring lightning-fast delivery across Indian cities.\n\n1. Quick Commerce Delivery (10-30 Mins):\n- Sourced directly from local neighborhood shops and dark store hubs within an 8 km radius.\n- Real-time GPS tracking of your delivery rider from store pickup to your doorstep.\n\n2. Standard Marketplace Delivery (1-3 Days):\n- Dispatched from regional warehouses or brand headquarters via our ALLZONE Cargo logistics network.\n- Comprehensive SMS and WhatsApp updates at every stage of transit.\n\n3. Shipping Charges:\n- Free delivery on orders exceeding the threshold (currently ₹499).\n- Standard nominal delivery fee of ₹40 applies on orders below the threshold.\n- No hidden charges or packaging surcharges.",
                'is_active' => true,
            ],
            [
                'title' => 'Help & Customer Support Desk',
                'slug' => 'help-support',
                'meta_title' => 'Customer Support & Help Center - ALLZONE',
                'meta_description' => 'Get in touch with ALLZONE support for order queries, returns, and merchant assistance.',
                'content' => "Need help with an order or have questions about ALLZONE?\n\nOur customer care team is available 24/7 to assist you.\n\nContact Channels:\n- Toll-Free Hotline: 1800-ALLZONE\n- Email Support: support@allzone.in\n- Merchant Queries: sellers@allzone.in\n- Rider Inquiries: riders@allzone.in\n\nFrequently Asked Questions:\nQ: How do I track my active order?\nA: Go to 'My Orders' in your account menu or click the live tracking link sent via SMS.\n\nQ: Can I change my delivery address after placing an order?\nA: If your order has not been dispatched, you can update the address from your order details page or by contacting customer support.\n\nQ: What payment methods are supported?\nA: We accept UPI (Google Pay, PhonePe, Paytm), Visa/Mastercard/RuPay credit & debit cards, NetBanking, and Cash on Delivery (COD).",
                'is_active' => true,
            ],
            [
                'title' => 'Security & Trust Center',
                'slug' => 'security',
                'meta_title' => 'Security, Fraud Prevention & Trust - ALLZONE',
                'meta_description' => 'How ALLZONE protects your data, verifies sellers, and secures financial transactions.',
                'content' => "At ALLZONE, security and customer trust form the bedrock of our retail experience.\n\n1. Payment Security:\n- End-to-end 256-bit SSL encryption across all web and mobile endpoints.\n- PCI-DSS Level 1 compliant payment gateway integrations.\n- Mandatory Two-Factor Authentication (2FA) and OTP verification for all financial transactions.\n\n2. Seller Verification:\n- Every merchant on the ALLZONE network undergoes rigorous GSTIN, PAN, and bank penny-drop verification before listing items.\n- Random catalog quality audits ensure that counterfeit or substandard products are strictly banned.\n\n3. Delivery Security:\n- Secure OTP-based delivery handshakes ensure your package is handed only to you.\n- Tamper-evident packaging on all marketplace shipments.",
                'is_active' => true,
            ],
            [
                'title' => 'Contact Us',
                'slug' => 'contact-us',
                'meta_title' => 'Contact Us - ALLZONE',
                'meta_description' => 'Official contact details and corporate office address of ALLZONE.',
                'content' => "Get in touch with ALLZONE.\n\nCorporate Office:\nALLZONE\nIndia\n\nSupport Email: support@allzone.in\nPress & Media: press@allzone.in\nPartnerships: business@allzone.in\nToll-Free Customer Hotline: 1800-ALLZONE",
                'is_active' => true,
            ],
        ];

        foreach ($pages as $pageData) {
            CmsPage::updateOrCreate(
                ['slug' => $pageData['slug']],
                $pageData
            );
        }
    }
}
