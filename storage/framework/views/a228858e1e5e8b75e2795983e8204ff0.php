<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Absensi Karyawan</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen p-4">
    <div class="max-w-2xl mx-auto" x-data="attendanceForm()" x-cloak>
        <!-- Header -->
        <div class="text-center mb-8 pt-8">
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                <h1 class="text-3xl font-bold text-indigo-600 mb-2">Sistem Absensi Digital</h1>
                <p class="text-gray-600">Selfie Check-in / Check-out dengan Geolokasi</p>
            </div>
        </div>

        <!-- Main Container -->
        <div class="bg-white rounded-lg shadow-2xl p-6 sm:p-8">
            <!-- Step 1: Employee Verification -->
            <div x-show="currentStep === 1" class="space-y-6">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Langkah 1: Verifikasi Data</h2>
                    <p class="text-gray-600">Masukkan ID Karyawan Anda</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">ID Karyawan</label>
                    <input type="text" 
                        x-model="employeeCode" 
                        @keyup.enter="verifyEmployee"
                        placeholder="Contoh: EMP-001"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-lg"
                    >
                    <p class="text-sm text-gray-500 mt-1">Cari tahu ID Anda dari atasan atau bagian HRD</p>
                </div>

                <button @click="verifyEmployee" 
                    :disabled="!employeeCode || loading"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-400 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md border border-indigo-700/50"
                    style="background-color:#4f46e5;color:#fff;">
                    <span x-show="!loading">Verifikasi ID Karyawan</span>
                    <span x-show="loading">Sedang Memverifikasi...</span>
                </button>

                <!-- Error Message -->
                <div x-show="errorMessage" class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <p class="text-red-700 font-semibold" x-text="errorMessage"></p>
                </div>
            </div>

            <!-- Step 2: Employee Data Display -->
            <div x-show="currentStep === 2" class="space-y-6">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Konfirmasi Data</h2>
                    <p class="text-gray-600">Pastikan data Anda sudah benar</p>
                </div>

                <!-- Employee Info Card -->
                <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-lg p-6 border border-indigo-200">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 font-medium">Nama Lengkap:</span>
                            <span class="text-gray-900 font-semibold" x-text="employee.name"></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 font-medium">ID Karyawan:</span>
                            <span class="text-gray-900 font-semibold" x-text="employee.code"></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-gray-600 font-medium">Departemen:</span>
                            <span class="text-gray-900 font-semibold" x-text="employee.department"></span>
                        </div>
                        <div class="border-t pt-4">
                            <p class="text-sm text-gray-600 mb-2">Jam Absensi Hari Ini:</p>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white rounded p-3">
                                    <p class="text-xs text-gray-500 mb-1">Check-in</p>
                                    <p class="font-semibold text-indigo-600" x-text="attendanceRule.checkin_start_time + ' - ' + attendanceRule.checkin_end_time"></p>
                                </div>
                                <div class="bg-white rounded p-3">
                                    <p class="text-xs text-gray-500 mb-1">Check-out</p>
                                    <p class="font-semibold text-indigo-600" x-text="attendanceRule.checkout_start_time + ' - ' + attendanceRule.checkout_end_time"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Status -->
                <div :class="{
                    'bg-green-50 border-green-200': currentStatus === 'not-checked-in',
                    'bg-blue-50 border-blue-200': currentStatus === 'checked-in',
                    'bg-gray-50 border-gray-200': currentStatus === 'checked-out'
                }" class="rounded-lg p-4 border">
                    <p class="font-semibold" :class="{
                        'text-green-700': currentStatus === 'not-checked-in',
                        'text-blue-700': currentStatus === 'checked-in',
                        'text-gray-700': currentStatus === 'checked-out'
                    }">
                        <span x-show="currentStatus === 'not-checked-in'">✓ Belum Check-in Hari Ini</span>
                        <span x-show="currentStatus === 'checked-in'">✓ Sudah Check-in pada <span x-text="attendanceStatus.checkin_at"></span></span>
                        <span x-show="currentStatus === 'checked-out'">✓ Sudah Check-out pada <span x-text="attendanceStatus.checkout_at"></span></span>
                    </p>
                </div>

                <div class="flex gap-4">
                    <button @click="currentStep = 1" 
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-4 rounded-lg transition duration-200 shadow-sm border border-gray-300">
                        Ubah ID
                    </button>
                    <button @click="initCamera" 
                        :disabled="currentStatus === 'checked-out'"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-400 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md border border-indigo-700/50"
                        style="background-color:#4f46e5;color:#fff;">
                        <span x-show="currentStatus === 'not-checked-in'">Mulai Check-in</span>
                        <span x-show="currentStatus === 'checked-in'">Mulai Check-out</span>
                        <span x-show="currentStatus === 'checked-out'">Sudah Selesai</span>
                    </button>
                </div>

                <!-- Warning Messages -->
                <div x-show="warningMessage" class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <p class="text-yellow-700 font-semibold" x-text="warningMessage"></p>
                </div>
            </div>

            <!-- Step 3: Camera & GPS Capture -->
            <div x-show="currentStep === 3" class="space-y-6">
                <div class="text-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">
                        <span x-show="scanType === 'checkin'">Ambil Foto Check-in</span>
                        <span x-show="scanType === 'checkout'">Ambil Foto Check-out</span>
                    </h2>
                    <p class="text-gray-600">Pastikan GPS Anda sudah diaktifkan</p>
                </div>

                <!-- Camera Container -->
                <div class="relative bg-black rounded-lg overflow-hidden aspect-video sm:aspect-auto sm:h-96 mb-4">
                    <video id="video" class="w-full h-full object-cover" autoplay playsinline muted></video>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="border-4 border-green-500 rounded-full w-40 h-40 sm:w-48 sm:h-48"></div>
                    </div>
                    <!-- GPS Status Indicator -->
                    <div class="absolute top-4 right-4 bg-black bg-opacity-75 rounded-full p-3">
                        <div class="flex items-center gap-2">
                            <div :class="gpsActive ? 'bg-green-500' : 'bg-red-500'" class="w-3 h-3 rounded-full"></div>
                            <span class="text-white text-sm font-semibold">
                                <span x-show="gpsActive">GPS Aktif</span>
                                <span x-show="!gpsActive">GPS Tidak Aktif</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Location Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-sm text-blue-700 font-semibold mb-2">Informasi Lokasi:</p>
                    <div class="space-y-1 text-sm text-blue-600">
                        <p><span class="font-medium">Latitude:</span> <span x-text="latitude || 'Mendeteksi...'"></span></p>
                        <p><span class="font-medium">Longitude:</span> <span x-text="longitude || 'Mendeteksi...'"></span></p>
                        <p><span class="font-medium">Akurasi:</span> <span x-text="accuracy ? accuracy.toFixed(1) + 'm' : 'Mendeteksi...'"></span></p>
                    </div>
                    <p class="text-xs text-blue-600 mt-3 italic" x-show="!gpsActive">⚠️ Toleransi GPS tidak memuaskan, minta pengguna untuk mengaktifkan GPS atau mendekat ke lokasi kantor</p>
                </div>

                <!-- Selfie Preview -->
                <div x-show="selfieImage" class="bg-gray-100 rounded-lg p-4">
                    <p class="text-sm font-medium text-gray-700 mb-2">Preview Foto:</p>
                    <img :src="selfieImage" class="w-full rounded-lg h-64 object-cover">
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    <button @click="capturePhoto" 
                        :disabled="!gpsActive || !latitude"
                        class="flex-1 bg-green-600 hover:bg-green-700 disabled:bg-green-400 text-white font-bold py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center gap-2 shadow-md border border-green-700/50"
                        style="background-color:#16a34a;color:#fff;">
                        <span>📷 Ambil Foto</span>
                    </button>
                    <button @click="resetCamera" 
                        class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-sm border border-gray-500"
                        style="background-color:#9ca3af;color:#fff;">
                        Reset
                    </button>
                </div>

                <!-- Submit Button -->
                <button @click="submitAttendance" 
                    x-show="selfieImage"
                    :disabled="loading"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-indigo-400 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md border border-indigo-700/50"
                    style="background-color:#4f46e5;color:#fff;">
                    <span x-show="!loading">
                        <span x-show="scanType === 'checkin'">Submit Check-in</span>
                        <span x-show="scanType === 'checkout'">Submit Check-out</span>
                    </span>
                    <span x-show="loading">Sedang Memproses...</span>
                </button>

                <!-- Back Button -->
                <button @click="stopCamera; currentStep = 2" 
                    class="w-full bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg transition duration-200 border border-gray-300">
                    Kembali
                </button>

                <!-- Messages -->
                <div x-show="errorMessage" class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <p class="text-red-700 font-semibold" x-text="errorMessage"></p>
                </div>
                <div x-show="successMessage" class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <p class="text-green-700 font-semibold" x-text="successMessage"></p>
                </div>
            </div>

            <!-- Step 4: Success Page -->
            <div x-show="currentStep === 4" class="text-center space-y-6">
                <div class="text-6xl mb-4">
                    <span x-show="successType === 'checkin'">✅</span>
                    <span x-show="successType === 'checkout'">✅</span>
                </div>

                <h2 class="text-3xl font-bold text-green-600">
                    <span x-show="successType === 'checkin'">Check-in Berhasil!</span>
                    <span x-show="successType === 'checkout'">Check-out Berhasil!</span>
                </h2>

                <div class="bg-green-50 border border-green-200 rounded-lg p-6 space-y-3">
                    <div class="text-left">
                        <p class="text-gray-600 text-sm">Nama Karyawan:</p>
                        <p class="text-gray-900 font-semibold text-lg" x-text="employee.name"></p>
                    </div>
                    <div class="text-left border-t pt-3">
                        <p class="text-gray-600 text-sm">Waktu:</p>
                        <p class="text-gray-900 font-semibold text-lg" x-text="successTime"></p>
                    </div>
                    <div class="text-left border-t pt-3" x-show="successType === 'checkin' && isLate">
                        <p class="text-red-600 text-sm font-semibold">⚠️ STATUS TERLAMBAT</p>
                        <p class="text-red-700 font-semibold" x-text="lateMinutes + ' menit terlambat'"></p>
                    </div>
                </div>

                <button @click="currentStep = 2; resetForm()" 
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md border border-indigo-700/50"
                    style="background-color:#4f46e5;color:#fff;">
                    Selesai
                </button>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-gray-600 text-sm mt-8 pb-8">
            <p>© 2025 Sistem Absensi Digital | Version 1.0</p>
            <p class="mt-2">
                <a href="/" class="text-indigo-600 hover:text-indigo-700 font-semibold">← Kembali ke Beranda</a>
            </p>
        </div>
    </div>

    <script>
        function attendanceForm() {
            return {
                currentStep: 1,
                scanType: 'checkin', // 'checkin' or 'checkout'
                employeeCode: '',
                employee: {},
                attendanceRule: {},
                currentStatus: 'not-checked-in',
                attendanceStatus: {},
                
                // Camera & GPS
                video: null,
                canvas: null,
                context: null,
                stream: null,
                selfieImage: null,
                latitude: null,
                longitude: null,
                accuracy: null,
                gpsActive: false,
                gpsWatcher: null,
                
                // UI State
                loading: false,
                errorMessage: '',
                warningMessage: '',
                successMessage: '',
                successType: '',
                successTime: '',
                isLate: false,
                lateMinutes: 0,

                // Methods
                async verifyEmployee() {
                    this.errorMessage = '';
                    this.loading = true;

                    try {
                        const response = await fetch('<?php echo e(route("attendance.api.verify-employee")); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                            },
                            body: JSON.stringify({ employee_id: this.employeeCode })
                        });

                        const data = await response.json();

                        if (!response.ok || !data.success) {
                            this.errorMessage = data.message || 'Verifikasi gagal';
                            return;
                        }

                        this.employee = data.employee;
                        this.attendanceRule = data.attendance_rule;
                        
                        // Get current attendance status
                        await this.getAttendanceStatus();
                        
                        this.currentStep = 2;
                    } catch (error) {
                        this.errorMessage = 'Terjadi kesalahan: ' + error.message;
                    } finally {
                        this.loading = false;
                    }
                },

                async getAttendanceStatus() {
                    try {
                        const response = await fetch('<?php echo e(route("attendance.api.get-status")); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                            },
                            body: JSON.stringify({ employee_id: this.employee.id })
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.currentStatus = data.status;
                            this.attendanceStatus = data;
                            this.scanType = data.status === 'checked-in' ? 'checkout' : 'checkin';
                        }
                    } catch (error) {
                        console.error('Error getting attendance status:', error);
                    }
                },

                initCamera() {
                    this.errorMessage = '';
                    this.successMessage = '';
                    this.selfieImage = null;
                    this.currentStep = 3;
                    
                    setTimeout(() => this.setupCamera(), 100);
                    this.startGpsMonitoring();
                },

                async setupCamera() {
                    try {
                        this.video = document.getElementById('video');
                        this.canvas = document.createElement('canvas');
                        this.context = this.canvas.getContext('2d');

                        const constraints = {
                            video: { 
                                facingMode: 'user',
                                width: { ideal: 1280 },
                                height: { ideal: 720 }
                            },
                            audio: false
                        };

                        // Stop any previous stream to avoid frozen frames
                        if (this.stream) {
                            this.stream.getTracks().forEach(track => track.stop());
                        }

                        this.stream = await navigator.mediaDevices.getUserMedia(constraints);
                        this.video.srcObject = this.stream;
                        this.video.muted = true; // allow autoplay on mobile
                        await this.video.play();
                    } catch (error) {
                        this.errorMessage = 'Tidak dapat mengakses kamera: ' + error.message;
                        this.currentStep = 2;
                    }
                },

                startGpsMonitoring() {
                    if ('geolocation' in navigator) {
                        this.gpsWatcher = navigator.geolocation.watchPosition(
                            (position) => {
                                this.latitude = position.coords.latitude;
                                this.longitude = position.coords.longitude;
                                this.accuracy = position.coords.accuracy;
                                this.gpsActive = true;
                            },
                            (error) => {
                                console.error('GPS Error:', error);
                                this.gpsActive = false;
                                this.warningMessage = 'GPS tidak tersedia atau dinonaktifkan. Harap aktifkan GPS untuk melanjutkan.';
                            },
                            { enableHighAccuracy: true, maximumAge: 5000, timeout: 10000 }
                        );
                    } else {
                        this.errorMessage = 'Geolokasi tidak didukung di browser Anda';
                    }
                },

                stopCamera() {
                    if (this.stream) {
                        this.stream.getTracks().forEach(track => track.stop());
                    }
                    if (this.gpsWatcher) {
                        navigator.geolocation.clearWatch(this.gpsWatcher);
                    }
                },

                capturePhoto() {
                    if (!this.video || !this.latitude) {
                        this.errorMessage = 'Kamera atau GPS tidak siap';
                        return;
                    }

                    // Set canvas size to match video
                    this.canvas.width = this.video.videoWidth;
                    this.canvas.height = this.video.videoHeight;

                    // Draw video frame
                    this.context.drawImage(this.video, 0, 0);

                    // Add timestamp and location overlay
                    this.context.fillStyle = 'rgba(0, 0, 0, 0.7)';
                    this.context.fillRect(0, 0, this.canvas.width, 20);

                    this.context.fillStyle = '#FFFFFF';
                    this.context.font = '12px Arial';
                    const timestamp = new Date().toLocaleString('id-ID');
                    const coords = `${this.latitude.toFixed(6)}, ${this.longitude.toFixed(6)}`;
                    this.context.fillText(`${timestamp} | ${coords}`, 10, 15);

                    // Convert to base64
                    this.selfieImage = this.canvas.toDataURL('image/jpeg', 0.8);
                },

                resetCamera() {
                    this.selfieImage = null;
                    this.errorMessage = '';
                },

                async submitAttendance() {
                    if (!this.selfieImage) {
                        this.errorMessage = 'Harap ambil foto terlebih dahulu';
                        return;
                    }

                    if (!this.latitude || !this.longitude) {
                        this.errorMessage = 'GPS tidak terdeteksi. Harap aktifkan GPS dan coba lagi.';
                        return;
                    }

                    this.loading = true;
                    this.errorMessage = '';

                    try {
                        const endpoint = this.scanType === 'checkin' 
                            ? '<?php echo e(route("attendance.api.check-in")); ?>' 
                            : '<?php echo e(route("attendance.api.check-out")); ?>';

                        const response = await fetch(endpoint, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                            },
                            body: JSON.stringify({
                                employee_id: this.employee.id,
                                latitude: this.latitude,
                                longitude: this.longitude,
                                accuracy: this.accuracy,
                                selfie_image: this.selfieImage
                            })
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            this.errorMessage = data.message || 'Gagal memproses absensi';
                            return;
                        }

                        // Success
                        this.stopCamera();
                        this.successType = this.scanType;
                        this.successTime = data.data?.checkin_time || data.data?.checkout_time || new Date().toLocaleTimeString('id-ID');
                        
                        if (this.scanType === 'checkin' && data.data?.is_late) {
                            this.isLate = true;
                            this.lateMinutes = data.data.late_minutes;
                        }
                        
                        this.currentStep = 4;
                    } catch (error) {
                        this.errorMessage = 'Terjadi kesalahan: ' + error.message;
                    } finally {
                        this.loading = false;
                    }
                },

                resetForm() {
                    this.employeeCode = '';
                    this.employee = {};
                    this.attendanceRule = {};
                    this.selfieImage = null;
                    this.latitude = null;
                    this.longitude = null;
                    this.accuracy = null;
                    this.gpsActive = false;
                    this.errorMessage = '';
                    this.warningMessage = '';
                    this.successMessage = '';
                }
            }
        }
    </script>
</body>
</html>
<?php /**PATH D:\Projects\INSIAMEDIA\resources\views/public/attendance-form.blade.php ENDPATH**/ ?>