<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class FixServicesSeeder extends Seeder
{
    public function run()
    {
        // Update existing services with proper data
        $servicesData = [
            [
                'id' => 1,
                'title' => 'Digital Marketing Strategy',
                'slug' => 'digital-marketing-strategy',
                'description' => 'Comprehensive digital marketing strategies to grow your business online',
                'content' => '<p>Our digital marketing strategy service includes social media marketing, content marketing, email campaigns, and online advertising to help you reach your target audience effectively.</p><h3>What\'s Included:</h3><ul><li>Social media strategy and management</li><li>Content marketing plan</li><li>Email marketing campaigns</li><li>Online advertising setup</li><li>Performance tracking and reporting</li></ul>',
                'icon' => 'fas fa-bullhorn',
                'image' => 'https://via.placeholder.com/400x300/FF6600/FFFFFF?text=Digital+Marketing',
                'price' => 1299.00,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'title' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Custom web development solutions for your business',
                'content' => '<p>We create modern, responsive websites that drive results. Our web development service includes custom design, mobile optimization, and performance optimization.</p><h3>Technologies We Use:</h3><ul><li>HTML5, CSS3, JavaScript</li><li>React, Vue.js, Angular</li><li>PHP, Laravel, Node.js</li><li>WordPress, Shopify</li><li>Database design and optimization</li></ul>',
                'icon' => 'fas fa-code',
                'image' => 'https://via.placeholder.com/400x300/9933CC/FFFFFF?text=Web+Development',
                'price' => 2999.00,
                'is_active' => true,
            ],
            [
                'id' => 3,
                'title' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'description' => 'Comprehensive digital marketing strategies',
                'content' => '<p>Our digital marketing services help you reach your target audience through various online channels including social media, search engines, and email marketing.</p><h3>Services Include:</h3><ul><li>Social media marketing</li><li>Search engine marketing</li><li>Email marketing campaigns</li><li>Content marketing</li><li>Analytics and reporting</li></ul>',
                'icon' => 'fas fa-chart-line',
                'image' => 'https://via.placeholder.com/400x300/33CC99/FFFFFF?text=Digital+Marketing',
                'price' => 1999.00,
                'is_active' => true,
            ],
            [
                'id' => 4,
                'title' => 'SEO Optimization',
                'slug' => 'seo-optimization',
                'description' => 'Improve your search engine rankings and organic traffic',
                'content' => '<p>Our SEO optimization service includes keyword research, on-page optimization, technical SEO, link building, and performance monitoring to help you rank higher in search results.</p><h3>What\'s Included:</h3><ul><li>Comprehensive SEO audit</li><li>Keyword research and strategy</li><li>On-page optimization</li><li>Technical SEO improvements</li><li>Link building campaigns</li><li>Monthly reporting and analysis</li></ul>',
                'icon' => 'fas fa-search',
                'image' => 'https://via.placeholder.com/400x300/0066CC/FFFFFF?text=SEO+Service',
                'price' => 1499.00,
                'is_active' => true,
            ],
            [
                'id' => 5,
                'title' => 'Content Marketing',
                'slug' => 'content-marketing',
                'description' => 'Engage your audience with high-quality, valuable content',
                'content' => '<p>Our content marketing service includes blog writing, email newsletters, video content, infographics, and content strategy development to help you connect with your target audience.</p><h3>Content Types:</h3><ul><li>Blog posts and articles</li><li>Social media content</li><li>Email newsletters</li><li>Video content</li><li>Infographics and visual content</li><li>Content strategy and planning</li></ul>',
                'icon' => 'fas fa-pen-fancy',
                'image' => 'https://via.placeholder.com/400x300/FF9900/FFFFFF?text=Content+Marketing',
                'price' => 899.00,
                'is_active' => true,
            ]
        ];

        foreach ($servicesData as $serviceData) {
            Service::updateOrCreate(
                ['id' => $serviceData['id']],
                $serviceData
            );
        }
    }
}