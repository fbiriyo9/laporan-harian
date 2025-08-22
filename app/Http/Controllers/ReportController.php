<?php
namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Activity;
use App\Models\ActivityPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'position_id' => 'required|exists:positions,id',
            'employee_id' => 'required|exists:employees,id',
            'activities' => 'required|array|min:1',
            'activities.*.date' => 'required|date',
            'activities.*.description' => 'required|string|max:1000',
            'activities.*.photos.*' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        try {
            DB::beginTransaction();

            // Create report
            $report = Report::create([
                'location_id' => $request->location_id,
                'position_id' => $request->position_id,
                'employee_id' => $request->employee_id,
                'report_date' => now()->toDateString(),
                'status' => 'submitted',
            ]);

            // Create activities
            foreach ($request->activities as $index => $activityData) {
                $activity = Activity::create([
                    'report_id' => $report->id,
                    'activity_date' => $activityData['date'],
                    'description' => $activityData['description'],
                    'order' => $index + 1,
                ]);

                // Handle photo uploads
                if (isset($activityData['photos'])) {
                    foreach ($activityData['photos'] as $progress => $photo) {
                        if ($photo && $photo->isValid()) {
                            $this->storeActivityPhoto($activity, $photo, $progress);
                        }
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Laporan berhasil disimpan!',
                'report_id' => $report->id
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function storeActivityPhoto($activity, $photo, $progress)
    {
        $filename = time() . '_' . $progress . '_' . $photo->getClientOriginalName();
        $path = 'activity-photos/' . $activity->id;
        
        // Resize and optimize image
        $image = Image::make($photo);
        $image->resize(800, 600, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });
        
        // Store image
        $fullPath = $path . '/' . $filename;
        Storage::put($fullPath, $image->encode('jpg', 85));

        // Save to database
        ActivityPhoto::create([
            'activity_id' => $activity->id,
            'filename' => $filename,
            'original_name' => $photo->getClientOriginalName(),
            'progress' => $progress,
            'path' => $fullPath,
            'size' => $photo->getSize(),
        ]);
    }

    public function show(Report $report)
    {
        $report->load(['location', 'position', 'employee', 'activities.photos']);
        return view('reports.show', compact('report'));
    }
}