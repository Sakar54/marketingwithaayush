<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Contact;
use App\Models\Service;
use App\Models\User;
use App\Models\ConversionEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get current month and year
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        // Basic counts
        $totalUsers = User::count();
        $totalBlogs = Blog::count();
        $totalServices = Service::count();
        $totalContacts = Contact::count();
        
        // Recent activity
        $recentContacts = Contact::latest()->take(5)->get();
        $recentBlogs = Blog::latest()->take(5)->get();
        
        // Monthly statistics
        $monthlyContacts = Contact::whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->count();
            
        $monthlyBlogs = Blog::whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->count();
        
        // Growth statistics (compared to last month)
        $lastMonth = Carbon::now()->subMonth();
        $lastMonthContacts = Contact::whereMonth('created_at', $lastMonth->month)
            ->whereYear('created_at', $lastMonth->year)
            ->count();
            
        $contactGrowth = $lastMonthContacts > 0 
            ? round((($monthlyContacts - $lastMonthContacts) / $lastMonthContacts) * 100, 1)
            : 0;
        
        // Chart data for last 7 days
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartData[] = [
                'date' => $date->format('M d'),
                'contacts' => Contact::whereDate('created_at', $date)->count(),
                'blogs' => Blog::whereDate('created_at', $date)->count(),
            ];
        }
        
        // Top performing content
        $publishedBlogs = Blog::where('is_published', true)->count();
        $activeServices = Service::where('is_active', true)->count();
        $unreadContacts = Contact::where('is_read', false)->count();
        
        return view('dashboard', compact(
            'totalUsers',
            'totalBlogs', 
            'totalServices',
            'totalContacts',
            'recentContacts',
            'recentBlogs',
            'monthlyContacts',
            'monthlyBlogs',
            'contactGrowth',
            'chartData',
            'publishedBlogs',
            'activeServices',
            'unreadContacts'
        ));
    }
}