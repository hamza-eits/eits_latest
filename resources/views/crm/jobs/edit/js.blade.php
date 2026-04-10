<script>
    $(document).ready(function (e) {
        const JOB_ID = @json($job->id);

        var memberTable = $('#members-table').DataTable({
            processing: true,
            serverSide: true,
            searching: false,    // Disable the search bar
            lengthChange: false, // Disable the length dropdown
            paging: false,       // Disable pagination
            info: false,         // Disable the "Showing X to Y of Z entries" text
                ajax: {
                    url: "{{ route('job-member.index') }}",
                    data: function(d){
                        d.job_id = JOB_ID;
                    }
                },
                columns: [
                    { data: 'member' },
                    { data: 'role' },
                    { data: 'action', orderable: false, searchable: false },
                ],
                order: [[0, 'desc']],
            });

          
        $('#add-member-form').on('submit', function(e) {
            e.preventDefault();
            let createformData = new FormData(this);
            createformData.append('job_id', JOB_ID);

            $.ajax({
                type: "POST",
                url: "{{ route('job-member.store') }}",
                dataType: 'json',contentType: false,processData: false, cache: false,
                data: createformData,
                 success: function(response) {

                    if(response.success == true){
                        $('#add-member-form .select2').val('').trigger('change');  // Reset all form data
                        memberTable.ajax.reload();
                    
                        notyf.success({ message: response.message,duration: 3000 });
                    }else{
                        notyf.error({ message: response.message,duration: 5000 });
                    }   
                },
                error: function(e) {
                    notyf.error({ message: e.responseJSON.message,duration: 5000});
                }
            });
        });

        $('#remove-member-btn').click(function() {
            let id = $(this).data('id');

            $.ajax({
                type: 'DELETE',
                url: "{{ route('job-member.destroy', ':id') }}".replace(':id', id),
                data: { _token: "{{ csrf_token() }}" },
               
                success: function(response) {
                    if (response.success) {
                        $('#remove-member').modal('hide');
                        memberTable.ajax.reload();
                    }
                }
            });
        });

        



        var expenseTable = $('#expenses-table').DataTable({
            processing: true,
            serverSide: true,
            searching: false,    // Disable the search bar
            lengthChange: false, // Disable the length dropdown
            paging: false,       // Disable pagination
            info: false,         // Disable the "Showing X to Y of Z entries" text
            ajax: {
                url: "{{ route('job-expense.index') }}",
                data: function(d){
                    d.job_id = JOB_ID;
                }
            },
            columns: [
                { data: 'account' },
                { data: 'narration' },
                { data: 'amount' },
                { data: 'action', orderable: false, searchable: false },
            ],
            order: [[0, 'desc']],
        });

          
        $('#add-expense-form').on('submit', function(e) {
            e.preventDefault();
            let createformData = new FormData(this);
            createformData.append('job_id', JOB_ID);

            $.ajax({
                type: "POST",
                url: "{{ route('job-expense.store') }}",
                dataType: 'json',contentType: false,processData: false, cache: false,
                data: createformData,
                success: function(response) {

                    if(response.success == true){
                        $('#add-expense-form .select2').val('').trigger('change');  // Reset all form data
                        $('#add-expense-form')[0].reset();  // Reset all form data
                     expenseTable.ajax.reload();
                    
                        notyf.success({ message: response.message,duration: 3000 });
                    }else{
                        notyf.error({ message: response.message,duration: 5000 });
                    }   
                },
                error: function(e) {
                    notyf.error({ message: e.responseJSON.message,duration: 5000});
                }
            });
        });


        $('#remove-expense-btn').click(function() {
            let id = $(this).data('id');

            $.ajax({
                type: 'DELETE',
                url: "{{ route('job-expense.destroy', ':id') }}".replace(':id', id),
                data: { _token: "{{ csrf_token() }}" },
               
                success: function(response) {
                    if (response.success) {
                        $('#remove-expense').modal('hide');
                        expenseTable.ajax.reload();
                    }
                }
            });
        });

        // Job Activities
        var activityTable = $('#activities-table').DataTable({
            processing: true,
            serverSide: true,
            searching: false,    // Disable the search bar
            lengthChange: false, // Disable the length dropdown
            paging: false,       // Disable pagination
            info: false,         // Disable the "Showing X to Y of Z entries" text
            ajax: {
                url: "{{ route('job-activity.index') }}",
                data: function(d){
                    d.job_id = JOB_ID;
                }
            },
            columns: [
                { data: 'created_by' },
                { data: 'date_time' },
                { data: 'remarks' },
                { data: 'attachments', name: 'attachments', orderable: false, searchable: false },
                { data: 'action', orderable: false, searchable: false },
            ],
            order: [[0, 'desc']],
        });

          
        $('#add-activity-form').on('submit', function(e) {
            e.preventDefault();
            let createformData = new FormData(this);
            createformData.append('job_id', JOB_ID);

            $.ajax({
                type: "POST",
                url: "{{ route('job-activity.store') }}",
                dataType: 'json',contentType: false,processData: false, cache: false,
                data: createformData,
                success: function(response) {

                    if(response.success == true){
                        $('#add-activity-form .select2').val('').trigger('change');  // Reset all form data
                        $('#add-activity-form')[0].reset();  // Reset all form data
                        $('#activity_id').val(''); // Clear hidden activity_id field explicitly

                        $('#activity_submit_btn')
                        .html('<span class="fa fa-plus"></span> Add')
                        .removeClass('btn-success')
                        .addClass('btn-primary');

                        activityTable.ajax.reload();
                    
                        notyf.success({ message: response.message,duration: 3000 });
                    }else{
                        notyf.error({ message: response.message,duration: 5000 });
                    }   
                },
                error: function(e) {
                    notyf.error({ message: e.responseJSON.message,duration: 5000});
                }
            });
        });

         $(document).on('click', '.edit-job-activity', function(){
            
            let activityId = $(this).data('activity-id');
            let createdBy = $(this).data('created-by');
            let dateTime = $(this).data('date-time');
            let remarks = $(this).data('remarks');
            
            $('#activity_id').val(activityId);
            $('#activity_created_by').val(createdBy).trigger('change');
            $('#activity_date_time').val(dateTime);
            $('#activity_remarks').val(remarks);

            $('#activity_submit_btn')
            .html('Update')
            .removeClass('btn-primary')
            .addClass('btn-success');
        })

        $('#remove-activity-btn').click(function() {
            let id = $(this).data('id');

            $.ajax({
                type: 'DELETE',
                url: "{{ route('job-activity.destroy', ':id') }}".replace(':id', id),
                data: { _token: "{{ csrf_token() }}" },
               
                success: function(response) {
                    if (response.success) {
                        $('#remove-activity').modal('hide');
                        activityTable.ajax.reload();
                    }
                }
            });
        });
        

        $('#edit-job-form').on('submit', function(e) {
            e.preventDefault();
            var submit_btn = $('#update-job-btn');

            let editFormData = new FormData(this);
            $.ajax({
                type: "POST",
                url: "{{ route('job.update', ':id') }}".replace(':id', JOB_ID), // Using route name
                dataType: 'json',
                contentType: false,
                processData: false,
                cache: false,
                data: editFormData,
                beforeSend: function() {
                    submit_btn.prop('disabled', true);
                    submit_btn.html('Processing');
                },
                success: function(response) {
                    
                    submit_btn.prop('disabled', false).html('Update');  

                    if(response.success == true){
                        location.reload();
                    
                        notyf.success({ message: response.message, duration: 3000 });
                    }else{
                        notyf.error({ message: response.message,duration: 5000 });
                    }   
                },
                error: function(e) {
                    submit_btn.prop('disabled', false).html('Update');
                
                    notyf.error({
                        message: e.responseJSON.message,
                        duration: 5000
                    });
                }
                
            });
        });
    });

    function removeMember(id) {
        $('#remove-member-btn').data('id', id);
        $('#remove-member').modal('show');
    }

    function removeExpense(id) {
        $('#remove-expense-btn').data('id', id);
        $('#remove-expense').modal('show');
    }
    
    function removeActivity(id) {
        $('#remove-activity-btn').data('id', id);
        $('#remove-activity').modal('show');
    }

    $(document).on('click', '.delete-attachment', function() {
        let btn = $(this);
        let activityId = btn.data('activity-id');
        let type = btn.data('type');
        let index = btn.data('index');

        if (!confirm('Are you sure you want to delete this attachment?')) return;

        $.ajax({
            url: '/job-activity/delete-attachment/' + activityId,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                type: type,
                index: index
            },
            success: function(res) {
                if (res.success) {
                    location.reload(); // <-- page refresh here
                } else {
                    alert(res.message);
                }
            },
            error: function() {
                alert('An error occurred while deleting the attachment.');
            }
        });
    });
</script>