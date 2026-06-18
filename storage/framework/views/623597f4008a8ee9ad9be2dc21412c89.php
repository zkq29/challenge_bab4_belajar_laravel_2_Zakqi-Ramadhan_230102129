


<!DOCTYPE html>
<html lang="id">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">


    
    <title>
        <?php echo $__env->yieldContent('title', 'Toko App'); ?> — <?php echo e(config('app.name')); ?>

    </title>


    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


    <style>
        body {
            background-color: #f8f9fa;
        }


        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
        }


        .sidebar {
            position: sticky;
            top: 1rem;
            height: calc(100vh - 2rem);
            overflow-y: auto;
        }


        .sidebar .nav-link {
            color: #495057;
            border-radius: 8px;
            padding: .5rem .75rem;
            margin-bottom: 2px;
            transition: all .2s;
        }


        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #e7f1ff;
            color: #0d6efd;
        }


        .sidebar .nav-link i {
            margin-right: .5rem;
            width: 18px;
        }


        .content-area {
            min-height: calc(100vh - 56px);
        }
    </style>


    
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>


<body>


    
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
        <div class="container-fluid px-4">


            <a class="navbar-brand" href="<?php echo e(route('admin.dashboard')); ?>">
                <i class="bi bi-bag-heart-fill me-2"></i>
                Toko App
            </a>


            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNav"
            >
                <span class="navbar-toggler-icon"></span>
            </button>


            <div class="collapse navbar-collapse" id="mainNav">


                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a
                            class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>"
                            href="<?php echo e(route('admin.dashboard')); ?>"
                        >
                            <i class="bi bi-speedometer2"></i>
                            Dashboard
                        </a>
                    </li>


                    <li class="nav-item">
                        <a
                            class="nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>"
                            href="<?php echo e(route('products.index')); ?>"
                        >
                            <i class="bi bi-box-seam"></i>
                            Produk
                        </a>
                    </li>


                    <li class="nav-item">
                        <a
                            class="nav-link <?php echo e(request()->routeIs('categories.*') ? 'active' : ''); ?>"
                            href="<?php echo e(route('categories.index')); ?>"
                        >
                            <i class="bi bi-tags"></i>
                            Kategori
                        </a>
                    </li>
                </ul>


                
                <form
                    class="d-flex me-3"
                    action="<?php echo e(route('products.index')); ?>"
                    method="GET"
                >
                    <div class="input-group input-group-sm">
                        <input
                            type="text"
                            class="form-control"
                            name="search"
                            placeholder="Cari produk..."
                            value="<?php echo e(request('search')); ?>"
                        >


                        <button class="btn btn-light" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>


                
                


            </div>
        </div>
    </nav>


    
    <div class="container-fluid px-4 py-4 content-area">


        
        <?php $__currentLoopData = [
            'success' => 'success',
            'error'   => 'danger',
            'info'    => 'info',
            'warning' => 'warning'
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>


            <?php if(session($key)): ?>
                <div
                    class="alert alert-<?php echo e($class); ?> alert-dismissible fade show shadow-sm border-0 mb-3"
                    role="alert"
                >
                    <i class="bi bi-<?php echo e($key === 'success'
                            ? 'check-circle'
                            : ($key === 'error'
                                ? 'x-circle'
                                : ($key === 'warning'
                                    ? 'exclamation-triangle'
                                    : 'info-circle'))); ?> me-2"></i>


                    <?php echo e(session($key)); ?>



                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                    ></button>
                </div>
            <?php endif; ?>


        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


        
        <?php echo $__env->yieldContent('content'); ?>


    </div>


    
    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex justify-content-between align-items-center">


                <span class="text-muted small">
                    &copy; <?php echo e(date('Y')); ?>

                    <?php echo e(config('app.name')); ?>.
                    All rights reserved.
                </span>


                <span class="text-muted small">
                    Laravel <?php echo e(app()->version()); ?>

                    · PHP <?php echo e(PHP_VERSION); ?>

                </span>


            </div>
        </div>
    </footer>


    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    
    <?php echo $__env->yieldPushContent('scripts'); ?>


</body>


</html>
<?php /**PATH C:\laragon\www\belajar_laravel_2\resources\views/layouts/master.blade.php ENDPATH**/ ?>