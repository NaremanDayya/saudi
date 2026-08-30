<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\CompaniesExport;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $companies = Company::withCount('employees')->get();
            
            return DataTables::of($companies)
                ->addColumn('logo_display', function ($company) {
                    if ($company->logo) {
                        return '<img src="' . Storage::url($company->logo) . '" alt="Logo" class="h-10 w-10 rounded-full object-cover">';
                    }
                    return '<div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center"><span class="text-gray-500 text-xs">No Logo</span></div>';
                })
                ->addColumn('action', function ($company) {
                    return '
                        <div class="flex space-x-2">
                            <a href="' . route('companies.edit', $company->id) . '" class="text-blue-600 hover:text-blue-900">Edit</a>
                            <form action="' . route('companies.destroy', $company->id) . '" method="POST" class="inline" onsubmit="return confirm(\'Are you sure?\')">
                                ' . csrf_field() . '
                                ' . method_field('DELETE') . '
                                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                            </form>
                        </div>
                    ';
                })
                ->rawColumns(['logo_display', 'action'])
                ->make(true);
        }

        return view('companies.index');
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Company::create($validated);

        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $company->update($validated);

        return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company)
    {
        if ($company->logo) {
            Storage::disk('public')->delete($company->logo);
        }
        
        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Company deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new CompaniesExport, 'companies.xlsx');
    }

    public function exportPdf()
    {
        $companies = Company::withCount('employees')->get();
        $pdf = PDF::loadView('companies.pdf', compact('companies'));
        return $pdf->download('companies.pdf');
    }
}
