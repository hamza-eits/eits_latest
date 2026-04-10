<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Job Members</h4>

        <form id="add-member-form">
            @csrf
            
            <div class="row">
                <div class="col-md-5">
                    <div class="mb-3">
                        <label class="form-label">Members</label>
                        <select name="member_id"  id="member_id" class="select2 form-control">                                                
                            <option value="">Choose...</option>
                            @foreach ($members as $member)
                                <option 
                                    value="{{$member->id}}">
                                    {{ $member->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>                                        
                </div>
                <div class="col-md-5">
                    <div class="mb-3">
                        <label class="form-label">Roles</label>
                        <select name="job_role_id"  id="job_role_id" class="select2 form-control">                                                
                            <option value="">Choose...</option>
                            @foreach ($jobRoles as $role)
                                <option 
                                    value="{{$role->id}}">
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>                                        
                 </div>
                 <div class="col-md-2">
                    <div class="my-4">
                       <button type="submit" id="submit-member-store" class="btn btn-primary btn-block btn-sm"><span class="fa fa-plus"></span>Add</button>
                    </div>                                        
                </div>
            </div>
        </form>
        
        <table id="members-table" class="table">
            <thead>
                <tr>
                    <th width="45%">Member</th>
                    <th width="45%">Role</th>
                    <th width="10%">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>


