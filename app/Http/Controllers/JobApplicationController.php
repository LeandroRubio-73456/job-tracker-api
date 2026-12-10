<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobApplicationRequest;
use App\Http\Requests\UpdateJobApplicationRequest;
use App\Http\Resources\JobApplicationResource;
use App\Models\JobApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class JobApplicationController extends Controller
{
    /**
     * Display a listing of the current user's job applications.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', JobApplication::class);

        $applications = $request->user()
            ->jobApplications()
            ->orderByDesc('applied_at')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return JobApplicationResource::collection($applications);
    }

    /**
     * Store a newly created job application.
     */
    public function store(StoreJobApplicationRequest $request): JsonResponse
    {
        $this->authorize('create', JobApplication::class);

        $application = $request->user()
            ->jobApplications()
            ->create($request->validated())
            ->refresh();

        return (new JobApplicationResource($application))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified job application.
     */
    public function show(JobApplication $jobApplication): JobApplicationResource
    {
        $this->authorize('view', $jobApplication);

        return new JobApplicationResource($jobApplication);
    }

    /**
     * Update the specified job application.
     */
    public function update(UpdateJobApplicationRequest $request, JobApplication $jobApplication): JobApplicationResource
    {
        $this->authorize('update', $jobApplication);

        $jobApplication->update($request->validated());

        return new JobApplicationResource($jobApplication->refresh());
    }

    /**
     * Remove the specified job application.
     */
    public function destroy(JobApplication $jobApplication): JsonResponse
    {
        $this->authorize('delete', $jobApplication);

        $jobApplication->delete();

        return response()->json([], Response::HTTP_NO_CONTENT);
    }
}
