

<?php $__env->startSection('title', 'Daftar Inventaris'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Daftar Inventaris</h2>
        <a href="<?php echo e(route('inventory.create')); ?>" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Tambah Item
        </a>
    </div>

    <?php if($inventories->count() > 0): ?>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2 text-left">Nama</th>
                        <th class="px-4 py-2 text-left">Kategori</th>
                        <th class="px-4 py-2 text-left">Jumlah</th>
                        <th class="px-4 py-2 text-left">Lokasi</th>
                        <th class="px-4 py-2 text-left">Harga</th>
                        <th class="px-4 py-2 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $inventories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-2"><?php echo e($item->name); ?></td>
                        <td class="px-4 py-2"><?php echo e($item->category); ?></td>
                        <td class="px-4 py-2"><?php echo e($item->quantity); ?></td>
                        <td class="px-4 py-2"><?php echo e($item->location); ?></td>
                        <td class="px-4 py-2"><?php echo e($item->price ? 'Rp ' . number_format($item->price, 0, ',', '.') : '-'); ?></td>
                        <td class="px-4 py-2">
                            <a href="<?php echo e(route('inventory.edit', $item)); ?>" class="text-blue-600 hover:underline mr-3">Edit</a>
                            <form action="<?php echo e(route('inventory.destroy', $item)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <?php echo e($inventories->links()); ?>

        </div>
    <?php else: ?>
        <p class="text-gray-500 text-center py-8">Belum ada data inventaris. Silakan tambah item baru.</p>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\kxkl_\Downloads\laravel\resources\views/inventory/index.blade.php ENDPATH**/ ?>