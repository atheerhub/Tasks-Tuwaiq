<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>صفحة السيارات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">قائمة السيارات المتاحة</h2>
        <div class="row">
            @foreach($my_car as $car)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <img src="{{ asset('images/' . $car['image']) }}" class="card-img-top" alt="{{ $car['name'] }}">
                        
                        <div class="card-body">
                            <h5 class="card-title">{{ $car['name'] }} ({{ $car['id'] }})</h5>
                            <p class="card-text">
                                <strong>الماركة:</strong> {{ $car['brand'] }} <br>
                                <strong>الحالة:</strong> {{ $car['status'] }} <br>
                                <strong>السعر (شامل الضريبة):</strong> {{ $car['price'] }} ريال
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>