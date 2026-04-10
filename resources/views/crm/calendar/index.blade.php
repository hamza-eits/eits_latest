@extends('template.tmp')
@section('title', $pagetitle)
@section('content')

    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- FullCalendar CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.css" />
    <!-- Toastr CSS (if not already included by template) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">

                @if (session('success'))
                    <script>toastr.success("{{ session('success') }}");</script>
                @endif
                @if (session('error'))
                    <script>toastr.error("{{ session('error') }}");</script>
                @endif

                @if (isset($agents) && count($agents) > 0 && auth()->user()->hasRole(['admin']))
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label for="agent_filter"><strong>Filter by Agent</strong></label>
                            <select name="agent_filter" id="agent_filter" class="form-control select2">
                                <option value="">All Agents</option>
                                @foreach ($agents as $agent)
                                    <option value="{{ $agent->id }}">{{ $agent->name }}</option>
                                @endforeach
                            </select>
                        </div>
                   
                        <!-- Agent Color Legend -->
                        <div class="col-md-9 mt-4">
                            <strong>Agent Colors:</strong>
                            <div class="d-flex flex-wrap gap-3 mt-2">
                                @foreach ($agents as $agent)
                                    <div class="d-flex align-items-center">
                                        <div class="rounded me-2" 
                                            style="width: 20px; height: 20px; background-color: {{ $agentColors[$agent->id] ?? '#000' }};"> 
                                        </div> 
                                        <small>{{ $agent->name }}</small> 
                                    </div> 
                                @endforeach 
                            </div> 
                        </div> 
                    </div>
                @endif 

                <div id="calendar"></div> 

            </div> 
        </div> 
    </div> 

    @include('crm.calendar.partials.followup-edit-modal')

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.24.0/moment.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.9.0/fullcalendar.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script> 
    $(document).ready(function() { 
        $.ajaxSetup({ 
            headers: { 
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
            } 
        }); 

        var calendar = $('#calendar').fullCalendar({ 
            header: { 
                left: 'prev,next today', 
                center: 'title', 
                right: 'month,agendaWeek,agendaDay,listWeek' 
            }, 
            events: function(start, end, timezone, callback) { 
                $.ajax({ 
                    url: "{{ route('ajax_followup') }}", 
                    type: 'GET', 
                    data: { 
                        start: start.format('YYYY-MM-DD'), 
                        end: end.format('YYYY-MM-DD'), 
                        agent_id: $('#agent_filter').val() || '' 
                    }, 
                    success: function(events) { 
                        callback(events); 
                    } 
                }); 
            }, 
            timezone: 'local', 
            minTime: '06:00:00', 
            maxTime: '22:00:00', 
            height: 'auto', 
            eventClick: function(event) { 
                const id = event.id.replace('followup_', ''); 

                const formattedDate = moment(event.start).format('YYYY-MM-DD'); 

                $('#current_followup_id').val(id); 
                $('#f_date').val(formattedDate); 
                $('#f_remarks').val(event.remarks || ''); 
                $('#f_notes').val(event.notes || ''); 

                // Fill top info panel 
                $('#f_customer_name').text(event.customer_name); 
                $('#f_phone').text(event.phone); 
                $('#f_branch').text(event.branch); 
                $('#f_agent').text(event.agent_name);
                if (event.lead_url) {
                    $('#f_lead_link').attr('href', event.lead_url).show();
                } else {
                    $('#f_lead_link').attr('href', '#').hide();
                }

                $('#followupModal').modal('show'); 
            } 
        }); 

        // Reload calendar when filter changes
        $('#agent_filter').on('change', function() {
            $('#calendar').fullCalendar('refetchEvents');
        });

        // Submit Form 
        $('#followupForm').on('submit', function(e) { 
            e.preventDefault(); 

            const id = $('#current_followup_id').val(); 
            const data = { 
                date: $('#f_date').val(), // YYYY-MM-DD directly 
                remarks: $('#f_remarks').val(), 
                notes: $('#f_notes').val() 
            }; 

            $.ajax({ 
                url: "{{ route('followup.update', '') }}/" + id,
                type: 'POST', 
                data: data, 
                success: function(res) { 
                    toastr.success(res.message); 
                    $('#followupModal').modal('hide'); 

                    // Reload calendar to get updated data 
                    $('#calendar').fullCalendar('refetchEvents'); 
                }, 
                error: function(xhr) { 
                    let msg = 'Failed to update';
                    if(xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    toastr.error(msg);
                }
            }); 
        });
    }); 
    </script> 

@endsection
