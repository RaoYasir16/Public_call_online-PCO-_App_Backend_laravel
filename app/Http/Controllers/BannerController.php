<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\DataTables\BannerDataTable;
use Stripe\ApiResponse;

class BannerController extends Controller
{
    public function index(BannerDataTable $dataTable)
    {
        return $dataTable->render('admin.banner.index');
    }

    public function create()
    {
        if (request()->ajax()) {
            return $this->returnJsonResponse(data: ['data' => [
                'html' => view('admin.banner.form')
                    ->with('title', 'Create New')
                    ->with('actionRoute', route('admin.banners.store'))
                    ->with('actionMethod', 'POST')
                    ->render(),
            ]]);
        }
        abort(404);
    }

    public function store(Request $request)
    {
        if ($request->ajax()) {
    
            // Set default values before validation
            $request->merge([
                'is_internal' => $request->is_internal ?? false,
                'status' => $request->status ?? false,
            ]);
    
            $validate = Validator::make($request->all(), [
                'url' => 'required|url',
                'is_internal' => 'boolean',
                'profile_picture' => 'required|mimes:jpeg,jpg,png,gif,svg,webp|max:3072',
                'status' => 'boolean',   // ❗ default rule removed
            ]);
    
            if ($validate->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validate->errors(),
                ], 422);
            }
    
            $data = new Banner();
            $data->url = $request->url;
            $data->is_internal = $request->is_internal;
            $data->status = $request->status;
    
            if ($request->hasFile('profile_picture')) {
                $data->image = Storage::disk('public')
                    ->put(Banner::BANNER_IMAGE_STORE, $request->file('profile_picture'));
            }
    
            $data->save();
    
            return response()->json([
                'success' => true,
                'message' => 'Banner created successfully'
            ]);
        }
    
        abort(404);
    }
    

    /**
     * Show edit form in modal
     */
    public function edit($id)
    {
        if (request()->ajax()) {
            $item = Banner::findOrFail($id);

            $html = view('admin.banner.form')
                ->with('title', 'Edit Banner')
                ->with('item', $item)
                ->with('actionRoute', route('admin.banners.update', $item->id))
                ->with('actionMethod', 'PATCH')
                ->render();

            return response()->json(['success' => true, 'data' => ['html' => $html]]);
        }
        abort(404);
    }

    /**
     * Update banner
     */

    public function update(Request $request, $id)
    {
        if (request()->ajax()) {
            $banner = Banner::findOrFail($id);

            $request->merge([
                'is_internal' => $request->is_internal ?? false,
                'status' => $request->status ?? false,
            ]);

            $validate = Validator::make($request->all(), [
                'url' => 'required|url',
                'is_internal' => 'boolean',
                'profile_picture' => 'nullable|mimes:jpeg,jpg,png,gif,svg,webp|max:3072',
                'status' => 'boolean',
            ]);

            if ($validate->fails()) {
                return response()->json(['success' => false, 'errors' => $validate->errors()], 422);
            }

            $banner->url = $request->url;
            $banner->is_internal = $request->is_internal;
            $banner->status = $request->status;

            // ✅ Correctly delete old image using raw path, not accessor
            if ($request->hasFile('profile_picture')) {
                $oldImagePath = $banner->getRawImagePath(); // 👈 get real stored path

                if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                    Storage::disk('public')->delete($oldImagePath);
                }

                $banner->image = Storage::disk('public')->put(
                    Banner::BANNER_IMAGE_STORE,
                    $request->file('profile_picture')
                );
            }

            $banner->save();

            return response()->json(['success' => true, 'message' => 'Banner updated successfully']);
        }

        abort(404);
    }

    /**
     * Delete banner
     */
    // public function destroy($id)
    // {
    //     if (request()->ajax()) {
    //         $banner = Banner::findOrFail($id);

    //         if ($banner->image && Storage::disk('public')->exists($banner->image)) {
    //             Storage::disk('public')->delete($banner->image);
    //         }

    //         $banner->delete();

    //         return response()->json(['success' => true, 'message' => 'Banner deleted successfully']);
    //     }
    //     abort(404);
    // }

    public function destroy($id)
    {
        if (request()->ajax()) {
            $banner = Banner::findOrFail($id);

            $rawPath = $banner->getRawImagePath(); // ✅ original stored path

            if ($rawPath && Storage::disk('public')->exists($rawPath)) {
                Storage::disk('public')->delete($rawPath);
            }

            $banner->delete();

            return response()->json(['success' => true, 'message' => 'Banner deleted successfully']);
        }

        abort(404);
    }


    public function userBanner()
    {
        $data = Banner::where('status', Banner::ACTIVE)->orderBy('created_at', 'desc')->get();
        return response()->json(['success' => true, 'message' => 'All Banners', 'data' => $data, 'status' => 200]);
    }
}
