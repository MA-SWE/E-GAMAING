<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MANA Gaming Store | متجر الألعاب</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #6a8c58; /* لون كحلي غامق جداً */
            background: linear-gradient(to right, #0f0c29, #302b63, #24243e);
            color: #fff;
            font-family: 'Cairo', sans-serif; 
        }
        .navbar { 
            background: rgba(111, 66, 193, 0.1); 
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .game-card { 
            transition: all 0.4s ease; 
            border: none; 
            border-radius: 20px; 
            overflow: hidden; 
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        .game-card:hover { 
            transform: translateY(-15px); 
            box-shadow: 0 15px 35px rgba(155, 130, 203, 0.4); 
            border-color: #6f42c1;
        }
        .card-img-top {
            transition: transform 0.5s ease;
        }
        .game-card:hover .card-img-top {
            transform: scale(1.1);
        }
        .price-tag { color: #00d4ff; font-size: 1.5rem; font-weight: bold; }
        .btn-purple { 
            background: linear-gradient(45deg, #6f42c1, #a020f0); 
            border: none; color: white; transition: 0.3s;
        }
        .btn-purple:hover { background: linear-gradient(45deg, #a020f0, #6f42c1); transform: scale(1.05); color: #fff; }
        .btn-outline-details { border: 1px solid #6f42c1; color: #6f42c1; transition: 0.3s; }
        .btn-outline-details:hover { background: #6f42c1; color: #fff; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="#">🎮 MANAR <span style="color: #00d4ff;">STORE</span></a>
    </div>
</nav>

<div class="container py-5">
    <div class="row mb-5 text-center">
        <h2 class="fw-bold">أقوى الألعاب <span class="text-info">الرقمية</span></h2>
        <p class="text-muted">اختر لعبتك المفضلة وابدأ المغامرة الآن</p>
    </div>

    <div class="row">
        @foreach($games as $game)
        <div class="col-md-4 mb-4">
            <div class="card game-card h-100">
                <div style="overflow: hidden;">
                    @if($game->image)
                        <img src="{{ asset('storage/' . $game->image) }}" class="card-img-top" alt="{{ $game->title }}" style="height: 220px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=Gaming+Image" class="card-img-top">
                    @endif
                </div>

                <div class="card-body d-flex flex-column text-center">
                    <div>
                        <span class="badge bg-secondary mb-2 rounded-pill px-3">{{ $game->category }}</span>
                        <h5 class="card-title fw-bold mb-3">{{ $game->title }}</h5>
                        <p class="card-text text-muted small mb-4">{{ Str::limit($game->description, 80) }}</p>
                    </div>
                    
                    <div class="mt-auto">
                        <div class="price-tag mb-2">{{ number_format($game->price, 2) }} <small style="font-size: 0.8rem;">ريال</small></div>
                        <p class="text-secondary small mb-3">القطع المتوفرة: {{ $game->stock }}</p>
                        
                        <div class="d-grid gap-2">
                            <a href="{{ route('games.show', $game->id) }}" class="btn btn-outline-details rounded-pill fw-bold">عرض التفاصيل</a>
                            <button class="btn btn-purple rounded-pill fw-bold">إضافة للسلة</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

</body>
</html>