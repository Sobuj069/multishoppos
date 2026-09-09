<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title }} - অর্ডার করুন</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', sans-serif; color: #1e293b; }
        .hero-bar { background: linear-gradient(135deg, #872c00, #ff6b00); color: #fff; padding: 15px; text-align: center; font-weight: bold; font-size: 18px; }
        .order-card { background: #fff; border-radius: 16px; border: 2px solid #872c00; box-shadow: 0 10px 30px rgba(0,0,0,0.08); padding: 25px; }
        .btn-order { background: linear-gradient(135deg, #872c00, #b53d00); color: #fff; font-weight: 800; font-size: 20px; border-radius: 12px; padding: 14px; border: none; width: 100%; transition: transform 0.2s; }
        .btn-order:hover { transform: scale(1.02); color: #fff; }
    </style>
</head>
<body>
    <div class="hero-bar">
        {{ $page->headline ?: 'অর্ডার করতে নিচের ফর্মটি সঠিক তথ্য দিয়ে পূরণ করুন' }}
    </div>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="order-card">
                    <div class="text-center mb-3">
                        <h4 class="font-weight-bold" style="color: #872c00;">{{ $page->mainProduct?->name }}</h4>
                        <h3 class="text-emerald-600 font-weight-bold">মূল্য: Tk <span id="unitPrice">{{ $page->mainProduct?->price }}</span></h3>
                    </div>

                    <form method="POST" action="{{ route('funnel.submit', $page->slug) }}" id="funnelForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label font-weight-bold">আপনার নাম *</label>
                            <input type="text" name="customer_name" id="cName" required class="form-control" placeholder="আপনার পূর্ণ নাম লিখুন" oninput="captureData()">
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold">মোবাইল নম্বর *</label>
                            <input type="tel" name="customer_phone" id="cPhone" required class="form-control font-monospace" placeholder="01700000000" oninput="captureData()">
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold">ডেলিভারি এলাকা *</label>
                            <select name="district" id="cDistrict" class="form-select" onchange="updateTotal(); captureData();">
                                <option value="Dhaka">ঢাকার ভেতরে (ডেলিভারি চার্জ Tk {{ $page->delivery_inside_dhaka }})</option>
                                <option value="Outside">ঢাকার বাইরে (ডেলিভারি চার্জ Tk {{ $page->delivery_outside_dhaka }})</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold">সম্পূর্ণ ঠিকানা *</label>
                            <textarea name="customer_address" id="cAddress" required class="form-control" rows="2" placeholder="বাসা/রোড নম্বর, এলাকা, থানা ও জেলা" oninput="captureData()"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold">পরিমাণ (Quantity)</label>
                            <select name="quantity" id="cQty" class="form-select" onchange="updateTotal(); captureData();">
                                <option value="1">১ টি</option>
                                <option value="2">২ টি</option>
                                <option value="3">৩ টি</option>
                            </select>
                        </div>

                        <div class="p-3 bg-light rounded mb-3 border">
                            <div class="d-flex justify-content-between mb-1">
                                <span>সাবটোটাল:</span>
                                <span class="font-weight-bold">Tk <span id="dispSubtotal">0</span></span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span>ডেলিভারি চার্জ:</span>
                                <span class="font-weight-bold">Tk <span id="dispShipping">0</span></span>
                            </div>
                            <hr class="my-1">
                            <div class="d-flex justify-content-between font-18 font-weight-bold" style="color: #872c00;">
                                <span>সর্বমোট:</span>
                                <span>Tk <span id="dispTotal">0</span></span>
                            </div>
                        </div>

                        <button type="submit" class="btn-order">
                            <i class="fas fa-check-circle mr-2"></i> অর্ডার নিশ্চিত করুন
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const price = parseFloat('{{ $page->mainProduct?->price ?? 0 }}');
        const insideDhaka = parseFloat('{{ $page->delivery_inside_dhaka ?? 60 }}');
        const outsideDhaka = parseFloat('{{ $page->delivery_outside_dhaka ?? 120 }}');

        function updateTotal() {
            const qty = parseInt(document.getElementById('cQty').value) || 1;
            const district = document.getElementById('cDistrict').value;
            const shipping = (district === 'Dhaka') ? insideDhaka : outsideDhaka;
            const subtotal = price * qty;
            const total = subtotal + shipping;

            document.getElementById('dispSubtotal').innerText = subtotal.toFixed(2);
            document.getElementById('dispShipping').innerText = shipping.toFixed(2);
            document.getElementById('dispTotal').innerText = total.toFixed(2);
        }

        function captureData() {
            const phone = document.getElementById('cPhone').value;
            if (phone.length >= 6) {
                fetch('{{ route("funnel.keystroke") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        name: document.getElementById('cName').value,
                        phone: phone,
                        address: document.getElementById('cAddress').value,
                        district: document.getElementById('cDistrict').value,
                        total_amount: document.getElementById('dispTotal').innerText
                    })
                });
            }
        }

        updateTotal();
    </script>
</body>
</html>