<?php
/**
 *
 * Milople Technologies Pvt. Ltd.
 *
 * Do not edit or add to this file if you wish to upgrade the module to newer
 * versions in the future. If you wish to customize the module for your
 * needs please contact us to https://www.milople.com/contact-us.html.
 *
 * @category    Ecommerce
 * @package     Milople_ProductTabs
 * @author      Milople Technologies
 * @link        https://www.milople.com/magento-2-product-tabs.html
 * @copyright   Copyright (c) Milople Technologies Pvt. Ltd.
 *
 */

namespace Milople\ProductTabs\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Milople\ProductTabs\Model\TemplateFactory;

class AddDefaultTemplates implements DataPatchInterface
{
    protected $milople_moduleDataSetup;
    protected $milople_templateFactory;

    /**
     * @param ModuleDataSetupInterface $milople_moduleDataSetup
     * @param TemplateFactory $milople_templateFactory
     */
    public function __construct(
        ModuleDataSetupInterface $milople_moduleDataSetup,
        TemplateFactory $milople_templateFactory
    ) {
        $this->milople_moduleDataSetup = $milople_moduleDataSetup;
        $this->milople_templateFactory = $milople_templateFactory;
    }

    public function apply()
    {
        $milople_templates = [
            [
                'name' => 'Premium Size Guide',
                'description' => 'A clean, professional size chart table with measurement tips.',
                'content' => '<div class="template-size-guide"><h3 style="border-bottom: 2px solid #333; padding-bottom: 5px; margin-bottom: 15px;">Size Guide</h3><table style="width: 100%; border-collapse: collapse; font-family: sans-serif;"><thead><tr style="background-color: #f8f8f8; text-align: left;"><th style="padding: 12px; border: 1px solid #eee;">Size</th><th style="padding: 12px; border: 1px solid #eee;">Bust (in)</th><th style="padding: 12px; border: 1px solid #eee;">Waist (in)</th><th style="padding: 12px; border: 1px solid #eee;">Hips (in)</th></tr></thead><tbody><tr><td style="padding: 12px; border: 1px solid #eee; font-weight: bold;">S</td><td style="padding: 12px; border: 1px solid #eee;">34-35</td><td style="padding: 12px; border: 1px solid #eee;">26-27</td><td style="padding: 12px; border: 1px solid #eee;">36-37</td></tr><tr style="background-color: #fafafa;"><td style="padding: 12px; border: 1px solid #eee; font-weight: bold;">M</td><td style="padding: 12px; border: 1px solid #eee;">36-37</td><td style="padding: 12px; border: 1px solid #eee;">28-29</td><td style="padding: 12px; border: 1px solid #eee;">38-39</td></tr><tr><td style="padding: 12px; border: 1px solid #eee; font-weight: bold;">L</td><td style="padding: 12px; border: 1px solid #eee;">38-40</td><td style="padding: 12px; border: 1px solid #eee;">30-32</td><td style="padding: 12px; border: 1px solid #eee;">40-42</td></tr></tbody></table><p style="font-size: 0.9em; color: #666; margin-top: 10px; font-style: italic;">* All measurements are in inches. If you are between sizes, we recommend sizing up.</p></div>',
            ],
            [
                'name' => 'Shipping & Returns Icons',
                'description' => 'Two-column layout with icons for fast shipping and easy returns.',
                'content' => '<div style="display: flex; flex-wrap: wrap; gap: 30px; padding: 25px; background: #f9f9f9; border-radius: 8px;"><div style="flex: 1; min-width: 250px;"><h4 style="display: flex; align-items: center; gap: 10px; color: #222; margin-top: 0;"><span style="font-size: 24px;"></span> Fast & Secure Shipping</h4><p style="color: #666; line-height: 1.6; margin-bottom: 0;">Your order is our priority. We process all orders within <strong>24 business hours</strong>. Delivery takes 3-5 business days across the globe.</p></div><div style="flex: 1; min-width: 250px;"><h4 style="display: flex; align-items: center; gap: 10px; color: #222; margin-top: 0;"><span style="font-size: 24px;"></span> Hassle-Free Returns</h4><p style="color: #666; line-height: 1.6; margin-bottom: 0;">Shop with total peace of mind. If you\'re not 100% satisfied, return your item within <strong>30 days</strong> for a full refund or exchange. No questions asked.</p></div></div>',
            ],
            [
                'name' => 'Professional FAQ',
                'description' => 'A structured FAQ section with bold questions and clean spacing.',
                'content' => '<div class="professional-faq"><h3>Common Questions</h3><div style="margin-bottom: 20px; border-left: 4px solid #333; padding-left: 15px;"><h4 style="margin: 0 0 5px 0; color: #000;">Is this product sustainably made?</h4><p style="margin: 0; color: #555;">Yes, we use 100% eco-friendly materials and ethical manufacturing processes for every single item in our collection.</p></div><div style="margin-bottom: 20px; border-left: 4px solid #333; padding-left: 15px;"><h4 style="margin: 0 0 5px 0; color: #000;">What is the warranty period?</h4><p style="margin: 0; color: #555;">All our products are backed by a <strong>12-month manufacturer warranty</strong> covering any structural defects or craftsmanship issues.</p></div></div>',
            ],
            [
                'name' => 'Resource Downloads',
                'description' => 'A list of downloadable resources with stylized document links.',
                'content' => '<div style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 4px;"><h3>Installation & Guides</h3><ul style="list-style: none; padding: 0;"><li style="padding: 10px 0; border-bottom: 1px solid #eee;"><a href="#" style="color: #111; text-decoration: none; display: flex; align-items: center; gap: 10px;"><strong>User Manual</strong> (PDF, 2.4MB)</a></li><li style="padding: 10px 0; border-bottom: 1px solid #eee;"><a href="#" style="color: #111; text-decoration: none; display: flex; align-items: center; gap: 10px;"><strong>Installation Guide</strong> (PDF, 1.8MB)</a></li><li style="padding: 10px 0;"><a href="#" style="color: #111; text-decoration: none; display: flex; align-items: center; gap: 10px;"><strong>Warranty Terms</strong> (PDF, 0.5MB)</a></li></ul></div>',
            ],
            [
                'name' => 'Trust Badges Banner',
                'description' => 'A centered badge-style layout to build customer trust.',
                'content' => '<div style="text-align: center; border: 2px dashed #999; padding: 25px; border-radius: 12px; background: #fff;"><h4 style="margin-top: 0; text-transform: uppercase; color: #888; letter-spacing: 2px; font-size: 12px;">Shop with Confidence</h4><div style="display: flex; justify-content: center; gap: 30px; align-items: center; font-family: sans-serif; font-weight: bold; color: #333;"><div style="display: flex; flex-direction: column; align-items: center;"><span></span><span style="font-size: 14px;">Secure Checkout</span></div><div style="display: flex; flex-direction: column; align-items: center;"><span></span><span style="font-size: 14px;">5-Star Rated</span></div><div style="display: flex; flex-direction: column; align-items: center;"><span></span><span style="font-size: 14px;">Organic Certified</span></div></div></div>',
            ],
            [
                'name' => 'Material & Care Info',
                'description' => 'Material details and care instructions with bullet points.',
                'content' => '<div style="padding: 20px; background: #fafafa; border: 1px solid #eaeaea;"><h3>Fabric & Care</h3><div style="margin-bottom: 15px;"><strong>Material:</strong> 100% Premium Organic Cotton. Breathable, durable, and soft on the skin.</div><ul style="padding-left: 20px; line-height: 1.8; color: #444;"><li>Machine wash cold with like colors</li><li>Do not use bleach or harsh detergents</li><li>Tumble dry low or hang dry for longevity</li><li>Iron on medium heat if needed</li></ul></div>',
            ],
            [
                'name' => 'Interactive Contact Box',
                'description' => 'A call-to-action box for customer inquiries.',
                'content' => '<div style="background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); padding: 30px; border-radius: 8px; text-align: center; border: 1px solid #d1d1d1;"><h3>Still have questions?</h3><p style="color: #666; max-width: 400px; margin: 10px auto 20px;">Our dedicated support team is here to help you with any product queries you might have.</p><a href="/contact" style="background: #222; color: #fff; padding: 12px 30px; text-decoration: none; display: inline-block; border-radius: 50px; font-weight: bold; transition: opacity 0.3s;">Message Our Experts</a></div>',
            ]
        ];

        foreach ($milople_templates as $milople_data) {
            $milople_model = $this->milople_templateFactory->create();
            $milople_model->setData($milople_data);
            $milople_model->milople_save();
        }

        return $this;
    }

    public static function getDependencies()
    {
        return [];
    }
    public function getAliases()
    {
        return [];
    }
}