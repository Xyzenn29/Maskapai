@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')

<div class="bg-gradient-to-br from-slate-50 via-blue-50 to-slate-100 py-10">
    <div class="max-w-4xl mx-auto px-4">

```
<h1 class="text-3xl font-bold text-slate-800 mb-6">Pembayaran</h1>

<div class="grid md:grid-cols-2 gap-6">

    <!-- Detail Booking -->
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <h2 class="text-lg font-bold mb-4 text-slate-700">Detail Pesanan</h2>

        <div class="space-y-2 text-sm">
            <p><b>Kode Booking:</b> {{ $booking->booking_code }}</p>
            <p><b>Penumpang:</b> {{ $booking->passengers }} orang</p>
            <p><b>Maskapai:</b> {{ $booking->flight->airline_name }}</p>
            <p><b>Rute:</b> 
                {{ $booking->flight->originAirport->code }} 
                → 
                {{ $booking->flight->destinationAirport->code }}
            </p>
            <p><b>Tanggal:</b> 
                {{ $booking->flight->departure_time->format('d M Y') }}
            </p>
        </div>

        <div class="border-t mt-4 pt-4">
            <p class="text-lg font-bold text-slate-800">
                Total Bayar :
            </p>
            <p class="text-2xl font-bold text-green-600">
                Rp {{ number_format($booking->total_price,0,',','.') }}
            </p>
        </div>
    </div>

    <!-- Form Pembayaran -->
    <div class="bg-white p-6 rounded-xl shadow-lg">
        <h2 class="text-lg font-bold mb-4 text-slate-700">
            Metode Pembayaran
        </h2>

        <form id="paymentForm" method="POST" action="{{ route('user.payment.process', $booking) }}" enctype="multipart/form-data">
            @csrf

            <!-- Nama Pembayar -->
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">
                    Nama Pembayar
                </label>
                <input type="text" name="payer_name" id="payer_name"
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400"
                    required>
            </div>

            <!-- Metode Pembayaran -->
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Pilih Metode
                </label>

                <div class="space-y-2">
                    <label class="flex items-center gap-2 border p-3 rounded-lg hover:bg-slate-50 cursor-pointer">
                        <input type="radio" name="payment_method" value="transfer">
                        Transfer Bank
                    </label>

                    <label class="flex items-center gap-2 border p-3 rounded-lg hover:bg-slate-50 cursor-pointer">
                        <input type="radio" name="payment_method" value="ewallet">
                        E-Wallet (OVO / Dana / Gopay)
                    </label>

                    <label class="flex items-center gap-2 border p-3 rounded-lg hover:bg-slate-50 cursor-pointer">
                        <input type="radio" name="payment_method" value="va">
                        Virtual Account
                    </label>
                </div>
            </div>

            <!-- Upload Bukti -->
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">
                    Upload Bukti Pembayaran
                </label>
                <input type="file" name="payment_proof" id="payment_proof"
                    class="w-full border rounded-lg px-3 py-2"
                    required>
            </div>

            <!-- Button -->
            <button id="payButton"
    type="submit"
    disabled
    class="w-full bg-gray-400 text-white py-3 rounded-lg font-semibold transition cursor-not-allowed">
    Bayar Sekarang
</button>

        </form>
    </div>

</div>
</div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {

    const payerName = document.getElementById("payer_name");
    const paymentProof = document.getElementById("payment_proof");
    const paymentMethods = document.querySelectorAll("input[name='payment_method']");
    const payButton = document.getElementById("payButton");

    function checkForm() {
        let nameFilled = payerName.value.trim() !== "";
        let methodChecked = document.querySelector("input[name='payment_method']:checked");
        let fileUploaded = paymentProof.files.length > 0;

        if (nameFilled && methodChecked && fileUploaded) {
            payButton.disabled = false;
            payButton.classList.remove("bg-gray-400","cursor-not-allowed");
            payButton.classList.add("bg-green-600","hover:bg-green-700");
        } else {
            payButton.disabled = true;
            payButton.classList.add("bg-gray-400","cursor-not-allowed");
            payButton.classList.remove("bg-green-600","hover:bg-green-700");
        }
    }

    payerName.addEventListener("input", checkForm);
    paymentProof.addEventListener("change", checkForm);

    paymentMethods.forEach(radio => {
        radio.addEventListener("change", checkForm);
    });

});
</script>

@endsection
