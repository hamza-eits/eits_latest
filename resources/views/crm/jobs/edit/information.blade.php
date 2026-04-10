<form id="edit-job-form" >
    @csrf
    @method('PUT')
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">

                <div class="card-body">
                    <h4 class="card-title mb-4">Job </h4>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Business Name</label>
                            <input type="text" class="form-control" value="{{ $job->customer->business_name }}" readonly>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Contact Person</label>
                            <input type="text" class="form-control" value="{{ $job->customer->contact_person }}" readonly>
                        </div>
                       
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mobile No</label>
                            <input type="text" class="form-control" value="{{ $job->customer->mobile }}" readonly>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Project Name</label>
                                <div class="input-group">
                                    <div class="input-group-text"><span class="bx bxs-receipt" ></span> </div>
                                    <input type="text" class="form-control" name="name" value="{{ $job->name }}">
                                </div> 
                            </div> 
                        </div>
                       
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Job Number</label>
                                <div class="input-group">
                                    <div class="input-group-text"><span class="bx bxs-receipt" ></span> </div>
                                    <input type="text" class="form-control" value="{{ $job->job_no }}" readonly>
                                </div> 
                            </div> 
                        </div>

                        <!-- Only admin can change the editor -->
                        @if(auth()->user()->hasRole('admin'))
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Editor</label>
                                <select name="editor_id" id="editor_id" class="select2 form-control">
                                    <option value="">Choose...</option>
                                    @foreach ($members as $member)
                                        <option 
                                            value="{{$member->id}}" @selected($member->id == $job->editor_id)>
                                            {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                        

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <div class="input-group">
                                    <textarea name="description" class="form-control" id="" cols="30" rows="10">{{ $job->description }}</textarea>
                                </div> 
                            </div> 
                        </div>
                       
                    </div>
                </div> 
            </div>
        </div>

        <div class="col-md-4">
            
            <div class="card">
                <div style="font-size: 20px !important" class="{{ $job->jobStatus->style_class }}">{{ $job->jobStatus->name  }}</div>
                <div class="card-body">

                    <h5 class="card-title mb-3">Status</h5>
                    
                    <div class="col-md-12">
                        <div class="mb-3">
                            <select name="job_status_id"  id="job_status_id" class="select2 form-control">                                                
                                <option value="">Choose...</option>
                                @foreach ($jobStatuses as $status)
                                    <option 
                                        @selected($job->job_status_id === $status->id)
                                        value="{{$status->id}}">
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div> 
                    </div>
                    
                </div>
                <!-- end card body -->
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Duaration</h5>
                    
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">Start Date</label>
                            <div class="input-group">
                                <div class="input-group-text"><span class="bx bxs-calendar" ></span> </div>
                                <input 
                                    type="date" 
                                    name="start_date" 
                                    class="form-control" 
                                    @if($job->end_date) max="{{ $job->end_date }}" @endif  
                                    value="{{ $job->start_date }}"
                                >
                            </div> 
                        </div> 
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">End Date</label>
                            <div class="input-group">
                                <div class="input-group-text"><span class="bx bx-calendar" ></span> </div>
                                <input 
                                    type="date" 
                                    name="end_date" 
                                    class="form-control" 
                                    min="{{ $job->start_date }}" 
                                    value="{{ $job->end_date }}"
                                >
                            </div> 
                        </div> 
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label class="form-label">No of Days</label>
                            <div class="input-group">
                                <div class="input-group-text"><span class="bx bx-calendar" ></span> </div>
                                <input 
                                    type="number" 
                                    class="form-control" 
                                    value="{{ $job->no_of_days }}" 
                                    @if($job->no_of_days == null) placeholder = "Please Select End Date" @endif 
                                    readonly
                                >
                            </div> 
                        </div> 
                    </div>
                </div>
                <!-- end card body -->
            </div>
        </div>
    </div>
    

    
  



    <div class="row  my-2">
        <div class="col-md-4">
             
        </div>
        <div class="col-md-8 text-end mb-4">
            <button type="submit" id="update-job-btn" class="btn btn-success w-md">Update</button>
            <a href="{{ route('job.index') }}"class="btn btn-secondary w-md ">Cancel</a>

        </div>
    </div>
</form>