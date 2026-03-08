<h2>Appointment Confirmation</h2>

<p>Your appointment has been booked successfully.</p>

<p><strong>Reference:</strong> {{ $appointment->reference_number }}</p>
<p><strong>Date:</strong> {{ $appointment->appointment_date }}</p>
<p><strong>Time:</strong> {{ $appointment->start_time }} - {{ $appointment->end_time }}</p>

<p>Thank you.</p>
