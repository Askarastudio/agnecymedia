

<?php $__env->startSection('title', 'Edit Aturan Absensi'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Edit Aturan Absensi - <?php echo e($attendanceRule->department->name); ?></h2>
        </div>

        <form action="<?php echo e(route('attendance-rules.update', $attendanceRule)); ?>" method="POST" class="p-6 space-y-6">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>

            <!-- Department Display (Read-only) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Departemen</label>
                <div class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700">
                    <?php echo e($attendanceRule->department->name); ?>

                </div>
            </div>

            <!-- Check-in Times -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Waktu Check-in</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="checkin_start_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Mulai <span class="text-red-500">*</span></label>
                        <input type="time" name="checkin_start_time" id="checkin_start_time" 
                            value="<?php echo e(old('checkin_start_time', $attendanceRule->checkin_start_time)); ?>" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent <?php $__errorArgs = ['checkin_start_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['checkin_start_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="checkin_end_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Berakhir <span class="text-red-500">*</span></label>
                        <input type="time" name="checkin_end_time" id="checkin_end_time" 
                            value="<?php echo e(old('checkin_end_time', $attendanceRule->checkin_end_time)); ?>" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent <?php $__errorArgs = ['checkin_end_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['checkin_end_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <p class="text-sm text-gray-500 mt-2">Karyawan yang check-in setelah jam berakhir akan otomatis ditandai sebagai "Terlambat"</p>
            </div>

            <!-- Check-out Times -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Waktu Check-out</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="checkout_start_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Mulai <span class="text-red-500">*</span></label>
                        <input type="time" name="checkout_start_time" id="checkout_start_time" 
                            value="<?php echo e(old('checkout_start_time', $attendanceRule->checkout_start_time)); ?>" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent <?php $__errorArgs = ['checkout_start_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['checkout_start_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label for="checkout_end_time" class="block text-sm font-medium text-gray-700 mb-2">Waktu Berakhir <span class="text-red-500">*</span></label>
                        <input type="time" name="checkout_end_time" id="checkout_end_time" 
                            value="<?php echo e(old('checkout_end_time', $attendanceRule->checkout_end_time)); ?>" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent <?php $__errorArgs = ['checkout_end_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__errorArgs = ['checkout_end_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>

            <!-- GPS Settings -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengaturan GPS</h3>
                <div class="space-y-4">
                    <div>
                        <label class="flex items-center gap-3">
                            <input type="checkbox" name="require_gps" value="1" <?php if(old('require_gps', $attendanceRule->require_gps)): echo 'checked'; endif; ?> class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="text-gray-700 font-medium">Wajib Gunakan GPS</span>
                        </label>
                        <p class="text-sm text-gray-500 ml-7 mt-1">Tolak absensi jika GPS tidak diaktifkan atau di luar radius</p>
                    </div>

                    <div>
                        <label for="gps_radius_meters" class="block text-sm font-medium text-gray-700 mb-2">Radius Lokasi (meter) <span class="text-red-500">*</span></label>
                        <input type="number" name="gps_radius_meters" id="gps_radius_meters" 
                            value="<?php echo e(old('gps_radius_meters', $attendanceRule->gps_radius_meters)); ?>" 
                            min="10" max="10000" step="10"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent <?php $__errorArgs = ['gps_radius_meters'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <p class="text-sm text-gray-500 mt-1">Jarak maksimal dari kantor untuk absensi diterima</p>
                        <?php $__errorArgs = ['gps_radius_meters'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
            </div>

            <!-- Selfie Settings -->
            <div class="border-t pt-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengaturan Foto Selfie</h3>
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="require_selfie" value="1" <?php if(old('require_selfie', $attendanceRule->require_selfie)): echo 'checked'; endif; ?> class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <span class="text-gray-700 font-medium">Wajib Upload Foto Selfie</span>
                </label>
                <p class="text-sm text-gray-500 ml-7 mt-1">Karyawan harus mengambil foto selfie saat absensi</p>
            </div>

            <!-- Status -->
            <div class="border-t pt-6">
                <label class="flex items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" <?php if(old('is_active', $attendanceRule->is_active)): echo 'checked'; endif; ?> class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <span class="text-gray-700 font-medium">Aktif</span>
                </label>
                <p class="text-sm text-gray-500 ml-7 mt-1">Aturan ini berlaku untuk absensi karyawan</p>
            </div>

            <!-- Buttons: sticky footer so the submit is always visible -->
            <div class="sticky bottom-0 left-0 right-0 pt-6 border-t bg-white mt-4 z-10 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <a href="<?php echo e(route('attendance-rules.index')); ?>" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">Batal</a>
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium shadow" aria-label="Simpan perubahan aturan absensi">Perbarui Aturan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\INSIAMEDIA\resources\views/attendance-rules/edit.blade.php ENDPATH**/ ?>