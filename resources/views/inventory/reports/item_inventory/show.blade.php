@extends('template.tmp')
@section('title', 'Item Inventory Report')

@section('content')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">


    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid ">
                <div class="card">
                    <div class="tab-content p-1 text-muted">
                        <div class="tab-pane active" id="home1" role="tabpanel">
                            <div class="table-responsive" style="max-height: 700px;">
                                <table id="table" class="table table-sm">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Item</th>
                                            <th>Category</th>
                                            <th>Stock IN</th>
                                            <th>Stock OUT</th>
                                            <th>Balance</th>
                                            
    
                                        </tr>
                                    </thead>
    
                                    <tbody>
                                        @foreach ($data as $row)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $row['name'] }}</td>
                                                <td>{{ $row['category'] }}</td>
                                                <td>{{ $row['stockIn'] }}</td>
                                                <td>{{ $row['stockOut'] }}</td>
                                                <td>{{ $row['balance'] }}</td>
                                               
    
                                            </tr>
                                        @endforeach
    
                                    </tbody>
                                    
                                </table>
                            </div>
                            
                        </div>
                      
                       
                    </div>
                </div>


            </div>
        </div>
    </div>
    </div>

   

@endsection
