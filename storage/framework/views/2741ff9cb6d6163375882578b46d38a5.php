

<?php $__env->startSection('title', 'سلة المشتريات'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .cart-card { 
        background: rgba(255, 255, 255, 0.05); 
        border-radius: 25px; 
        border: 1px solid rgba(255, 255, 255, 0.1); 
        padding: 30px; 
        backdrop-filter: blur(10px);
    }
    .table { color: #fff; vertical-align: middle; }
    .table thead th { border-bottom: 2px solid rgba(0, 212, 255, 0.3); color: #00d4ff; }
    .qty-input {
        background: rgba(0, 0, 0, 0.3);
        color: #00d4ff;
        border: 1px solid rgba(0, 212, 255, 0.3);
        width: 80px;
        border-radius: 10px;
        text-align: center;
    }
    .btn-checkout { 
        background: linear-gradient(45deg, #00d4ff, #b07cc8); 
        color: #000; 
        font-weight: bold; 
        border: none;
        transition: 0.3s;
    }
    .btn-checkout:hover { transform: scale(1.05); color: #fff; box-shadow: 0 0 20px rgba(0, 212, 255, 0.4); }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold text-info m-0"><i class="bi bi-cart3 me-2"></i> سلة المشتريات</h2>
        <a href="<?php echo e(route('games.index')); ?>" class="btn btn-outline-light rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i> العودة للمتجر
        </a>
    </div>

    <?php if(session('cart') && count(session('cart')) > 0): ?>
        <div class="cart-card shadow-lg animate__animated animate__fadeIn">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr class="text-center">
                            <th class="text-start">اللعبة</th>
                            <th>السعر</th>
                            <th>الكمية</th>
                            <th>الإجمالي</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $total = 0 ?>
                        <?php $__currentLoopData = session('cart'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $details): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php 
                                $price = (float)$details['price'];
                                $quantity = (int)$details['quantity'];
                                $subtotal = $price * $quantity;
                                $total += $subtotal;
                            ?>
                            <tr class="text-center">
                                <td class="text-start">
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo e(asset($details['image'])); ?>" width="60" height="60" class="rounded me-3 shadow-sm" style="object-fit: cover; border: 1px solid rgba(0, 212, 255, 0.2);">
                                        <span class="fw-bold fs-5"><?php echo e($details['title']); ?></span>
                                    </div>
                                </td>
                                <td class="fs-5"><?php echo e(number_format($price, 2)); ?> <small>ريال</small></td>
                                <td>
                                    <form action="<?php echo e(route('update.cart')); ?>" method="POST" class="d-flex justify-content-center">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?php echo e($id); ?>">
                                        <input type="number" name="quantity" value="<?php echo e($quantity); ?>" min="1" class="qty-input py-1" onchange="this.form.submit()">
                                    </form>
                                </td>
                                <td class="text-info fw-bold fs-5"><?php echo e(number_format($subtotal, 2)); ?> <small>ريال</small></td>
                                <td>
                                    <form action="<?php echo e(route('remove.from.cart')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="id" value="<?php echo e($id); ?>">
                                        <button type="submit" class="btn btn-link text-danger p-0"><i class="bi bi-trash3 fs-4"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div class="row mt-5 align-items-center">
                <div class="col-md-6 text-white-50">
                    <i class="bi bi-info-circle me-1"></i> يتم تحديث الإجمالي تلقائياً عند تغيير الكمية.
                </div>
                <div class="col-md-6 text-md-end">
                    <h3 class="mb-4">المجموع النهائي: <span class="text-info fw-bold fs-1 ms-2"><?php echo e(number_format($total, 2)); ?> ريال</span></h3>
                    <button class="btn btn-checkout btn-lg px-5 py-3 rounded-pill shadow">إتمام عملية الدفع <i class="bi bi-credit-card ms-2"></i></button>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <div class="text-white-50 mb-4" style="font-size: 6rem; opacity: 0.3;">
                <i class="bi bi-cart-x"></i>
            </div>
            <h3 class="mb-4">سلتك فارغة حالياً!</h3>
            <p class="mb-4 text-light opacity-75">يبدو أنك لم تختر مغامرتك القادمة بعد..</p>
            <a href="<?php echo e(route('games.index')); ?>" class="btn btn-info btn-lg rounded-pill px-5 shadow fw-bold text-dark">
                 ابدأ التسوق الآن
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E-Gamaing\resources\views/cart.blade.php ENDPATH**/ ?>