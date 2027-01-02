<?php

namespace App\Http\Controllers;

use App\Models\ParentProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ParentProfileController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless($request->user()->role === 'parent', 403);

        $profile = $request->user()->parentProfile;
        $cities = DB::table('cities')->orderBy('name')->get();
        $townships = DB::table('townships')->orderBy('name')->get();

        return view('parent.profile_settings', compact('profile', 'cities', 'townships'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user->canApplyForRole('parent') && in_array($user->role, ['basic', 'teacher'], true),
            403,
            'Only verified basic or teacher accounts can apply for a parent profile.'
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'address' => ['required', 'string'],
            'region' => ['required', 'string', 'max:255', 'exists:cities,name'],
            'township' => [
                'required',
                'string',
                'max:255',
                Rule::exists('townships', 'name')->where(function ($query) use ($request) {
                    $cityId = DB::table('cities')->where('name', $request->input('region'))->value('id');

                    $query->where('city_id', $cityId);
                }),
            ],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'google_map_location' => ['nullable', 'url', 'max:255'],
            'terms_agreed' => ['accepted'],
        ]);

        $profile = $user->parentProfile()->firstOrNew(['user_id' => $user->id]);
        $profile->fill([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
            'region' => $validated['region'],
            'township' => $validated['township'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'google_map_location' => $this->resolveGoogleMapLocation($validated),
        ]);
        $profile->save();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->save();

        return redirect()->route('parent.profile.create')->with('success', 'Your parent application has been submitted successfully and is waiting for admin approval.');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->role === 'parent', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'address' => ['required', 'string'],
            'region' => ['required', 'string', 'max:255', 'exists:cities,name'],
            'township' => [
                'required',
                'string',
                'max:255',
                Rule::exists('townships', 'name')->where(function ($query) use ($request) {
                    $cityId = DB::table('cities')->where('name', $request->input('region'))->value('id');

                    $query->where('city_id', $cityId);
                }),
            ],
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'google_map_location' => ['nullable', 'url', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
            'password' => ['nullable', 'string', Password::defaults(), 'confirmed'],
        ]);

        $profile = $user->parentProfile ?? new ParentProfile(['user_id' => $user->id]);
        $profile->fill([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'address' => $validated['address'],
            'region' => $validated['region'],
            'township' => $validated['township'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'google_map_location' => $this->resolveGoogleMapLocation($validated),
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($profile->profile_photo) {
                Storage::disk('public')->delete($profile->profile_photo);
            }

            $profile->profile_photo = $request->file('profile_photo')->store('parent-profiles', 'public');
        }

        $profile->save();

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()->route('parent.dashboard')->with('success', 'Your parent profile has been updated successfully.');
    }

    /**
     * Keep the saved map URL aligned with the coordinates used by teacher requests.
     *
     * @param  array<string, mixed>  $validated
     */
    private function resolveGoogleMapLocation(array $validated): ?string
    {
        $latitude = $validated['latitude'] ?? null;
        $longitude = $validated['longitude'] ?? null;

        if ($latitude !== null && $longitude !== null) {
            return 'https://www.google.com/maps/search/?api=1&query='
                .rawurlencode((string) $latitude.','.(string) $longitude);
        }

        return $validated['google_map_location'] ?? null;
    }
}
