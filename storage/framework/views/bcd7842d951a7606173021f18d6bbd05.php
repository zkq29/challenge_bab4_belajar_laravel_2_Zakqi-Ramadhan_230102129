<?php $__env->startSection('title', 'Daftar Produk'); ?>


<?php $__env->startPush('styles'); ?>
<style>
    .product-card:hover {
        transform: translateY(-3px);
        transition: .2s;
    }
</style>
<?php $__env->stopPush(); ?>


<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-box-seam text-primary me-2"></i>
            Daftar Produk
        </h4>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="<?php echo e(route('admin.dashboard')); ?>">
                        Dashboard
                    </a>
                </li>

                <li class="breadcrumb-item active">
                    Produk
                </li>
            </ol>
        </nav>
    </div>

    <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>
        Tambah Produk
    </a>
</div>


<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body">
        <form
            method="GET"
            action="<?php echo e(route('products.index')); ?>"
 class="row g-2"
        >
            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama produk..."
                    value="<?php echo e(request('search')); ?>"
                >
            </div>

            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">
                        Semua Kategori
                    </option>

                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option
                            value="<?php echo e($cat->id); ?>"
                            <?php echo e(request('category_id') == $cat->id ? 'selected' : ''); ?>

                        >
                            <?php echo e($cat->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>
            </div>
<div class="col-md-2">
                <a
                    href="<?php echo e(route('products.index')); ?>"
                    class="btn btn-outline-secondary w-100"
                >
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>


<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body p-0">

        <div class="table-responsive">
            <table
                class="table table-hover mb-0"
                style="font-size:.88rem;"
            >
                <thead style="background:#f8fafc;">
                    <tr>
                        <th class="px-4 py-3 border-0">#</th>
                        <th class="py-3 border-0">Produk</th>
                        <th class="py-3 border-0">Kategori</th>
                        <th class="py-3 border-0 text-end">Harga</th>
                        <th class="py-3 border-0 text-center">Stok</th>
                        <th class="py-3 border-0 text-center">Status</th>
                        <th class="py-3 border-0 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
 <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4 py-3 text-muted">
                                <?php echo e($products->firstItem() + $loop->index); ?>

                            </td>

                            <td class="py-3">
                                <div class="d-flex align-items-center gap-3">

                                    <?php if($product->image): ?>
                                        <img
                                            src="<?php echo e(asset('storage/' . $product->image)); ?>"
                                            class="rounded-2 border"
                                            style="width:44px; height:44px; object-fit:cover;"
                                        >
                                    <?php else: ?>
                                        <div
                                            class="rounded-2 bg-light border d-flex align-items-center justify-content-center"
                                            style="width:44px; height:44px;"
                                        >
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>

                                    <div>
                                        <div class="fw-semibold">
                                            <?php echo e($product->name); ?>

                                        </div>

                                        <?php if($product->is_featured): ?>
                                            <span
                                                class="badge bg-warning text-dark"
                                                style="font-size:.7rem;"
                                            >
                                                ⭐ Featured
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </td>
<td class="py-3">
                                <span class="badge bg-light text-dark border">
                                    <?php echo e($product->category->name ?? '-'); ?>

                                </span>
                            </td>

                            <td class="py-3 text-end fw-semibold">
                                <?php echo e($product->formatted_price); ?>

                            </td>

                            <td class="py-3 text-center">
                                <span
                                    class="badge <?php echo e($product->stock === 0
                                            ? 'bg-danger'
                                            : ($product->stock <= 5
                                                ? 'bg-warning text-dark'
                                                : 'bg-success')); ?>"
                                >
                                    <?php echo e($product->stock); ?>

                                </span>
                            </td>
<td class="py-3 text-center">
                                
                                <span class="badge bg-<?php echo e($product->status->color()); ?>">
                                    <?php echo e($product->status->label()); ?>

                                </span>
                            </td>

                            <td class="py-3 text-center">
                                <div class="d-flex justify-content-center gap-1">

                                    <a
                                        href="<?php echo e(route('products.show', $product)); ?>"
                                        class="btn btn-sm btn-outline-info"
                                        title="Detail"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a
                                        href="<?php echo e(route('products.edit', $product)); ?>"
                                        class="btn btn-sm btn-outline-warning"
                                        title="Edit"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form
                                        action="<?php echo e(route('products.destroy', $product)); ?>"
                                        method="POST"
                                        onsubmit="return confirm('Hapus produk \'<?php echo e(addslashes($product->name)); ?>\'?')"
                                    >
<?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td
                                colspan="7"
                                class="text-center py-5 text-muted"
                            >
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>

                                <div class="fw-semibold">
                                    Tidak ada produk ditemukan
                                </div>

                                <?php if(request('search')): ?>
                                    <div class="small mt-1">
                                        Tidak ada hasil untuk
 "<strong><?php echo e(request('search')); ?></strong>"
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    
    <?php if($products->hasPages()): ?>
        <div
            class="card-footer bg-white border-top d-flex justify-content-between align-items-center py-3 px-4"
        >
            <div class="text-muted small">
                Menampilkan
                <strong><?php echo e($products->firstItem()); ?></strong>
                –
                <strong><?php echo e($products->lastItem()); ?></strong>

                dari

                <strong><?php echo e($products->total()); ?></strong>
                produk
            </div>

            <?php echo e($products->links('pagination::bootstrap-5')); ?>

        </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Auto-hide alert setelah 4 detik
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            bootstrap.Alert.getOrCreateInstance(el).close();
        });
    }, 4000);
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\belajar_laravel_2\resources\views/products/index.blade.php ENDPATH**/ ?>