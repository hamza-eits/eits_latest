@extends('template.tmp')

@section('title', 'Lead Report')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
        <div class="col-md-12">
            <form action="{{ route('lead-report.show') }}" method="POST" target="_blank">
                @csrf

              
                    <h4 class="card-title">Lead Report</h4>

                    <div class="col-md-4">
                        <div class="mt-3">
                            <div class="form-group">
                                <label for="StartDate">Start Date</label>
                                <input type="date" name="startDate" value="{{ date('Y-m-d') }}" id="StartDate" class="form-control" required>
                                <div id="start"></div>
                            </div>
                            <div class="form-group mt-2">
                                <label for="EndDate">End Date</label>
                                <input type="date" name="endDate" id="EndDate" value="{{ date('Y-m-d') }}" class="form-control" required>
                                <div id="end"></div>
                            </div>
                        </div>
                    </div>
                    <button  class="btn btn-primary my-2 mt-4" type="submit">Submit</button>


            </form>
        </div>
    </div>
</div>        

@endsection