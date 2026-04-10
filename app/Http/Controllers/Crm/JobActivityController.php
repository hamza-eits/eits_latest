<?php

namespace App\Http\Controllers\Crm;

use Illuminate\Http\Request;
use App\Models\Crm\JobActivity;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class JobActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        try {
            if ($request->ajax()) {

                $data = JobActivity::where('job_id', $request->job_id)->with('createdBy')->get();

                return Datatables::of($data)
                    ->addIndexColumn()

                    ->addColumn('created_by', fn($row) => $row->createdBy->name)

                    ->editColumn('date_time', function ($row) {
                        return date('Y-m-d H:i', strtotime($row->date_time));
                    })

                    ->addColumn('attachments', function ($row) {
                        if (empty($row->media)) return '-';

                        $html = '<div class="activity-attachments">';

                        // Images
                        foreach ($row->media['images'] ?? [] as $index => $image) {
                            $html .= '
                            <div class="position-relative d-inline-block me-1 mb-1">
                                <a href="' . asset('storage/' . $image) . '" target="_blank">
                                    <img src="' . asset('storage/' . $image) . '" class="activity-thumb">
                                </a>
                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 delete-attachment"
                                    data-activity-id="' . $row->id . '" 
                                    data-type="images"
                                    data-index="' . $index . '"
                                    title="Delete">
                                    &times;
                                </button>
                            </div>';
                        }

                        // Videos
                        foreach ($row->media['videos'] ?? [] as $index => $video) {
                            $html .= '
                            <div class="position-relative d-inline-block me-1 mb-1">
                                <a href="' . asset('storage/' . $video) . '" target="_blank">
                                    <i class="bx bx-video activity-video-icon"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 delete-attachment"
                                    data-activity-id="' . $row->id . '" 
                                    data-type="videos"
                                    data-index="' . $index . '"
                                    title="Delete">
                                    &times;
                                </button>
                            </div>';
                        }

                        $html .= '</div>';
                        return $html;
                    })


                    ->addColumn('action', function ($row) {
                        $btn = '
                            <a href="javascript:void(0)" onclick="removeActivity(' . $row->id . ')" class="">
                                <i class="bx bx-trash font-size-16 text-danger me-1 "></i>
                            </a>

                            <a href="javascript:void(0)" 
                                data-activity-id="' . $row->id . '" 
                                data-created-by="' . $row->created_by . '" 
                                data-date-time="' . date('Y-m-d H:i', strtotime($row->date_time)) . '" 
                                data-remarks="' .  e($row->remarks) . '" 
                                class="edit-job-activity">
                                <i class="bx bx-pencil font-size-16 text-secondary me-1 "></i>
                            </a>';
                        return $btn;
                    })
                    ->rawColumns(['action', 'attachments']) // Mark these columns as raw HTML
                    ->make(true);
            }
        } catch (\Exception $e) {

            return back()->with('flash-danger', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // Start a transaction
        DB::beginTransaction();

        try {

            // Validate the request data
            $validator = Validator::make($request->all(), [
                'job_id' => 'required',
                'created_by' => 'required',
                'date_time' => 'required',
                'remarks' => 'nullable',
                'activity_id' => 'nullable|exists:job_activities,id', // if updating
                'attachments.*' => 'mimes:jpg,jpeg,png,webp,mp4,mov,avi|max:51200',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ]);
            }
            $data = $validator->validated();

            if (empty($data['activity_id'])) {
                // Add a new activity
                $message = $this->addActivity($data);
            } else {
                // Update the activity
                $message = $this->updateActivity($data);
            }


            DB::commit(); // Commit the transaction

            // Return a JSON response with a success message
            return response()->json([
                'success' => true,
                'message' => $message,
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack(); // Rollback the transaction if there's an error

            // Return a JSON response with an error message
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function addActivity($data)
    {
        unset($data['activity_id']);

        $media = [
            'images' => [],
            'videos' => [],
        ];

        if (request()->hasFile('attachments')) {
            foreach (request()->file('attachments') as $file) {

                if (str_starts_with($file->getMimeType(), 'image')) {
                    $media['images'][] = $file->store('job_activities/images', 'public');
                }

                if (str_starts_with($file->getMimeType(), 'video')) {
                    $media['videos'][] = $file->store('job_activities/videos', 'public');
                }
            }
        }

        $data['media'] = $media;

        JobActivity::create($data);

        return 'Activity added successfully.';
    }

    private function updateActivity($data)
    {
        $activity = JobActivity::find($data['activity_id']);
        unset($data['activity_id']);

        $media = $activity->media ?? ['images' => [], 'videos' => []];

        foreach (request()->file('attachments') as $file) {
            if (str_starts_with($file->getMimeType(), 'image')) {
                $media['images'][] = $file->store('job_activities/images', 'public');
            }
            if (str_starts_with($file->getMimeType(), 'video')) {
                $media['videos'][] = $file->store('job_activities/videos', 'public');
            }
        }

        $data['media'] = $media;

        $activity->update($data);

        return 'Activity updated successfully.';
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $jobActivity = JobActivity::find($id);
            $jobActivity->delete();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Activity Removed Successfully'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteAttachment(Request $request, $activityId)
    {
        $request->validate([
            'type' => 'required|in:images,videos',
            'index' => 'required|integer',
        ]);

        $activity = JobActivity::find($activityId);

        $media = $activity->media;

        if (!isset($media[$request->type][$request->index])) {
            return response()->json(['success' => false, 'message' => 'Attachment not found.']);
        }

        $filePath = $media[$request->type][$request->index];

        if (Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }

        array_splice($media[$request->type], $request->index, 1);

        // Save updated media back
        $activity->media = $media;
        $activity->save();

        return response()->json(['success' => true]);
    }
}
