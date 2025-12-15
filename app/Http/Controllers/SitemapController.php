<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Service;
use App\Models\CaseStudy;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Homepage
        $sitemap .= $this->addUrl(url('/'), '1.0', 'daily');

        // Static pages
        $sitemap .= $this->addUrl(url('/about'), '0.8', 'monthly');
        $sitemap .= $this->addUrl(url('/services'), '0.9', 'weekly');
        $sitemap .= $this->addUrl(url('/blog'), '0.9', 'daily');
        $sitemap .= $this->addUrl(url('/case-studies'), '0.8', 'weekly');
        $sitemap .= $this->addUrl(url('/contact'), '0.7', 'monthly');

        // Services
        $services = Service::where('status', 'active')->get();
        foreach ($services as $service) {
            $sitemap .= $this->addUrl(url('/services/' . $service->slug), '0.8', 'weekly');
        }

        // Blog posts
        $blogs = Blog::where('status', 'published')->orderBy('updated_at', 'desc')->get();
        foreach ($blogs as $blog) {
            $sitemap .= $this->addUrl(url('/blog/' . $blog->slug), '0.7', 'monthly', $blog->updated_at->toISOString());
        }

        // Case studies
        $caseStudies = CaseStudy::where('status', 'published')->get();
        foreach ($caseStudies as $caseStudy) {
            $sitemap .= $this->addUrl(url('/case-studies/' . $caseStudy->slug), '0.7', 'monthly');
        }

        $sitemap .= '</urlset>';

        return response($sitemap, 200, ['Content-Type' => 'application/xml']);
    }

    private function addUrl($url, $priority = '0.5', $changefreq = 'monthly', $lastmod = null)
    {
        $xml = "  <url>\n";
        $xml .= "    <loc>{$url}</loc>\n";
        $xml .= "    <priority>{$priority}</priority>\n";
        $xml .= "    <changefreq>{$changefreq}</changefreq>\n";
        if ($lastmod) {
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
        }
        $xml .= "  </url>\n";
        return $xml;
    }
}