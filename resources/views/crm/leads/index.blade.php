@extends('template.tmp')
@section('title', 'Leads')

@section('content')

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h3 class="mb-sm-0 font-size-18">All Leads</h3>

                            <div class="page-title-right d-flex">

                                <div class="page-btn">
                                    <form id="latest-lead-remarks-form" action="{{ route('getLatestLeadRemarksReport') }}" method="POST" target="_blank">
                                        @csrf
                                        <a id="last-remarks-report" class="btn btn-dark mx-2">Last Remarks</a>
                                        
                                    </form>
                                </div>  
                                <div class="page-btn">
                                    <a href="#" class="btn btn-added btn-primary" data-bs-toggle="modal" data-bs-target="#add-lead"><i class="bx bx-plus me-2"></i>Lead</a>
                                </div>  

                                <div class="page-btn mx-2">
                                    <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bulk-action"><i class="bx bx-plus me-2"></i>Bulk Action</a>
                                </div>  
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-12">
                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-sm btn-success" id="count-whatsapp">
                                <i class="bx bxl-whatsapp"></i> WhatsApp: <span>0</span>
                            </button>
                            <button class="btn btn-sm btn-primary" id="count-facebook">
                                <i class="bx bxl-facebook"></i> Facebook: <span>0</span>
                            </button>
                            <button class="btn btn-sm btn-danger" id="count-instagram">
                                <i class="bx bxl-instagram"></i> Instagram: <span>0</span>
                            </button>
                            <button class="btn btn-sm btn-info" id="count-twitter">
                                <i class="bx bxl-twitter"></i> Twitter: <span>0</span>
                            </button>
                            <button class="btn btn-sm btn-primary" id="count-linkedin">
                                <i class="bx bxl-linkedin"></i> Linkedin: <span>0</span>
                            </button>
                            <button class="btn btn-sm btn-warning" id="count-google-ads">
                                <i class="bx bx-bullseye"></i> Google Ads: <span>0</span>
                            </button>
                            <button class="btn btn-sm btn-secondary" id="count-referral">
                                <i class="bx bx-user-plus"></i> Referral: <span>0</span>
                            </button>
                            <button class="btn btn-sm btn-dark" id="count-total">
                                <i class="bx bx-user"></i> Total: <span>0</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div id="filterRow">
                                <form id="lead-filter-form">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Creation Date</label>
                                                <select name="filter_creation_date" id="filter_creation_date" class="select2 form-control filter-select2">
                                                    <option value="">Choose...</option>
                                                    <option value="Today">Today</option>
                                                    <option value="Yesterday">Yesterday</option>
                                                    <option value="3">Last 3 Days</option>
                                                    <option value="week">This Week</option>
                                                    <option value="month">This Month</option>
                                                    <option value="last_month">Last Month</option>
                                                    <option value="quarter">This Quarter</option>
                                                    <option value="year">This Year</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Created at From</label>
                                                <div class="input-group">
                                                    <div class="input-group-text"><span class="bx bx-calendar"></span></div>
                                                    <input type="date" name="filter_min_created_at" id="filter_min_created_at" class="form-control" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Created at To</label>
                                                <div class="input-group">
                                                    <div class="input-group-text"><span class="bx bx-calendar"></span></div>
                                                    <input type="date" name="filter_max_created_at" id="filter_max_created_at" class="form-control" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Updated at From</label>
                                                <div class="input-group">
                                                    <div class="input-group-text"><span class="bx bx-calendar"></span></div>
                                                    <input type="date" name="filter_min_updated_at" id="filter_min_updated_at" class="form-control" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Updated at To</label>
                                                <div class="input-group">
                                                    <div class="input-group-text"><span class="bx bx-calendar"></span></div>
                                                    <input type="date" name="filter_max_updated_at" id="filter_max_updated_at" class="form-control" value="">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Agents</label>
                                                <select name="filter_agent_id" id="filter_agent_id" class="select2 form-control filter-select2">                                                
                                                    @foreach ($agents as $agent)
                                                        <option 
                                                            value="{{$agent->id}}">
                                                            {{ $agent->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>                                        
                                        </div>

                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Source</label>
                                                <select name="filter_source_id" id="filter_source_id" class="select2 form-control filter-select2">                                                
                                                    <option value="">Choose...</option>
                                                    @foreach ($sources as $source)
                                                        <option value="{{$source->id }}">{{ $source->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>                                        
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Status</label>
                                                <select name="filter_status_id" id="filter_status_id" class="select2 form-control filter-select2">                                                
                                                    <option value="">Choose...</option>
                                                    @foreach ($statuses as $status)
                                                        <option value="{{ $status->id }}">{{ $status->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>                                        
                                        </div>
                                        <div class="col-md-2">
                                            <div class="mb-3">
                                                <label class="form-label">Priority</label>
                                                <select name="filter_priority_id" id="filter_priority_id" class="select2 form-control filter-select2">                                                
                                                    <option value="">Choose...</option>
                                                    @foreach ($priorities as $priority)
                                                        <option value="{{ $priority->id }}">{{ $priority->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>                                        
                                        </div>
                                      
                                        <div class="col-md-2 text-center mt-4">
                                            <button type="button" class="btn btn-primary me-1" id="filter-btn">
                                                <i class="mdi mdi-filter"></i> Filter
                                            </button>
                                            <button type="button" class="btn btn-danger" id="reset-filter-btn">
                                                <i class="fas fa-sync-alt"></i> Reset
                                            </button>
                                        </div>  
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>  
                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <div class="card-body">
                                <table id="lead-table" class="table table-striped table-sm " style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input class="form-check-input" type="checkbox" id="check-all">
                                                
                                            </th>
                                            <th>Date</th>
                                            <th>Name</th>
                                            <th>Company</th>
                                            <th>Email</th>
                                            <th>Phone No</th>
                                            <th>Value</th>
                                            <th>Assigned</th>
                                            <th>Status</th>
                                            <th>Source</th>
                                            <th>Priority</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    
        <!-- Add Lead -->
           @include('crm.leads.modal.create')
        <!-- /Add Lead -->

         <!-- Edit Lead -->
           @include('crm.leads.modal.edit')
        <!-- /Edit Lead -->

     <!-- Delete Lead -->
        {{-- @include('crm.leads.modal.delete') --}}
     
    <!-- /Delete Lead -->

        @include('crm.leads.modal.bulk_action')

    <script>
       
        $('#last-remarks-report').on('click', function(){
            var leadIds = [];
            $('input[name="lead_ids[]"]').remove(); // Loop through each hidden input with class .row-id and store its value in the array
            $('.row-id').each(function() {
                let leadId = $(this).val();  // Get the value of the current hidden input
                // leadIds.push(leadId); 
                
                let input = $('<input>', {
                    type: 'hidden',          // Input type is hidden
                    name: 'lead_ids[]',      // Name attribute, makes it an array on form submission
                    value: leadId            // Value of the input
                });// Add it to the array
                $('#latest-lead-remarks-form').append(input);
                
            });
            $('#latest-lead-remarks-form').submit();
            $('#latest-lead-remarks-form').append(input);


            
        });
    </script>
 


    <script>
       $('#check-all').on('click', function(e){
        
        let check = $(this).prop('checked');
        

        if(check){
            $('.checkbox-row-id').prop('checked',true);  
        }else{
            $('.checkbox-row-id').prop('checked',false);
        }

       }); 

    </script>
 

    <script>
        

        $(document).ready(function() {
            
            var table = $('#lead-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('lead.index') }}",
                    data: function (d) {
                        d.filter_creation_date = $('#filter_creation_date').val();
                        d.filter_min_created_at = $('#filter_min_created_at').val();
                        d.filter_max_created_at = $('#filter_max_created_at').val();
                        d.filter_min_updated_at = $('#filter_min_updated_at').val();
                        d.filter_max_updated_at = $('#filter_max_updated_at').val();
                        d.filter_agent_id = $('#filter_agent_id').val();
                        d.filter_source_id = $('#filter_source_id').val();
                        d.filter_status_id = $('#filter_status_id').val();
                        d.filter_priority_id = $('#filter_priority_id').val();
                    }
                },
                columns: [
                    { 
                        data: 'id',
                        orderable: false, 
                        searchable: false,
                        render: function(data,type,row){
                            return `
                                <input class="form-check-input checkbox-row-id" type="checkbox" id="${data}">
                                <input type="hidden" class="row-id" value="${data}">
                            `;

                        }
                        
                     },
                    { data: 'date'},
                    { data: 'full_name' },
                    { data: 'company_name' },
                    { data: 'email' },
                    { data: 'phone_number' },
                    { data: 'lead_value' },
                    { data: 'assigned' },
                    { data: 'status' },
                    { data: 'source' },
                    { data: 'priority' },
                    
                    { data: 'action', orderable: false, searchable: false },
                ],
                order: [[1, 'desc']],
                dom: '<"row"<"col-sm-4"l><"col-sm-4 text-center"B><"col-sm-4"f>>rt<"bottom"ip><"clear">',
                buttons: [{
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel"></i> Export to Excel',
                    className: 'btn btn-success btn-sm text-center'
                }]
            });

            function updateSourceCounts(counts) {
                $('#count-whatsapp span').text(counts.whatsapp ?? 0);
                $('#count-facebook span').text(counts.facebook ?? 0);
                $('#count-instagram span').text(counts.instagram ?? 0);
                $('#count-twitter span').text(counts.twitter ?? 0);
                $('#count-linkedin span').text(counts.linkedin ?? 0);
                $('#count-google-ads span').text(counts.google_ads ?? 0);
                $('#count-referral span').text(counts.referral ?? 0);
                $('#count-total span').text(counts.total ?? 0);
            }

            table.on('xhr', function () {
                var json = table.ajax.json();
                if (json && json.source_counts) {
                    updateSourceCounts(json.source_counts);
                }
            });

            const params = new URLSearchParams(window.location.search);
            const openLeadId = params.get('open_lead');
            if (openLeadId) {
                editLead(openLeadId);
            }

            $('#filter-btn').on('click', function(){
                table.draw();
            });

            $('#reset-filter-btn').on('click', function(){
                $('#lead-filter-form')[0].reset(); // Reset all form fields

                $('.filter-select2').val(null).trigger('change'); 
                table.draw();
            });
          
            $('#lead-store').on('submit', function(e) {
                e.preventDefault();
                var submit_btn = $('#submit-lead-store');
                let createformData = new FormData(this);
                $.ajax({
                    type: "POST",
                    url: "{{ route('lead.store') }}",
                    dataType: 'json',
                    contentType: false,
                    processData: false,
                    cache: false,
                    data: createformData,
                    enctype: "multipart/form-data",
                    beforeSend: function() {
                        submit_btn.prop('disabled', true);
                        submit_btn.html('Processing');
                    },
                    success: function(response) {
                        
                        submit_btn.prop('disabled', false).html('Create Lead');  

                        if(response.success == true){
                            $('#add-lead').modal('hide'); 
                            $('#lead-store')[0].reset();  // Reset all form data

                            table.ajax.reload();
                        
                            notyf.success({
                                message: response.message, 
                                duration: 3000
                            });
                        }else{
                            for (let i = 0; i < response.message.length; i++) {
                                notyf.error({
                                    message: response.message[i],  // Display the error message
                                    duration: 5000  // Show the notification for 5 seconds
                                });
                            }
                        }   
                    },
                    error: function(e) {
                        submit_btn.prop('disabled', false).html('Create Lead');
                    
                        notyf.error({
                            message: e.responseJSON.message,
                            duration: 10000
                        });
                    }
                });
            });
            
            $('#lead-update').on('submit', function(e) {
                e.preventDefault();
                var submit_btn = $('#submit-lead-update');
                let lead_id = $('#lead_id').val(); // Get the ID of the lead being edited

                let editFormData = new FormData(this);
                $.ajax({
                    type: "POST",
                    url: "{{ route('lead.update', ':id') }}".replace(':id', lead_id), // Using route name
                    dataType: 'json',
                    contentType: false,
                    processData: false,
                    cache: false,
                    data: editFormData,
                    enctype: "multipart/form-data",
                    beforeSend: function() {
                        submit_btn.prop('disabled', true);
                        submit_btn.html('Processing');
                    },
                    success: function(response) {
                        
                        submit_btn.prop('disabled', false).html('Update Lead');  

                        if(response.success == true){
                            $('#edit-lead').modal('hide'); 
                            $('#lead-update')[0].reset();  // Reset all form data
                            table.ajax.reload(null, false);
                        
                            notyf.success({ message: response.message, duration: 3000 });
                        }else{
                            notyf.error({  message: response.message,duration: 5000 });
                        }   
                    },
                    error: function(e) {
                        submit_btn.prop('disabled', false).html('Update Lead');
                    
                        notyf.error({
                            message: e.responseJSON.message,
                            duration: 5000
                        });
                    }
                });
            });


            $('#follow-up-store').on('submit', function(e) {
                e.preventDefault();
                var submit_btn = $('#submit-follow-up');

                let createformData = new FormData(this);
                $.ajax({
                    type: "POST",
                    url: "{{ route('follow-up.store') }}",
                    dataType: 'json',
                    contentType: false,
                    processData: false,
                    cache: false,
                    data: createformData,
                    enctype: "multipart/form-data",
                    beforeSend: function() {
                        submit_btn.prop('disabled', true);
                        submit_btn.html('Processing');
                    },
                    success: function(response) {
                        
                        submit_btn.prop('disabled', false).html('create');  

                        if(response.success == true){
                            $('#follow-up-store')[0].reset();
                            $('#follow-up-store').find('.lead_id').val(response.lead_id);
                            
                            table.ajax.reload();

                            // loadFollowUpView(response.lead_id);
                            loadLeadActivityView(response.lead_id);
                            
                            notyf.success({message: response.message,duration: 3000});
                        }else{
                            notyf.error({message: response.message,duration: 5000});
                        }   
                    },
                    error: function(e) {
                        submit_btn.prop('disabled', false).html('create');
                    
                        notyf.error({
                            message: e.responseJSON.message,
                            duration: 5000
                        });
                    }
                });
            });

           

            $(document).on('click', '.row-delete-follow-up', function() {
                let follow_up_id = $(this).data('id');

                // Show confirmation dialog before deleting
                if (confirm("Are you sure you want to delete this follow-up?")) {
                    // Proceed with deletion if confirmed
                    deleteFollowUp(follow_up_id);
                } else {
                    // User canceled the deletion
                    console.log("Deletion canceled.");
                }
            });



            $('#submit-lead-destroy').click(function() {
                let lead_id = $(this).data('id');
                var submit_btn = $('#submit-lead-destroy');

                $.ajax({
                    type: 'DELETE',
                    url: "{{ route('lead.destroy', ':id') }}".replace(':id', lead_id), // Using route name
                    data: {
                        _token: "{{ csrf_token() }}" // Add CSRF token
                    },
                    beforeSend: function() {
                            submit_btn.prop('disabled', true);
                            submit_btn.html('Processing');
                        },
                    success: function(response) {
                        
                        submit_btn.prop('disabled', false).html('Delete Lead');  

                        if(response.success == true){
                            $('#delete-lead').modal('hide'); 
                            table.ajax.reload();
                        
                            notyf.success({
                                message: response.message, 
                                duration: 3000
                            });
                        }else{
                            notyf.error({
                                message: response.message,
                                duration: 5000
                            });
                        }   
                    },
                    error: function(e) {
                        submit_btn.prop('disabled', false).html('Delete Lead');
                    
                        notyf.error({
                            message: e.responseJSON.message,
                            duration: 5000
                        });
                    }
                });
            });


            // Add an event listener to the bulk action button
            $('#submit-bulk-action-btn').on('click', function() {            
                var submit_btn = $('#submit-bulk-action-btn');

                var selectedIds = [];// Get the IDs of all checked checkboxes

                // Loop through each checkbox and check if it's checked
                $('.checkbox-row-id:checked').each(function() {
                    selectedIds.push($(this).attr('id'));  // Store the ID of the checked checkbox
                });
                

                // If there are selected checkboxes, send them via AJAX
                if (selectedIds.length > 0) {
                    $.ajax({
                        url: '{{ route("lead.apply-bulk-action") }}', 
                        type: 'POST',
                        dataType: 'json',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            lead_ids: selectedIds,// Pass the array of selected IDs
                            agent_id: $('#bulk_action_agent_id').val(),
                            source_id: $('#bulk_action_source_id').val(),
                            status_id: $('#bulk_action_status_id').val(),

                        },
                        beforeSend: function() {
                            submit_btn.prop('disabled', true);
                            submit_btn.html('Processing');
                        },
                        success: function(response) {
                            
                            submit_btn.prop('disabled', false).html('Apply');  

                            $('#bulk_action_agent_id').val(null).trigger('change');
                            $('#bulk_action_source_id').val(null).trigger('change');
                            $('#bulk_action_status_id').val(null).trigger('change');

                            if(response.success == true){
                                $('#bulk-action').modal('hide'); 
                                $('#check-all').prop('checked',false); 
                                table.ajax.reload();
                            
                                notyf.success({
                                    message: response.message, 
                                    duration: 3000
                                });
                            }else{
                                notyf.error({
                                    message: response.message,
                                    duration: 5000
                                });
                            }   
                        },
                        error: function(e) {
                            submit_btn.prop('disabled', false).html('Apply');
                        
                            notyf.error({
                                message: e.responseJSON.message,
                                duration: 5000
                            });
                        }
                    });
                } else {
                    alert('Please select at least one checkbox.');
                }
            });

        });

      

        function editLead(id) {
            $.get("{{ route('lead.edit', ':id') }}".replace(':id', id), function(response) {
                $('#lead_id').val(response.id);
                $('.lead_id').val(response.id);
                $('#edit_status_id').val(response.status_id).trigger('change');
                $('#edit_source_id').val(response.source_id).trigger('change');
                $('#edit_agent_id').val(response.agent_id).trigger('change');
                $('#edit_priority_id').val(response.priority_id).trigger('change');
                $('#edit_full_name').val(response.full_name);
                $('#edit_date').val(response.date);
                $('#edit_email').val(response.email);
                $('#edit_company_name').val(response.company_name);
                $('#edit_phone_number').val(response.phone_number);
                $('#edit_other_phone_number').val(response.other_phone_number);
                $('#edit_city').val(response.city);
                $('#edit_state').val(response.state);
                $('#edit_address').val(response.address);
                $('#edit_country').val(response.country);
                $('#edit_lead_value').val(response.lead_value);
                $('#edit_description').val(response.description);
                $('#edit_custom1').val(response.custom1);
                $('#edit_custom2').val(response.custom2);
                $('#edit_custom3').val(response.custom3);
                $('#edit_custom4').val(response.custom4);
                // $('#edit_is_active').val(response.is_active).trigger('change');              
                
                loadLeadActivityView(response.id);
                loadFollowUpView(response.id);


                $('#edit-lead').modal('show');
            }).fail(function(xhr) {
                alert('Error fetching lead details: ' + xhr.responseText);
            });
        }

        function deleteLead(id) {
            $('#submit-lead-destroy').data('id', id);
            $('#delete-lead').modal('show');
        }


        function loadLeadActivityView(lead_id)
        {
            $.get("{{ route('follow-up.render-list', ':lead_id') }}".replace(':lead_id', lead_id), function(response) {
            
                $('#lead-activity-list').html(response);

            }).fail(function(xhr) {
            alert('Error fetching lead details: ' + xhr.responseText);
            });

        }
        function loadFollowUpView(lead_id)
        {
            $.get("{{ route('follow-up.render-list', ':lead_id') }}".replace(':lead_id', lead_id), function(response) {
            
                $('#follow-up-list').html(response);

            }).fail(function(xhr) {
            alert('Error fetching lead details: ' + xhr.responseText);
            });

        }


        function deleteFollowUp(follow_up_id)
        {
            $.ajax({
                type: 'DELETE',
                url: "{{ route('follow-up.destroy', ':id') }}".replace(':id', follow_up_id), // Using route name
                data: {
                    _token: "{{ csrf_token() }}" // Add CSRF token
                },
                success: function(response) {
                    if(response.success == true){
                        loadFollowUpView(response.lead_id);
                        loadLeadActivityView(response.lead_id);

                        notyf.success({ message: response.message, duration: 3000 });
                    }else{
                        notyf.error({ message: response.message,duration: 5000 });
                    }   
                },
                error: function(e) {
                    submit_btn.prop('disabled', false).html('Delete Lead');
                
                    notyf.error({
                        message: e.responseJSON.message,
                        duration: 5000
                    });
                }
            });
        }

        function createBoq(lead_id)
        {
            $.ajax({
                type: 'POST',
                url: "{{ route('lead.closedLeadCreateBoq', ':id') }}".replace(':id', lead_id), // Using route name
                data: {
                    _token: "{{ csrf_token() }}" // Add CSRF token
                },
                success: function(response) {
                    if(response.success == true){

                        notyf.success({
                            message: response.message, 
                            duration: 3000
                        });
                        window.location.href = response.redirect_url;

                    }else{
                        for (let i = 0; i < response.message.length; i++) {
                                notyf.error({
                                    message: response.message[i],  // Display the error message
                                    duration: 5000  // Show the notification for 5 seconds
                                });
                            }
                    }   
                },
                error: function(e) {                
                    notyf.error({
                        message: e.responseJSON.message,
                        duration: 5000
                    });
                }
            });
        }

    </script>

    

   


    
@endsection
