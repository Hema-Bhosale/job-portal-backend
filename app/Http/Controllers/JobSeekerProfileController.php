<?php

namespace App\Http\Controllers;

use App\Models\JobSeekerProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JobSeekerProfileController extends Controller
{
    /**
     * View the authenticated job seeker's profile.
     */
    public function show(Request $request)
    {
        $user = $request->user();

        $profile = $user->jobSeekerProfile;

        if (!$profile) {
            return response()->json([
                'message' => 'Profile not found. Please create your profile.',
                'profile' => null,
            ], 404);
        }

        return response()->json([
            'message' => 'Profile retrieved successfully.',
            'profile' => $profile,
        ], 200);
    }

    /**
     * Create the authenticated job seeker's profile.
     */
    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->jobSeekerProfile) {
            return response()->json([
                'message' => 'Your profile already exists. Please update it instead.',
            ], 409);
        }

        $validator = Validator::make($request->all(), [
            'phone' => 'nullable|string|max:20',
            'headline' => 'nullable|string|max:191',
            'bio' => 'nullable|string|max:5000',
            'resume' => 'nullable|string|max:2048',
            'skills' => 'nullable|string|max:5000',
            'experience_years' => 'nullable|numeric|min:0|max:99.9',
            'education' => 'nullable|string|max:5000',
            'location' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please correct the validation errors.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $profile = $user->jobSeekerProfile()->create(
            $validator->validated()
        );

        return response()->json([
            'message' => 'Profile created successfully.',
            'profile' => $profile,
        ], 201);
    }

    /**
     * Update the authenticated job seeker's profile.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $profile = $user->jobSeekerProfile;

        if (!$profile) {
            return response()->json([
                'message' => 'Profile not found. Please create your profile first.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'phone' => 'sometimes|nullable|string|max:20',
            'headline' => 'sometimes|nullable|string|max:191',
            'bio' => 'sometimes|nullable|string|max:5000',
            'resume' => 'sometimes|nullable|string|max:2048',
            'skills' => 'sometimes|nullable|string|max:5000',
            'experience_years' => 'sometimes|nullable|numeric|min:0|max:99.9',
            'education' => 'sometimes|nullable|string|max:5000',
            'location' => 'sometimes|nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please correct the validation errors.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $profile->fill($validator->validated());
        $profile->save();

        return response()->json([
            'message' => 'Profile updated successfully.',
            'profile' => $profile,
        ], 200);
    }


}
