<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployerCompanyProfileController extends Controller
{
    /**
     * View the authenticated employer's company profile.
     */
    public function show(Request $request)
    {
        $user = $request->user();

        $company = $user->company;

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found. Please create your company profile.',
                'company' => null,
            ], 404);
        }

        return response()->json([
            'message' => 'Company profile retrieved successfully.',
            'company' => [
                'id' => $company->id,
                'company_name' => $company->name,
                'description' => $company->description,
                'website' => $company->website,
                'industry' => $company->industry,
                'company_size' => $company->company_size,
                'location' => $company->location,
                'phone' => $company->phone,
                'logo' => $company->logo,
            ],
        ], 200);
    }


/**
 * Create the authenticated employer's company profile.
 */
public function store(Request $request)
{
    $user = $request->user();

    // Prevent duplicate company profiles.
    if ($user->company) {
        return response()->json([
            'message' => 'Your company profile already exists. Please update it instead.',
        ], 409);
    }

    // Validate incoming company details.
    $validator = Validator::make($request->all(), [
        'company_name' => 'required|string|max:255',
        'description' => 'nullable|string|max:5000',
        'website' => 'nullable|url|max:255',
        'industry' => 'nullable|string|max:255',
        'company_size' => 'nullable|string|max:100',
        'location' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:20',
        'logo' => 'nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Please correct the validation errors.',
            'errors' => $validator->errors(),
        ], 422);
    }

    $data = $validator->validated();

    // Map the API field company_name to the database column name.
    $data['name'] = $data['company_name'];
    unset($data['company_name']);

    // Create the company through the authenticated user's relationship.
    $company = $user->company()->create($data);

    return response()->json([
        'message' => 'Company profile created successfully.',
        'company' => [
            'id' => $company->id,
            'company_name' => $company->name,
            'description' => $company->description,
            'website' => $company->website,
            'industry' => $company->industry,
            'company_size' => $company->company_size,
            'location' => $company->location,
            'phone' => $company->phone,
            'logo' => $company->logo,
        ],
    ], 201);
}


/**
 * Update the authenticated employer's company profile.
 */
public function update(Request $request)
{
    $user = $request->user();

    // Retrieve the authenticated user's company.
    $company = $user->company;

    if (!$company) {
        return response()->json([
            'message' => 'Company profile not found. Please create your company profile first.',
        ], 404);
    }

    // Validate only the fields provided in the request.
    $validator = Validator::make($request->all(), [
        'company_name' => 'sometimes|required|string|max:255',
        'description' => 'sometimes|nullable|string|max:5000',
        'website' => 'sometimes|nullable|url|max:255',
        'industry' => 'sometimes|nullable|string|max:255',
        'company_size' => 'sometimes|nullable|string|max:100',
        'location' => 'sometimes|nullable|string|max:255',
        'phone' => 'sometimes|nullable|string|max:20',
        'logo' => 'sometimes|nullable|string|max:255',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Please correct the validation errors.',
            'errors' => $validator->errors(),
        ], 422);
    }

    $data = $validator->validated();

    // Map API field to the existing database column.
    if (array_key_exists('company_name', $data)) {
        $data['name'] = $data['company_name'];
        unset($data['company_name']);
    }

    // Update only the supplied fields.
    $company->fill($data);
    $company->save();

    return response()->json([
        'message' => 'Company profile updated successfully.',
        'company' => [
            'id' => $company->id,
            'company_name' => $company->name,
            'description' => $company->description,
            'website' => $company->website,
            'industry' => $company->industry,
            'company_size' => $company->company_size,
            'location' => $company->location,
            'phone' => $company->phone,
            'logo' => $company->logo,
        ],
    ], 200);
}


}
