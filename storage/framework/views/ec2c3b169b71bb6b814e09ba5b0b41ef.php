
         

<?php $__env->startSection('title', 'متجر الألعاب'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* تأثير البطاقات الزجاجي */
    .game-card {
        background: var(--glass);
        border-radius: 25px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        backdrop-filter: blur(5px);
    }
    
    .game-card:hover {
        transform: translateY(-12px) scale(1.02);
        border-color: var(--cyan-neon);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 20px rgba(0, 212, 255, 0.2);
    }

    .card-img-top {
        transition: 0.5s;
        filter: brightness(0.9);
    }
    .game-card:hover .card-img-top {
        filter: brightness(1.1);
    }

    /* ملصق السعر */
    .price-tag {
        background: var(--price-bg);
        color: #fff;
        font-weight: 700;
        border-radius: 12px;
        padding: 6px 18px;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(197, 59, 89, 0.3);
    }

    /* الأزرار المطورة */
    .btn-view {
        background: linear-gradient(45deg, #5c27bc, #a020f0);
        color: #fff;
        border: none;
        border-radius: 50px;
        padding: 10px;
        transition: 0.3s;
    }
    .btn-view:hover {
        background: linear-gradient(45deg, #a020f0, #5c27bc);
        color: #fff;
        box-shadow: 0 0 15px rgba(160, 32, 240, 0.5);
    }

    .btn-outline-info {
        border-color: var(--cyan-neon);
        color: var(--cyan-neon);
    }
    .btn-outline-info:hover {
        background-color: var(--cyan-neon);
        color: #000;
    }

    /* عنوان الصفحة */
    h2.section-title {
        position: relative;
        display: inline-block;
        padding-bottom: 10px;
    }
    h2.section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: var(--cyan-neon);
        border-radius: 2px;
    }
</style>

<div class="container py-5 text-center">
    <h2 class="fw-bold mb-5 section-title">أحدث الألعاب المضافة</h2>
    
    <div class="row text-end">
        <?php $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4 mb-4">
                <div class="game-card h-100 shadow">
                    <?php if($game->image): ?>
                        
                        <img src="<?php echo e(asset($game->image)); ?>" class="card-img-top" style="height: 240px; object-fit: cover;">
                    <?php else: ?>
                        <div style="height: 240px; background: #222; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-image text-secondary fs-1"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body d-flex flex-column p-4">
                        <h4 class="fw-bold mb-3 text-center"><?php echo e($game->title); ?></h4>
                        
                        <div class="text-center mb-4">
                            <div class="price-tag">
                                <?php echo e(number_format((float)$game->price, 2)); ?> <small>ريال</small>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-auto">
                            <a href="<?php echo e(route('games.show', $game->id)); ?>" class="btn btn-view fw-bold">
                                <i class="bi bi-eye me-1"></i> عرض التفاصيل
                            </a>
                            <a href="<?php echo e(route('add.to.cart', $game->id)); ?>" class="btn btn-outline-info rounded-pill py-2 small fw-bold">
                                <i class="bi bi-plus-lg me-1"></i> إضافة للسلة
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E-Gamaing\resources\views/games_index.blade.php ENDPATH**/ ?>