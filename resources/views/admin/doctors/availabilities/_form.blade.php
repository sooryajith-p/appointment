<div class="mb-3">
    <label>Date</label>
    <input type="date" name="date" class="form-control" value="{{ old('date', $availability->date ?? '') }}" required>
</div>
<div class="mb-3">
    <label>Start Time</label>
    <input type="time" name="start_time" class="form-control"
        value="{{ old('start_time', $availability->start_time ?? '') }}" required>
</div>
<div class="mb-3">
    <label>End Time</label>
    <input type="time" name="end_time" class="form-control"
        value="{{ old('end_time', $availability->end_time ?? '') }}" required>
</div>
<div class="mb-3">
    <label>Slot Duration (minutes)</label>
    <input type="number" name="slot_duration" class="form-control"
        value="{{ old('slot_duration', $availability->slot_duration ?? '') }}" required>
</div>
<button class="btn btn-success">
    Save
</button>
<a href="{{ route('doctors.availabilities.index', base64_encode($doctor->id)) }}" class="btn btn-secondary">
    Back
</a>
@push('js')
    <script>
        $(document).ready(function() {

            $.validator.addMethod("endAfterStart", function(value, element) {
                var startTime = $("input[name='start_time']").val();
                var endTime = value;
                if (!startTime || !endTime) {
                    return true;
                }
                return endTime > startTime;
            }, "End time must be greater than start time");

            $("#availabilityForm").validate({
                rules: {
                    date: {
                        required: true
                    },
                    start_time: {
                        required: true
                    },
                    end_time: {
                        required: true,
                        endAfterStart: true
                    },
                    slot_duration: {
                        required: true,
                        number: true,
                        min: 5
                    }
                },
                messages: {
                    date: {
                        required: "Please select date"
                    },
                    start_time: {
                        required: "Please select start time"
                    },
                    end_time: {
                        required: "Please select end time"
                    },
                    slot_duration: {
                        required: "Please enter slot duration",
                        number: "Slot duration must be a number",
                        min: "Minimum slot duration is 5 minutes"
                    }
                },
                errorElement: "span",
                errorClass: "text-danger",
                highlight: function(element) {
                    $(element).addClass("is-invalid");
                },
                unhighlight: function(element) {
                    $(element).removeClass("is-invalid");
                }
            });
        });
    </script>
@endpush
