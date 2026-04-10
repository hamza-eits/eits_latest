@extends('template.tmp')
@section('title', 'latest leads Remarks')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
                <div class="card">
                    <div class="card-body">
                        <table id="table" class="table">
                            <thead>
                                <tr>
                                    <th>Lead</th>
                                    <th>Name</th>
                                    <th>Company</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th>Lead Value</th>
                                    <th>Last Comment</th>
                                    <th>Last Comment Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                <tr>
                                    <td>{{ $row['lead'] }}</td>
                                    <td>{{ $row['full_name'] }}</td>
                                    <td>{{ $row['company_name'] }}</td>
                                    <td>{{ $row['email'] }}</td>
                                    <td>{{ $row['phone_number'] }}</td>
                                    <td>{{ $row['lead_value'] }}</td>
                                    <td>{{ $row['last_comment'] }}</td>
                                    <td>{{ $row['last_comment_date'] }}</td>
                                </tr>
                                    
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
             
            </div>
         </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#table').DataTable({
                "paging": true,         // Enable paging
                "searching": true,      // Enable searching
                "ordering": true,       // Enable ordering (sorting)
                "info": true,           // Display info about the number of records
                dom: 'Bfrtip',          // Button placement
                buttons: [
                    'excelHtml5'        // Export to Excel button
                ]
            });
        });
    </script>
    

@endsection
