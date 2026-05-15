@extends('layouts.admin2')

@section('content')
<div class="content-user">

    <h3 class="text-center mb-4">Processing Prompter Payment...</h3>

    <form name="prompterRazorpayForm" action="{{ route('razorpay.promptersuccess') }}" method="POST">
        @csrf
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
    </form>

</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    function startPrompterPayment() {
        var options = {
            key: "{{ $razorpayKey }}",
            amount: "{{ $amount * 100 }}",
            currency: "INR",
            name: "{{ $name }}",
            description: "Prompter Test Transaction",
            order_id: "{{ $orderId }}",
            handler: function (response) {
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id || '';
                document.getElementById('razorpay_order_id').value = response.razorpay_order_id || '';
                document.getElementById('razorpay_signature').value = response.razorpay_signature || '';
                document.forms['prompterRazorpayForm'].submit();
            },
            prefill: {
                name: "{{ $name }}",
                email: "{{ $email }}",
                contact: "{{ $phone }}"
            },
            theme: {
                color: "#3399cc"
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
    }

    window.onload = startPrompterPayment;
</script>
@endsection
