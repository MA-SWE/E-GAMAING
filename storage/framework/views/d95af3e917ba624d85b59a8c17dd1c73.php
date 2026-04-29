<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($game->title); ?> | التفاصيل</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { 
            background: #0f0c29; 
            color: #fff; 
            font-family: 'Cairo', sans-serif; 
            min-height: 100vh;
        }
        .detail-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px;
            margin-top: 50px;
        }
        .game-img {
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            width: 100%;
            height: auto;
            transition: 0.3s;
        }
        .game-img:hover {
            transform: scale(1.02);
        }
        .price-badge {
            background: #00d4ff;
            color: #000;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: bold;
            display: inline-block;
        }
        .btn-cart {
            background: linear-gradient(45deg, #6f42c1, #a020f0);
            border: none;
            color: white;
            padding: 12px 40px;
            transition: 0.3s;
        }
        .btn-cart:hover {
            transform: scale(1.05);
            color: white;
            box-shadow: 0 5px 15px rgba(111, 66, 193, 0.4);
        }
    </style>
</head>
<body>

<div class="container pb-5">
    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mt-4 rounded-pill px-4 border-0 shadow" role="alert" style="background: #28a745; color: white;">
            <strong>✅ تم!</strong> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="detail-card shadow-lg">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0 text-center">
                <?php if($game->image): ?>
                    <img src="<?php echo e(asset($game->image)); ?>" class="game-img" alt="<?php echo e($game->title); ?>">
                <?php else: ?>
                    <img src="https://via.placeholder.com/500x400?text=No+Image" class="game-img">
                <?php endif; ?>
            </div>

            <div class="col-md-6 px-lg-5">
                <span class="badge mb-3 px-3 py-2 bg-primary rounded-pill text-uppercase"><?php echo e($game->category); ?></span>
                <h1 class="display-4 fw-bold mb-4"><?php echo e($game->title); ?></h1>
                
                <p class="lead text-light opacity-75 mb-4" style="line-height: 1.8;">
                    <?php echo e($game->description); ?>

                </p>
                
                <div class="mb-4">
                    <div class="price-badge fs-3 shadow">
                        <?php echo e(number_format((float)$game->price, 2)); ?> <small class="fs-6">ريال</small>
                    </div>
                </div>
                
                <p class="text-secondary mb-5 fs-5">
                    حالة اللعبة: 
                    <?php if($game->stock > 0): ?>
                        <span class="text-success fw-bold">● متوفرة (<?php echo e($game->stock); ?> قطعة)</span>
                    <?php else: ?>
                        <span class="text-danger fw-bold">● غير متوفرة حالياً</span>
                    <?php endif; ?>
                </p>
                
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo e(route('add.to.cart', $game->id)); ?>" class="btn btn-cart btn-lg rounded-pill fw-bold shadow">
                        إضافة للسلة 🛒
                    </a>
                    
                    <a href="<?php echo e(route('games.index')); ?>" class="btn btn-outline-light btn-lg rounded-pill px-4">
                        العودة للمتجر
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\E-Gamaing\resources\views/game_details.blade.php ENDPATH**/ ?>