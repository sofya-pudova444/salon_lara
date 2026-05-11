<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Салон красоты — услуги</title>

    <style>
        body {
            font-family: 'Didot', 'Playfair Display', serif;
            background: #ffffff;
            margin: 0;
            padding: 0;
            color: #2e2e2e;
        }

        h1 {
            text-align: center;
            margin: 50px 0 30px;
            font-size: 48px;
            font-weight: 400;
            color: #1a1a1a;
            letter-spacing: 3px;
            text-transform: uppercase;
            border-bottom: 1px solid #e6e6e6;
            padding-bottom: 20px;
            width: 60%;
            margin-left: auto;
            margin-right: auto;
        }

        .grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 50px;
            padding: 20px 40px 60px;
        }

        .item {
            width: 320px;
            background: #ffffff;
            padding: 30px 25px;
            border-radius: 0;
            border: 1px solid #e8e8e8;
            text-align: center;
            box-shadow: 0 0 0 rgba(0,0,0,0); /* без анимаций */
        }

        img {
            width: 220px;
            height: 220px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #d4af37; /* матовое золото */
            margin-bottom: 20px;
        }

        h2 {
            font-size: 22px;
            margin: 15px 0 10px;
            color: #111111;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        p {
            font-size: 15px;
            color: #4a4a4a;
            margin: 10px 0 20px;
            line-height: 1.6;
            font-family: 'Montserrat', sans-serif;
        }

        .price {
            font-size: 24px;
            font-weight: 600;
            color: #bfa76a; /* мягкое золото */
            border-top: 1px solid #f0f0f0;
            padding-top: 15px;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<h1>Услуги салона красоты</h1>

<div class="grid">
    <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="item">

            <?php if($service->photo): ?>
                <img src="<?php echo e($service->photo); ?>" alt="<?php echo e($service->title); ?>">
            <?php else: ?>
                <img src="https://via.placeholder.com/220x220?text=Нет+фото">
            <?php endif; ?>

            <h2><?php echo e($service->title); ?></h2>
            <p><?php echo e($service->description); ?></p>
            <div class="price"><?php echo e($service->cost); ?> ₽</div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\salon_lara\resources\views/services/index.blade.php ENDPATH**/ ?>