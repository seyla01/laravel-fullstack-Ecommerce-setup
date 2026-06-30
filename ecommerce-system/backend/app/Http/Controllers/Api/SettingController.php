<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $query = Setting::query();
        
        if ($request->has('group')) {
            $query->byGroup($request->group);
        }
        
        if ($request->has('key')) {
            $query->byKey($request->key);
        }
        
        $settings = $query->get();
        return response()->json($settings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'key' => 'required|string|unique:settings,key',
            'value' => 'nullable',
            'type' => 'required|in:text,number,boolean,json,image',
            'group' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $setting = Setting::create($validated);
        
        return response()->json([
            'message' => 'Setting created successfully',
            'setting' => $setting
        ], 201);
    }

    public function show(string $id)
    {
        $setting = Setting::find($id);

        if (!$setting) {
            return response()->json([
                'message' => 'Setting not found'
            ], 404);
        }

        return response()->json($setting);
    }

    public function update(Request $request, string $id)
    {
        $setting = Setting::find($id);

        if (!$setting) {
            return response()->json([
                'message' => 'Setting not found'
            ], 404);
        }

        $validated = $request->validate([
            'key' => 'sometimes|required|string|unique:settings,key,'.$id,
            'value' => 'nullable',
            'type' => 'sometimes|required|in:text,number,boolean,json,image',
            'group' => 'sometimes|required|string',
            'description' => 'nullable|string',
        ]);

        $setting->update($validated);
        
        return response()->json([
            'message' => 'Setting updated successfully',
            'setting' => $setting
        ]);
    }

    public function destroy(string $id)
    {
        $setting = Setting::find($id);

        if (!$setting) {
            return response()->json([
                'message' => 'Setting not found'
            ], 404);
        }

        $setting->delete();
        
        return response()->json([
            'message' => 'Setting deleted successfully'
        ]);
    }

    public function getByGroup(Request $request, string $group)
    {
        $settings = Setting::byGroup($group)->get();
        return response()->json($settings);
    }
}
