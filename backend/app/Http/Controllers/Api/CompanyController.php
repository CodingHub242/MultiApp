<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::query();

        if ($request->category) {
            $query->whereJsonContains('categories', $request->category);
        }

        if ($request->city) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->verified) {
            $query->where('is_verified', true);
        }

        $companies = $query->orderByDesc('rating')->paginate(20);

        return response()->json($companies);
    }

    public function show($id)
    {
        $company = Company::findOrFail($id);
        return response()->json($company);
    }

    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2',
        ]);

        $companies = Company::where('name', 'like', '%' . $request->query . '%')
            ->orWhere('description', 'like', '%' . $request->query . '%')
            ->orWhere('services', 'like', '%' . $request->query . '%')
            ->orderByDesc('rating')
            ->paginate(20);

        return response()->json($companies);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categories' => 'required|array',
            'services' => 'nullable|array',
            'address' => 'required|string',
            'phone' => 'required|string',
            'email' => 'nullable|email',
            'website' => 'nullable|url',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'city' => 'nullable|string',
        ]);

        $company = Company::create($request->all());

        return response()->json([
            'company' => $company,
            'message' => 'Company listed successfully. Pending verification.',
        ], 201);
    }

    public function verify(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        $company->update(['is_verified' => $request->is_verified]);

        return response()->json([
            'company' => $company,
            'message' => $request->is_verified ? 'Company verified successfully' : 'Company verification revoked',
        ]);
    }
}
