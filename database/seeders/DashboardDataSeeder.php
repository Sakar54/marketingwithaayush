<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;
use App\Models\Blog;
use App\Models\Service;
use Carbon\Carbon;

class DashboardDataSeeder extends Seeder
{
    public function run()
    {
        // Create sample contacts
        $contacts = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'mobile' => '+1234567890',
                'message' => 'I am interested in your web development services. Could you please provide more information about your pricing and timeline?',
                'is_read' => false,
                'created_at' => Carbon::now()->subDays(1),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'mobile' => '+1987654321',
                'message' => 'Hello, I would like to discuss a potential project for my startup. We need a complete digital marketing solution.',
                'is_read' => true,
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'name' => 'Mike Johnson',
                'email' => 'mike@example.com',
                'message' => 'Can you help us with SEO optimization for our existing website? We are looking for long-term partnership.',
                'is_read' => false,
                'created_at' => Carbon::now()->subDays(3),
            ],
            [
                'name' => 'Sarah Wilson',
                'email' => 'sarah@example.com',
                'mobile' => '+1122334455',
                'message' => 'I need a custom e-commerce solution for my online store. Please contact me to discuss the requirements.',
                'is_read' => true,
                'created_at' => Carbon::now()->subDays(5),
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }

        // Create sample blogs
        $blogs = [
            [
                'title' => '10 Essential Web Development Trends for 2024',
                'slug' => '10-essential-web-development-trends-2024',
                'excerpt' => 'Discover the latest trends shaping the future of web development in 2024.',
                'content' => 'Web development is constantly evolving, and staying up-to-date with the latest trends is crucial for developers and businesses alike...',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(1),
            ],
            [
                'title' => 'The Complete Guide to Digital Marketing Strategy',
                'slug' => 'complete-guide-digital-marketing-strategy',
                'excerpt' => 'Learn how to create an effective digital marketing strategy that drives results.',
                'content' => 'Digital marketing has become an essential component of any successful business strategy...',
                'is_published' => true,
                'created_at' => Carbon::now()->subDays(3),
            ],
            [
                'title' => 'SEO Best Practices for Modern Websites',
                'slug' => 'seo-best-practices-modern-websites',
                'excerpt' => 'Master the art of SEO with these proven strategies and techniques.',
                'content' => 'Search Engine Optimization (SEO) remains one of the most effective ways to drive organic traffic...',
                'is_published' => false,
                'created_at' => Carbon::now()->subDays(4),
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::create($blog);
        }

        // Create sample services
        $services = [
            [
                'title' => 'Web Development',
                'slug' => 'web-development',
                'description' => 'Custom web development solutions for your business',
                'content' => 'We create modern, responsive websites that drive results...',
                'price' => 2999.00,
                'is_active' => true,
                'created_at' => Carbon::now()->subWeek(),
            ],
            [
                'title' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'description' => 'Comprehensive digital marketing strategies',
                'content' => 'Our digital marketing services help you reach your target audience...',
                'price' => 1999.00,
                'is_active' => true,
                'created_at' => Carbon::now()->subWeek(),
            ],
            [
                'title' => 'SEO Optimization',
                'slug' => 'seo-optimization',
                'description' => 'Improve your search engine rankings',
                'content' => 'Our SEO experts will help you rank higher in search results...',
                'price' => 1499.00,
                'is_active' => true,
                'created_at' => Carbon::now()->subWeek(),
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}