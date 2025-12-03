<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Service;
use App\Models\CaseStudy;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run()
    {
        // Create sample blogs
        Blog::create([
            'title' => 'The Ultimate Social Media Strategy Guide for 2024',
            'slug' => 'ultimate-social-media-strategy-guide-2024',
            'excerpt' => 'Discover proven strategies to build authentic connections, increase engagement, and drive conversions across all major social platforms.',
            'content' => '<p>Social media marketing has evolved significantly in 2024. This comprehensive guide covers the latest strategies, tools, and techniques to help your brand succeed in the digital landscape.</p><p>From content creation to community management, learn how to build a strong social media presence that drives real business results.</p>',
            'is_published' => true,
        ]);

        Blog::create([
            'title' => 'Lead Generation Mastery: Converting Visitors into Customers',
            'slug' => 'lead-generation-mastery-converting-visitors-customers',
            'excerpt' => 'Master the art of lead generation with data-driven techniques that actually work.',
            'content' => '<p>Lead generation is the lifeblood of any successful business. In this detailed guide, we explore proven methods to attract, engage, and convert your target audience.</p><p>Learn about landing page optimization, email marketing automation, and advanced targeting techniques.</p>',
            'is_published' => true,
        ]);

        // Create sample services
        Service::create([
            'title' => 'Social Media Marketing',
            'slug' => 'social-media-marketing',
            'description' => 'I create platform-specific strategies that strengthen your brand presence, improve engagement, and drive consistent growth.',
            'content' => '<p>Comprehensive social media marketing services including strategy development, content creation, community management, and performance analytics.</p>',
            'icon' => 'fab fa-facebook',
            'price' => 999.00,
            'is_active' => true,
        ]);

        Service::create([
            'title' => 'Content Creation & Creative Direction',
            'slug' => 'content-creation-creative-direction',
            'description' => 'I develop impactful content for videos, graphics, and copy that aligns with your brand voice and marketing goals.',
            'content' => '<p>Full-service content creation including video production, graphic design, copywriting, and brand storytelling.</p>',
            'icon' => 'fas fa-pen-fancy',
            'price' => 1499.00,
            'is_active' => true,
        ]);

        // Create sample case studies
        CaseStudy::create([
            'title' => 'E-commerce Growth Strategy for Fashion Brand',
            'slug' => 'ecommerce-growth-strategy-fashion-brand',
            'client_name' => 'StyleHub Fashion',
            'challenge' => '<p>StyleHub Fashion was struggling with low online visibility and poor conversion rates. Their social media presence was inconsistent and they had difficulty reaching their target demographic.</p>',
            'solution' => '<p>We implemented a comprehensive digital marketing strategy including social media optimization, influencer partnerships, and targeted advertising campaigns. We also redesigned their content strategy to better align with their brand voice.</p>',
            'results' => '<p>Within 6 months, StyleHub Fashion saw a 300% increase in online sales, 150% growth in social media followers, and a 45% improvement in conversion rates.</p>',
            'technologies' => ['Facebook Ads', 'Instagram Marketing', 'Google Analytics', 'Shopify'],
            'completion_date' => now()->subMonths(3),
            'is_featured' => true,
        ]);

        CaseStudy::create([
            'title' => 'Local Restaurant Digital Transformation',
            'slug' => 'local-restaurant-digital-transformation',
            'client_name' => 'Bella Vista Restaurant',
            'challenge' => '<p>A local restaurant needed to pivot to online ordering and delivery during challenging times while maintaining customer relationships.</p>',
            'solution' => '<p>We developed a complete digital presence including website redesign, online ordering system, social media strategy, and local SEO optimization.</p>',
            'results' => '<p>The restaurant increased online orders by 400% and maintained 80% of pre-pandemic revenue through digital channels.</p>',
            'technologies' => ['WordPress', 'WooCommerce', 'Local SEO', 'Social Media'],
            'completion_date' => now()->subMonths(6),
            'is_featured' => true,
        ]);
    }
}