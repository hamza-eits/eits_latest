<div class="col-md-4">
    <div class="mb-3">
        <label class="form-label">Customer Terms</label>
        <select name="" id="customer-terms-select" class="select2 form-control">
            <option value="0">Choose...</option>
            @foreach ($customerTerms as $row)
                <option value="{{ $row->id }}"> {{ $row->name }} </option>
            @endforeach
        </select>
    </div>
</div>
<hr>
<div class="row col-md-12">
    <textarea class="form-control" rows="50" cols="50" name="customer_terms" id="customer_terms" placeholder="">{{ $data->customer_terms }}</textarea>

</div>
<hr>