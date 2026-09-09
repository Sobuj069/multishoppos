<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>অর্ডার সফল হয়েছে!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .success-card { background: #fff; border-radius: 20px; padding: 40px 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); text-align: center; }
        .check-icon { width: 80px; height: 80px; border-radius: 50%; background: #10b981; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 38px; margin: 0 auto 20px; }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="success-card">
                    <div class="check-icon"><i class="fas fa-check"></i></div>
                    <h3 class="font-weight-bold text-success mb-2">আপনার অর্ডারটি সফলভাবে গৃহীত হয়েছে!</h3>
                    <p class="text-muted">আমাদের একজন প্রতিনিধি খুব শীঘ্রই আপনার সাথে যোগাযোগ করে অর্ডারটি কনফার্ম করবেন।</p>
                    
                    @if($invoice)
                    <div class="p-3 bg-light rounded border my-3 text-start">
                        <div><strong>অর্ডার নম্বর:</strong> #{{ $invoice->invoice_no }}</div>
                        <div><strong>কাস্টমার:</strong> {{ $invoice->customer?->name }} ({{ $invoice->customer?->phone }})</div>
                        <div><strong>সর্বমোট মূল্য:</strong> Tk {{ number_format($invoice->total_amount, 2) }}</div>
                        <div><strong>পেমেন্ট পদ্ধতি:</strong> ক্যাশ অন ডেলিভারি (COD)</div>
                    </div>
                    @endif

                    <a href="/" class="btn btn-dark px-4 py-2 font-weight-bold" style="border-radius: 10px;">
                        <i class="fas fa-home mr-1"></i> হোমপেজে ফিরে যান
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>