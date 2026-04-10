@extends('template.tmp')
@section('title', 'Leads Report')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                
                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Leads Created</th>
                                    <th>Followups</th>
                                    <!--<th>Activities</th>-->
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                <tr>
                                    <td>{{ $row['name'] }}</td>
                                    <td>{{ $row['leads_created'] }}</td>
                                    <td>{{ $row['follow_ups_created'] }}</td>
                                    <!--<td>{{ $row['lead_activities_created'] }}</td>-->
                                </tr>
                                    
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
         </div>
    </div>
    

@endsection
