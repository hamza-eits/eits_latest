@extends('template.tmp')
@section('title', 'Edit Term')

@section('content')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- start page title -->
               <form action="{{ route('customer-terms.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <label class="form-label">Name</label>
                                    <div class="input-group">
                                        <div class="input-group-text"><span class="bx bxs-receipt" ></span> </div>
                                        <input type="text" name="name" id="name"  value="{{ $data->name }}" class="form-control" autocomplete="off">
                                    </div> 
                                   
        
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Status</label>
                                        <select name="is_active" id="is_active" class="form-select form-control" style="width:100%">
                                            <option @selected($data->is_active == 1) value="1">Active</option>
                                            <option @selected($data->is_active == 0) value="0">Inactive</option>
                                           
                                        </select>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" id="description" cols="30" rows="10" class="form-control">{{ $data->description }}</textarea>
                            </div> 
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
               </form>
             
            </div>
         </div>
    </div>
    
    <script src="{{ URL('/assets/js/tinymce1.min.js') }}"></script>
    <script id="rendered-js">
        tinymce.init({

            selector: "#description", // Select all textarea exluding the mceNoEditor class

            height: 400,

            menubar: false,

            plugins: [

                'advlist autolink lists link image charmap print preview anchor textcolor',

                'searchreplace visualblocks code fullscreen',

                'insertdatetime media table contextmenu paste code help wordcount'

            ],

            mobile: {

                theme: 'mobile'

            },

            toolbar: 'insert | undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',

            content_css: [

                '//fonts.googleapis.com/css?family=Lato:300,300i,400,400i',

                '//www.tiny.cloud/css/codepen.min.css'

            ],

        });

        //# sourceURL=pen.js
    </script>

   

@endsection
