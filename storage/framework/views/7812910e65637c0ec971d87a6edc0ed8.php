

<?php $__env->startSection('title', 'Detail Karyawan'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-semibold text-gray-800"><?php echo e($employee->full_name); ?></h2>
                    <p class="text-gray-600"><?php echo e($employee->employee_code); ?></p>
                </div>
                <div class="flex gap-2">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('employee.edit')): ?>
                    <a href="<?php echo e(route('employees.edit', $employee)); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                        <?php if (isset($component)) { $__componentOriginalbb2de5a19350412a96a4922f84030513 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb2de5a19350412a96a4922f84030513 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-icon','data' => ['name' => 'pencil-square','class' => 'w-5 h-5 mr-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'pencil-square','class' => 'w-5 h-5 mr-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb2de5a19350412a96a4922f84030513)): ?>
<?php $attributes = $__attributesOriginalbb2de5a19350412a96a4922f84030513; ?>
<?php unset($__attributesOriginalbb2de5a19350412a96a4922f84030513); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb2de5a19350412a96a4922f84030513)): ?>
<?php $component = $__componentOriginalbb2de5a19350412a96a4922f84030513; ?>
<?php unset($__componentOriginalbb2de5a19350412a96a4922f84030513); ?>
<?php endif; ?>
                        Edit
                    </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('employees.index')); ?>" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg inline-flex items-center">
                        <?php if (isset($component)) { $__componentOriginalbb2de5a19350412a96a4922f84030513 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb2de5a19350412a96a4922f84030513 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-icon','data' => ['name' => 'arrow-path','class' => 'w-5 h-5 mr-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-path','class' => 'w-5 h-5 mr-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb2de5a19350412a96a4922f84030513)): ?>
<?php $attributes = $__attributesOriginalbb2de5a19350412a96a4922f84030513; ?>
<?php unset($__attributesOriginalbb2de5a19350412a96a4922f84030513); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb2de5a19350412a96a4922f84030513)): ?>
<?php $component = $__componentOriginalbb2de5a19350412a96a4922f84030513; ?>
<?php unset($__componentOriginalbb2de5a19350412a96a4922f84030513); ?>
<?php endif; ?>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Personal Info -->
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pribadi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">NIK</label>
                    <p class="text-gray-900"><?php echo e($employee->nik ?: '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">NPWP</label>
                    <p class="text-gray-900"><?php echo e($employee->npwp ?: '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                    <p class="text-gray-900"><?php echo e($employee->email ?: '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Telepon</label>
                    <p class="text-gray-900"><?php echo e($employee->phone ?: '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Tempat, Tanggal Lahir</label>
                    <p class="text-gray-900">
                        <?php if($employee->place_of_birth || $employee->date_of_birth): ?>
                            <?php echo e($employee->place_of_birth ?: '-'); ?><?php echo e($employee->date_of_birth ? ', ' . $employee->date_of_birth->format('d M Y') : ''); ?>

                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Jenis Kelamin</label>
                    <p class="text-gray-900">
                        <?php if($employee->gender === 'male'): ?>
                            Laki-laki
                        <?php elseif($employee->gender === 'female'): ?>
                            Perempuan
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Status Pernikahan</label>
                    <p class="text-gray-900">
                        <?php if($employee->marital_status === 'single'): ?>
                            Lajang
                        <?php elseif($employee->marital_status === 'married'): ?>
                            Menikah
                        <?php elseif($employee->marital_status === 'divorced'): ?>
                            Cerai
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Status</label>
                    <span class="px-2 py-1 text-xs font-semibold rounded-full <?php echo e($employee->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700'); ?>">
                        <?php echo e($employee->is_active ? 'Aktif' : 'Nonaktif'); ?>

                    </span>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-600 mb-1">Alamat</label>
                    <p class="text-gray-900"><?php echo e($employee->address ?: '-'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Employment Info -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Kepegawaian</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Perusahaan</label>
                    <p class="text-gray-900"><?php echo e($employee->company->name ?? '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Departemen</label>
                    <p class="text-gray-900"><?php echo e($employee->department->name ?? '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Posisi</label>
                    <p class="text-gray-900"><?php echo e($employee->position->name ?? '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Lokasi Kantor</label>
                    <p class="text-gray-900"><?php echo e($employee->officeLocation->name ?? '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Tanggal Bergabung</label>
                    <p class="text-gray-900"><?php echo e($employee->join_date ? $employee->join_date->format('d M Y') : '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Status Kepegawaian</label>
                    <p class="text-gray-900">
                        <?php if($employee->employment_status === 'permanent'): ?>
                            Tetap
                        <?php elseif($employee->employment_status === 'contract'): ?>
                            Kontrak
                        <?php elseif($employee->employment_status === 'intern'): ?>
                            Magang
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Gaji Pokok</label>
                    <p class="text-gray-900">Rp <?php echo e(number_format($employee->base_salary, 0, ',', '.')); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Banking Info -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Rekening Bank</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Nama Bank</label>
                    <p class="text-gray-900"><?php echo e($employee->bank_name ?: '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Nama Pemilik Rekening</label>
                    <p class="text-gray-900"><?php echo e($employee->bank_account_name ?: '-'); ?></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-1">Nomor Rekening</label>
                    <p class="text-gray-900"><?php echo e($employee->bank_account_number ?: '-'); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance -->
    <?php if($employee->attendances && $employee->attendances->count() > 0): ?>
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Riwayat Absensi Terakhir</h3>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('attendance.view')): ?>
                <a href="<?php echo e(route('attendances.index', ['employee_id' => $employee->id])); ?>" class="text-blue-600 hover:text-blue-800">
                    Lihat Semua
                </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clock In</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clock Out</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $__currentLoopData = $employee->attendances->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?php echo e($attendance->date ? $attendance->date->format('d M Y') : '-'); ?>

                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?php echo e($attendance->clock_in ? $attendance->clock_in->format('H:i') : '-'); ?>

                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?php echo e($attendance->clock_out ? $attendance->clock_out->format('H:i') : '-'); ?>

                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?php echo e($attendance->officeLocation->name ?? '-'); ?>

                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                <?php if($attendance->status === 'present'): ?> bg-green-100 text-green-800
                                <?php elseif($attendance->status === 'late'): ?> bg-yellow-100 text-yellow-800
                                <?php elseif($attendance->status === 'absent'): ?> bg-red-100 text-red-800
                                <?php else: ?> bg-gray-100 text-gray-800
                                <?php endif; ?>">
                                <?php echo e(ucfirst($attendance->status)); ?>

                            </span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <!-- Notes -->
    <?php if($employee->notes): ?>
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Catatan</h3>
            <p class="text-gray-900 whitespace-pre-line"><?php echo e($employee->notes); ?></p>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\INSIAMEDIA\resources\views/employees/show.blade.php ENDPATH**/ ?>