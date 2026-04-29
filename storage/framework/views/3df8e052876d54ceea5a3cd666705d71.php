<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECEMBER AM STORE | <?php echo $__env->yieldContent('title'); ?></title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-bg: #1a0933;
            --accent-color: #b07cc8;
            --cyan-neon: #00d4ff;
            --price-bg: #c53b59;
            --glass: rgba(255, 255, 255, 0.07);
        }

        body { 
            background: radial-gradient(circle at top, #3a177c 0%, #1a0933 100%); 
            color: #fff; 
            font-family: 'Cairo', sans-serif; 
            min-height: 100vh;
        }

        .navbar { 
            background: rgba(0, 0, 0, 0.4) !important; 
            backdrop-filter: blur(15px); 
            border-bottom: 1px solid rgba(255, 255, 255, 0.1); 
        }

        /* تنسيقات البطاقات والأسعار خليتها هنا عشان تشتغل في كل الصفحات */
        .game-card { 
            background: var(--glass); 
            border-radius: 25px; 
            border: 1px solid rgba(255, 255, 255, 0.1); 
            transition: all 0.4s ease; 
            overflow: hidden;
            backdrop-filter: blur(5px);
        }
        .game-card:hover { 
            transform: translateY(-10px); 
            border-color: var(--cyan-neon);
            box-shadow: 0 10px 30px rgba(0, 212, 255, 0.2);
        }
        .price-tag { 
            background: var(--price-bg); 
            color: #fff; 
            font-weight: 700; 
            border-radius: 12px; 
            padding: 6px 18px; 
            display: inline-block;
        }
        .btn-view { 
            background: linear-gradient(45deg, #5c27bc, #a020f0); 
            color: #fff; border: none; border-radius: 50px; 
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark py-3 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="<?php echo e(route('games.index')); ?>">
            <i class="bi bi-controller me-2"></i> DECEMBER <span style="color: var(--accent-color);">STORE</span>
        </a>
        
        <div class="d-flex align-items-center">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-outline-light btn-sm me-3 rounded-pill">لوحة التحكم</a>
            
            <div class="border border-info rounded-pill px-4 py-1 bg-dark bg-opacity-25">
                 <a href="<?php echo e(route('cart')); ?>" class="text-info fw-bold text-decoration-none">
                    <i class="bi bi-cart3 me-1"></i> السلة (<?php echo e(session('cart') ? count(session('cart')) : 0); ?>)
                 </a>
            </div>
        </div>
    </div>
</nav>


<main class="py-4">
    <?php echo $__env->yieldContent('content'); ?>
</main>

<?php if(session('success')): ?>
    <div class="position-fixed bottom-0 end-0 p-4" style="z-index: 1000">
        <div class="alert alert-info rounded-pill shadow-lg border-0 px-4 py-3 text-dark fw-bold" style="background: var(--cyan-neon);">
            <?php echo e(session('success')); ?>

        </div>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

           <?php /**PATH C:\E-Gamaing\resources\views/layouts/app.blade.php ENDPATH**/ ?>