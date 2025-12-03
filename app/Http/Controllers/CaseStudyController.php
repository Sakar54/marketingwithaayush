<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CaseStudyController extends Controller
{
    public function index(Request $request)
    {
        $query = CaseStudy::query();
        
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('client_name', 'like', '%' . $request->search . '%');
        }
        
        $caseStudies = $query->latest()->paginate(10)->appends($request->query());
        return view('admin.case-studies.index', compact('caseStudies'));
    }

    public function create()
    {
        return view('admin.case-studies.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'client_name' => 'required|max:255',
            'challenge' => 'required',
            'solution' => 'required',
            'results' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'technologies' => 'nullable|string',
            'project_url' => 'nullable|url',
            'completion_date' => 'nullable|date',
            'is_featured' => 'boolean'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);
        $data['is_featured'] = $request->has('is_featured');
        
        if ($request->technologies) {
            $data['technologies'] = array_map('trim', explode(',', $request->technologies));
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('case-studies', 'public');
        }

        CaseStudy::create($data);
        return redirect()->route('admin.case-studies.index')->with('success', 'Case Study created successfully!');
    }

    public function show(CaseStudy $caseStudy)
    {
        return view('admin.case-studies.show', compact('caseStudy'));
    }

    public function edit(CaseStudy $caseStudy)
    {
        return view('admin.case-studies.edit', compact('caseStudy'));
    }

    public function update(Request $request, CaseStudy $caseStudy)
    {
        $request->validate([
            'title' => 'required|max:255',
            'client_name' => 'required|max:255',
            'challenge' => 'required',
            'solution' => 'required',
            'results' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'technologies' => 'nullable|string',
            'project_url' => 'nullable|url',
            'completion_date' => 'nullable|date',
            'is_featured' => 'boolean'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);
        $data['is_featured'] = $request->has('is_featured');
        
        if ($request->technologies) {
            $data['technologies'] = array_map('trim', explode(',', $request->technologies));
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('case-studies', 'public');
        }

        $caseStudy->update($data);
        return redirect()->route('admin.case-studies.index')->with('success', 'Case Study updated successfully!');
    }

    public function destroy(CaseStudy $caseStudy)
    {
        $caseStudy->delete();
        return redirect()->route('admin.case-studies.index')->with('success', 'Case Study deleted successfully!');
    }
}
