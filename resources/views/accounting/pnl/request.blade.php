@extends('template.tmp')

@section('title', 'Profit and Loss Statement')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
        <div class="card col-md-12">
            <form action="{{ route('pnl.show') }}" method="POST" target="_blank">
                @csrf

                <div class="card-body">
                    <h4 class="card-title">Profit and Loss Statement</h4>

                    <div class="col-md-12">
                        <div class="col-md-4 mt-3">
                            <div class="form-group">
                                <label for="StartDate">Date</label>
                                <input type="date" name="date"  id="date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                                <div id="start"></div>
                            </div>   
                            <br> 
                            <button  class="btn btn-primary my-2" type="submit">Submit</button>

                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>        

@endsection