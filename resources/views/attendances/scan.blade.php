@extends('layouts.app')

@section('title', 'Scan QR Attendance')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Page Header -->
    <div class="text-center">
        <h1 class="text-2xl font-bold text-gray-900">Scan QR Code</h1>
        <p class="mt-2 text-sm text-gray-600">Scan QR Code untuk absensi</p>
    </div>

    <!-- QR Scanner Card -->
    <div class="card" x-data="qrScanner()">
        <div class="p-6">
            <!-- Employee Code Input -->
            <div class="mb-4">
                <label class="form-label">Kode Karyawan</label>
                <input 
                    type="text" 
                    x-model="employeeCode" 
                    class="form-input" 
                    placeholder="Masukkan kode karyawan Anda"
                    :disabled="loading"
                >
            </div>

            <!-- Location Info -->
            <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg" x-show="session">
                <p class="text-sm text-gray-600 mb-2">Lokasi QR Session:</p>
                <p class="text-lg font-semibold text-gray-900" x-text="sessionLocation"></p>
                <p class="text-sm text-gray-600 mt-1">Radius: <span x-text="sessionRadius"></span> meter</p>
            </div>

            <!-- Action Selection -->
            <div class="mb-4">
                <label class="form-label">Tipe Absensi</label>
                <div class="flex space-x-4">
                    <label class="flex items-center">
                        <input type="radio" x-model="action" value="checkin" class="mr-2">
                        <span>Check-In</span>
                    </label>
                    <label class="flex items-center">
                        <input type="radio" x-model="action" value="checkout" class="mr-2">
                        <span>Check-Out</span>
                    </label>
                </div>
            </div>

            <!-- Camera View -->
            <div class="mb-4">
                <div class="relative bg-black rounded-lg overflow-hidden" style="height: 400px;">
                    <video 
                        x-ref="video" 
                        class="w-full h-full object-cover"
                        autoplay 
                        playsinline
                    ></video>
                    
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="border-2 border-primary-500 rounded-lg" style="width: 250px; height: 250px;"></div>
                    </div>

                    <!-- Loading Overlay -->
                    <div x-show="loading" class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                        <div class="text-white text-center">
                            <svg class="animate-spin h-10 w-10 mx-auto mb-2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <p>Processing...</p>
                        </div>
                    </div>
                </div>

                <!-- GPS Status -->
                <div class="mt-2 text-sm" :class="gpsReady ? 'text-green-600' : 'text-yellow-600'">
                    <template x-if="gpsReady">
                        <span>✓ GPS Ready (Accuracy: <span x-text="accuracy"></span>m)</span>
                    </template>
                    <template x-if="!gpsReady">
                        <span>⏳ Waiting for GPS...</span>
                    </template>
                </div>
            </div>

            <!-- Manual QR Input (fallback) -->
            <div class="mb-4">
                <label class="form-label">Atau Masukkan Kode QR Manual</label>
                <div class="flex space-x-2">
                    <input 
                        type="text" 
                        x-model="manualQrCode" 
                        class="form-input flex-1" 
                        placeholder="Masukkan kode QR"
                        :disabled="loading"
                    >
                    <button 
                        @click="processManualQr()" 
                        class="btn-primary inline-flex items-center"
                        :disabled="loading || !manualQrCode || !employeeCode"
                    >
                        <x-app-icon name="check" class="w-5 h-5 mr-2" />
                        Submit
                    </button>
                </div>
            </div>

            <!-- Status Messages -->
            <div x-show="successMessage" class="alert-success" x-text="successMessage"></div>
            <div x-show="errorMessage" class="alert-error" x-text="errorMessage"></div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/@zxing/library@latest"></script>
