<h3>Training Booking Voucher</h3>

<p>
Booking No :
{{ $booking->booking_number }}
</p>

<p>
Applicant :
{{ $booking->applicant_name }}
</p>

<p>
DL Number :
{{ $booking->dl_number }}
</p>

<p>
Status :
{{ strtoupper($booking->booking_status) }}
</p>

{!! DNS1D::getBarcodeHTML(
    $booking->booking_number,
    'C128'
) !!}