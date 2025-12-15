<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Service;
use App\Models\CaseStudy;
use App\Services\RouteEncryption;
use Illuminate\Http\Request;

class MarketingController extends Controller
{
    public function index()
    {
        $featuredBlogs = Blog::where('is_published', true)->latest()->take(4)->get();
        $services = Service::where('is_active', true)->take(4)->get();
        $featuredCaseStudies = CaseStudy::where('is_featured', true)->take(3)->get();
        
        return view('home', compact('featuredBlogs', 'services', 'featuredCaseStudies'));
    }

    public function blogs()
    {
        $blogs = Blog::where('is_published', true)->latest()->paginate(6);
        return view('frontend.blogs.index', compact('blogs'));
    }

    public function blog($slug)
    {
        $blog = Blog::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $relatedBlogs = Blog::where('is_published', true)->where('id', '!=', $blog->id)->latest()->take(3)->get();
        return view('frontend.blogs.show', compact('blog', 'relatedBlogs'));
    }

    public function services()
    {
        $services = Service::where('is_active', true)->get();
        return view('frontend.services.index', compact('services'));
    }

    public function service($slug)
    {
        $service = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('frontend.services.show', compact('service'));
    }

    public function caseStudies()
    {
        $caseStudies = CaseStudy::latest()->paginate(6);
        return view('frontend.case-studies.index', compact('caseStudies'));
    }

    public function caseStudy($slug)
    {
        $caseStudy = CaseStudy::where('slug', $slug)->firstOrFail();
        $relatedCaseStudies = CaseStudy::where('id', '!=', $caseStudy->id)->latest()->take(3)->get();
        return view('frontend.case-studies.show', compact('caseStudy', 'relatedCaseStudies'));
    }

    public function contact()
    {
        return view('frontend.contact');
    }

    public function about()
    {
        return view('frontend.about');
    }

    public function blogByEncryptedId($encryptedId)
    {
        $blog = Blog::findByEncryptedId($encryptedId);
        if (!$blog || !$blog->is_published) {
            abort(404);
        }
        $relatedBlogs = Blog::where('is_published', true)->where('id', '!=', $blog->id)->latest()->take(3)->get();
        return view('frontend.blogs.show', compact('blog', 'relatedBlogs'));
    }

    public function serviceByEncryptedId($encryptedId)
    {
        $service = Service::findByEncryptedId($encryptedId);
        if (!$service || !$service->is_active) {
            abort(404);
        }
        return view('frontend.services.show', compact('service'));
    }

    public function caseStudyByEncryptedId($encryptedId)
    {
        $caseStudy = CaseStudy::findByEncryptedId($encryptedId);
        if (!$caseStudy) {
            abort(404);
        }
        $relatedCaseStudies = CaseStudy::where('id', '!=', $caseStudy->id)->latest()->take(3)->get();
        return view('frontend.case-studies.show', compact('caseStudy', 'relatedCaseStudies'));
    }
}