<script>
function qrScanner() {
    return {
        employeeCode: '',
        action: 'checkin',
        manualQrCode: '',
        loading: false,
        gpsReady: false,
        latitude: null,
        longitude: null,
        accuracy: null,
        successMessage: '',
        errorMessage: '',
        codeReader: null,
        session: null,
        sessionLocation: '',
        sessionRadius: 0,
        
        init() {
            this.startCamera();
            this.startGpsMonitoring();
        },
        
        async startCamera() {
            try {
                this.codeReader = new ZXing.BrowserQRCodeReader();
                const videoElement = this.$refs.video;
                
                this.codeReader.decodeFromVideoDevice(undefined, videoElement, (result, err) => {
                    if (result) {
                        this.processQrCode(result.text);
                    }
                });
            } catch (err) {
                console.error('Camera error:', err);
                this.errorMessage = 'Tidak dapat mengakses kamera. Gunakan input manual.';
            }
        },
        
        startGpsMonitoring() {
            if (navigator.geolocation) {
                // Get initial position
                navigator.geolocation.getCurrentPosition(
                    (position) => this.updateLocation(position),
                    (error) => this.handleGpsError(error),
                    { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
                );
                
                // Watch position continuously
                navigator.geolocation.watchPosition(
                    (position) => this.updateLocation(position),
                    (error) => console.warn('Watch GPS error:', error),
                    { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
                );
            } else {
                this.errorMessage = 'Browser tidak mendukung GPS.';
            }
        },
        
        updateLocation(position) {
            this.latitude = position.coords.latitude;
            this.longitude = position.coords.longitude;
            this.accuracy = position.coords.accuracy.toFixed(2);
            this.gpsReady = true;
        },
        
        handleGpsError(error) {
            console.warn('GPS error:', error);
            // Tetap izinkan scan tapi informasikan user
            this.errorMessage = 'GPS tidak tersedia. Pastikan izin lokasi sudah diberikan dan jalankan dengan HTTPS/localhost.';
        },
        
        calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371000; // Earth radius in meters
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = 
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c;
        },
        
        async processQrCode(qrCode) {
            if (this.loading) return;
            
            this.successMessage = '';
            this.errorMessage = '';
            
            if (!this.employeeCode) {
                this.errorMessage = 'Masukkan kode karyawan terlebih dahulu.';
                return;
            }
            
            // Validate QR code first to get session info
            try {
                const validateResponse = await fetch('{{ route("api.validate-qr") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ qr_code: qrCode })
                });
                
                const validateData = await validateResponse.json();
                
                if (!validateData.success) {
                    this.errorMessage = validateData.message;
                    return;
                }
                
                this.session = validateData.session;
                this.sessionLocation = validateData.session.location.name;
                this.sessionRadius = validateData.session.location.radius_meters;
                
                // Check GPS location
                if (!this.gpsReady || this.latitude === null || this.longitude === null) {
                    this.errorMessage = 'Menunggu GPS... Pastikan GPS sudah aktif dan izin lokasi sudah diberikan.';
                    return;
                }
                
                // Calculate distance to office location
                const distance = this.calculateDistance(
                    this.latitude,
                    this.longitude,
                    validateData.session.location.latitude,
                    validateData.session.location.longitude
                );
                
                if (distance > validateData.session.location.radius_meters) {
                    this.errorMessage = `Anda berada di luar radius kantor. Jarak: ${distance.toFixed(0)} meter, Radius: ${validateData.session.location.radius_meters} meter.`;
                    return;
                }
            } catch (error) {
                console.error('Validation error:', error);
                this.errorMessage = 'Gagal memvalidasi QR Code.';
                return;
            }
            
            this.loading = true;
            
            try {
                const response = await fetch('{{ route("attendance.process-scan") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        qr_code: qrCode,
                        employee_code: this.employeeCode,
                        latitude: this.latitude,
                        longitude: this.longitude,
                        accuracy: this.accuracy,
                        action: this.action
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    this.successMessage = data.message;
                    this.employeeCode = '';
                    this.manualQrCode = '';
                } else {
                    this.errorMessage = data.message;
                }
            } catch (error) {
                console.error('Error:', error);
                this.errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
            } finally {
                this.loading = false;
            }
        },
        
        processManualQr() {
            if (this.manualQrCode) {
                this.processQrCode(this.manualQrCode);
            }
        }
    }
}
</script>
@endpush
@endsection
