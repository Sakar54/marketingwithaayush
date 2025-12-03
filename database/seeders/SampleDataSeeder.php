<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Blog;
use App\Models\Service;
use App\Models\CaseStudy;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    public function run()
    {
        // Create sample blogs
        $blogs = [
            [
                'title' => '10 Digital Marketing Strategies That Actually Work in 2024',
                'slug' => '10-digital-marketing-strategies-2024',
                'excerpt' => 'Discover the most effective digital marketing strategies that are driving real results for businesses in 2024.',
                'content' => '<p>Digital marketing continues to evolve rapidly, and staying ahead of the curve is crucial for business success. In this comprehensive guide, we\'ll explore the top 10 digital marketing strategies that are delivering exceptional results in 2024.</p><h2>1. AI-Powered Content Marketing</h2><p>Artificial intelligence is revolutionizing how we create and distribute content. From AI-generated blog posts to personalized email campaigns, businesses are leveraging AI to scale their content marketing efforts while maintaining quality and relevance.</p><h2>2. Video-First Social Media Strategy</h2><p>Video content continues to dominate social media platforms. Short-form videos on TikTok, Instagram Reels, and YouTube Shorts are driving unprecedented engagement rates and helping brands connect with younger audiences.</p>',
                'image' => 'https://via.placeholder.com/600x400/0066CC/FFFFFF?text=Digital+Marketing+2024',
                'is_published' => true,
            ],
            [
                'title' => 'The Complete Guide to SEO in 2024: What\'s Changed and What Hasn\'t',
                'slug' => 'complete-guide-seo-2024',
                'excerpt' => 'SEO best practices for 2024, including the latest algorithm updates and ranking factors you need to know.',
                'content' => '<p>Search Engine Optimization remains one of the most important aspects of digital marketing. However, the landscape has evolved significantly in recent years. This guide covers everything you need to know about SEO in 2024.</p><h2>Core Web Vitals Still Matter</h2><p>Google continues to prioritize user experience, and Core Web Vitals remain a crucial ranking factor. Ensure your website loads quickly, is visually stable, and responds promptly to user interactions.</p>',
                'image' => 'https://via.placeholder.com/600x400/FF6600/FFFFFF?text=SEO+Guide+2024',
                'is_published' => true,
            ],
            [
                'title' => 'Social Media Marketing Trends You Can\'t Ignore',
                'slug' => 'social-media-marketing-trends-2024',
                'excerpt' => 'Stay ahead of the competition with these emerging social media marketing trends that are shaping the industry.',
                'content' => '<p>Social media marketing is constantly evolving, with new platforms, features, and trends emerging regularly. Here are the key trends you need to watch in 2024.</p><h2>The Rise of Social Commerce</h2><p>Social platforms are becoming shopping destinations. Instagram Shopping, Facebook Marketplace, and TikTok Shop are making it easier than ever for businesses to sell directly through social media.</p>',
                'image' => 'https://via.placeholder.com/600x400/9933CC/FFFFFF?text=Social+Media+Trends',
                'is_published' => true,
            ]
        ];

        foreach ($blogs as $blogData) {
            Blog::create($blogData);
        }

        // Create sample services
        $services = [
            [
                'title' => 'SEO Optimization',
                'slug' => 'seo-optimization',
                'description' => 'Boost your website\'s visibility and organic traffic with our comprehensive SEO services.',
                'content' => '<p>Our SEO optimization service includes keyword research, on-page optimization, technical SEO, link building, and performance monitoring. We help businesses improve their search engine rankings and drive more qualified traffic to their websites.</p><h3>What\'s Included:</h3><ul><li>Comprehensive SEO audit</li><li>Keyword research and strategy</li><li>On-page optimization</li><li>Technical SEO improvements</li><li>Monthly reporting and analysis</li></ul>',
                'icon' => 'fas fa-search',
                'image' => 'https://via.placeholder.com/400x300/0066CC/FFFFFF?text=SEO+Service',
                'price' => 999.00,
                'is_active' => true,
            ],
            [
                'title' => 'Social Media Management',
                'slug' => 'social-media-management',
                'description' => 'Grow your brand presence across all major social media platforms with engaging content and strategic campaigns.',
                'content' => '<p>Our social media management service covers content creation, posting schedules, community management, and paid advertising across Facebook, Instagram, Twitter, LinkedIn, and TikTok.</p><h3>Platforms We Manage:</h3><ul><li>Facebook & Instagram</li><li>Twitter & LinkedIn</li><li>TikTok & YouTube</li><li>Pinterest & Snapchat</li></ul>',
                'icon' => 'fas fa-share-alt',
                'image' => 'https://via.placeholder.com/400x300/FF6600/FFFFFF?text=Social+Media',
                'price' => 799.00,
                'is_active' => true,
            ],
            [
                'title' => 'PPC Advertising',
                'slug' => 'ppc-advertising',
                'description' => 'Maximize your ROI with targeted pay-per-click advertising campaigns across Google, Facebook, and other platforms.',
                'content' => '<p>Our PPC advertising service includes campaign setup, keyword research, ad creation, bid management, and performance optimization to ensure maximum return on your advertising investment.</p>',
                'icon' => 'fas fa-bullhorn',
                'image' => 'https://via.placeholder.com/400x300/9933CC/FFFFFF?text=PPC+Advertising',
                'price' => 1299.00,
                'is_active' => true,
            ],
            [
                'title' => 'Content Marketing',
                'slug' => 'content-marketing',
                'description' => 'Engage your audience with high-quality, valuable content that drives traffic and conversions.',
                'content' => '<p>Our content marketing service includes blog writing, email newsletters, video content, infographics, and content strategy development to help you connect with your target audience.</p>',
                'icon' => 'fas fa-pen-fancy',
                'image' => 'https://via.placeholder.com/400x300/33CC99/FFFFFF?text=Content+Marketing',
                'price' => 899.00,
                'is_active' => true,
            ]
        ];

        foreach ($services as $serviceData) {
            Service::create($serviceData);
        }

        // Create sample case studies
        $caseStudies = [
            [
                'title' => 'E-commerce SEO Success: 300% Organic Traffic Increase',
                'slug' => 'ecommerce-seo-success-300-percent-increase',
                'client_name' => 'TechGadgets Pro',
                'challenge' => '<p>TechGadgets Pro was struggling with low organic visibility and poor search engine rankings. Their e-commerce website was receiving minimal organic traffic, and they were heavily dependent on paid advertising for sales.</p><p>Key challenges included:</p><ul><li>Poor website structure and navigation</li><li>Lack of optimized product descriptions</li><li>No content marketing strategy</li><li>Technical SEO issues</li></ul>',
                'solution' => '<p>We implemented a comprehensive SEO strategy that included:</p><h3>Technical SEO Improvements</h3><ul><li>Fixed site speed issues</li><li>Improved mobile responsiveness</li><li>Implemented structured data markup</li><li>Optimized URL structure</li></ul><h3>Content Strategy</h3><ul><li>Created detailed product descriptions</li><li>Developed a blog content calendar</li><li>Built category and landing pages</li><li>Implemented internal linking strategy</li></ul>',
                'results' => '<p>Within 6 months, TechGadgets Pro saw remarkable improvements:</p><ul><li><strong>300% increase</strong> in organic traffic</li><li><strong>250% boost</strong> in organic revenue</li><li><strong>150% improvement</strong> in average session duration</li><li><strong>40% reduction</strong> in bounce rate</li><li>Ranking on first page for 50+ target keywords</li></ul><p>The client was able to reduce their paid advertising spend by 60% while maintaining the same level of sales.</p>',
                'image' => 'https://via.placeholder.com/500x300/0066CC/FFFFFF?text=SEO+Success+Case+Study',
                'technologies' => ['SEO', 'Google Analytics', 'Search Console', 'Screaming Frog', 'Ahrefs'],
                'project_url' => 'https://techgadgetspro.com',
                'completion_date' => now()->subMonths(2),
                'is_featured' => true,
            ],
            [
                'title' => 'Social Media Campaign Drives 500% Engagement Growth',
                'slug' => 'social-media-campaign-500-percent-engagement',
                'client_name' => 'FitLife Wellness',
                'challenge' => '<p>FitLife Wellness had a minimal social media presence with low engagement rates and struggling to connect with their target audience of health-conscious individuals.</p>',
                'solution' => '<p>We developed a comprehensive social media strategy focusing on authentic content, community building, and strategic partnerships with fitness influencers.</p>',
                'results' => '<p>The campaign delivered outstanding results:</p><ul><li><strong>500% increase</strong> in social media engagement</li><li><strong>200% growth</strong> in followers across all platforms</li><li><strong>150% boost</strong> in website traffic from social media</li><li><strong>80% increase</strong> in online sales</li></ul>',
                'image' => 'https://via.placeholder.com/500x300/FF6600/FFFFFF?text=Social+Media+Campaign',
                'technologies' => ['Facebook Ads', 'Instagram', 'TikTok', 'Hootsuite', 'Canva'],
                'project_url' => 'https://fitlifewellness.com',
                'completion_date' => now()->subMonths(4),
                'is_featured' => true,
            ],
            [
                'title' => 'Local Business PPC Campaign Achieves 400% ROI',
                'slug' => 'local-business-ppc-400-percent-roi',
                'client_name' => 'Downtown Dental Care',
                'challenge' => '<p>Downtown Dental Care needed to increase patient bookings and compete with larger dental chains in their area.</p>',
                'solution' => '<p>We created targeted Google Ads campaigns focusing on local keywords and implemented conversion tracking to measure appointment bookings.</p>',
                'results' => '<p>The PPC campaign exceeded expectations:</p><ul><li><strong>400% ROI</strong> on ad spend</li><li><strong>60% increase</strong> in new patient appointments</li><li><strong>35% reduction</strong> in cost per acquisition</li></ul>',
                'image' => 'https://via.placeholder.com/500x300/9933CC/FFFFFF?text=PPC+Campaign+ROI',
                'technologies' => ['Google Ads', 'Google Analytics', 'CallRail', 'Unbounce'],
                'project_url' => null,
                'completion_date' => now()->subMonths(1),
                'is_featured' => false,
            ]
        ];

        foreach ($caseStudies as $caseStudyData) {
            CaseStudy::create($caseStudyData);
        }
    }
}