<div class="col-md-4 mb-3">
    <label class="form-label">Customer Terms</label>
    <select name="" id="customer-terms-select" class="select2 form-control">
        <option value="0">Choose...</option>
        @foreach ($customerTerms as $row)
            <option value="{{ $row->id }}"> {{ $row->name }} </option>
        @endforeach
    </select>
</div>
<hr>
<div class="row col-md-12">
    <div class="col-md-8">


        <textarea class="form-control" rows="50" cols="50" name="customer_terms" id="customer_terms" placeholder=""></textarea>

    </div>

</div>
