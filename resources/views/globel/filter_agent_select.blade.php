<div class="mb-3">
  <label class="form-label">Agent</label>
  <select name="filter_agent_id" id="filter_agent_id" class="select2 form-control">
    {{-- <option value="">Choose...</option> --}}
    @foreach ($agents as $agent)
      <option value="{{ $agent->id }}">
        {{ $agent->name }}
      </option>
    @endforeach
  </select>
</div>
