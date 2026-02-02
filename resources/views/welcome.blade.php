<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>متجر الهدايا | Gift Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: #ff4d6d; } /* لون وردي يناسب الهدايا */
        .card { border: none; transition: 0.3s; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark mb-5">
        <div class="container">
            <a class="navbar-brand" href="#">🎁 متجر الهدايا الفاخرة</a>
        </div>
    </nav>

    <div class="container">
        <h2 class="text-center mb-4">أحدث الهدايا المتاحة</h2>
        
        <div class="row">
            @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 p-3 text-center">
                        <img src="https://via.placeholder.com/200" class="card-img-top" alt="صورة الهدية">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="text-muted">{{ $product->description }}</p>
                            <h4 class="text-danger">{{ $product->price }} ريال</h4>
                            <a href="#" class="btn btn-outline-danger mt-3">طلب الهدية وتغليفها</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-info">لا توجد هدايا متوفرة حالياً، انتظرونا قريباً!</div>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>