<style>
.activity-attachments {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.activity-thumb {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid #ddd;
}

.activity-video-icon {
    font-size: 26px;
    color: #0d6efd;
}
.activity-attachments {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.activity-thumb {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid #ddd;
}

.activity-video-icon {
    font-size: 40px;
    color: #0d6efd;
}

.position-relative { position: relative; }
.position-absolute { position: absolute; }
.top-0 { top: 0; }
.end-0 { right: 0; }
</style>

<div class="card">
  <div class="card-body">
    <h4 class="card-title mb-4">Job Activities</h4>

    <form id="add-activity-form" enctype="multipart/form-data">
      @csrf

      <input type="hidden" name="activity_id" id="activity_id">

      <div class="row">
        <div class="col-md-4">
          <div class="mb-3">
            <label class="form-label">Created By</label>
            <select name="created_by" id="activity_created_by" class="select2 form-control">
              <option value="">Choose...</option>
              @foreach ($members as $member)
                <option @selected(!auth()->user()->hasRole(['admin']) && $job->editor_id == $member->id) value="{{ $member->id }}">
                  {{ $member->name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-md-3">
          <div class="mb-3">
            <label class="form-label">Date Time</label>
            <input type="datetime-local" name="date_time" id="activity_date_time" class="form-control">
          </div>
        </div>
        <div class="col-md-4">
          <div class="mb-3">
            <label class="form-label">Remarks</label>
            <textarea name="remarks" id="activity_remarks" class="form-control"></textarea>
          </div>
        </div>
        <div class="col-md-4">
            <label class="form-label">Attachments (Images / Videos)</label>
            <input
                type="file"
                name="attachments[]"
                class="form-control"
                multiple
                accept="image/*,video/*"
            >
        </div>
        <div class="col-md-1">
          <div class="mt-4">
            <button type="submit" id="activity_submit_btn" class="btn btn-primary btn-block btn-sm"><span
                class="fa fa-plus"></span> Add</button>
          </div>
        </div>
      </div>
    </form>

    <table id="activities-table" class="table">
      <thead>
        <tr>
          <th width="20%">Created By</th>
          <th width="20%">Date Time</th>
          <th width="25%">Remarks</th>
          <th width="25%">Attachments</th>
          <th width="10%">Action</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
