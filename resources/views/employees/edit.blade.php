@extends('layouts.app')

@section('title', 'Edit Karyawan')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-800">Edit Data Karyawan</h2>
    </div>

    <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data" class="p-6"
        x-data="employeeForm()" x-init="init()">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="company_id" class="block text-sm font-medium text-gray-700 mb-2">Perusahaan <span class="text-red-600">*</span></label>
                <select id="company_id" name="company_id" required x-model="selectedCompany" @change="loadOfficeLocations()"
                    class="w-full px-4 py-2 border @error('company_id') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih Perusahaan --</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" @selected(old('company_id', $employee->company_id) == $company->id)>{{ $company->name }}</option>
                    @endforeach
                </select>
                @error('company_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span class="text-red-600">*</span></label>
                <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $employee->full_name) }}" placeholder="Nama lengkap" required
                    class="w-full px-4 py-2 border @error('full_name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('full_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kode Karyawan</label>
                <input type="text" value="{{ $employee->employee_code }}" disabled class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600">
            </div>

            <div>
                <label for="nik" class="block text-sm font-medium text-gray-700 mb-2">NIK</label>
                <input type="text" id="nik" name="nik" value="{{ old('nik', $employee->nik) }}" placeholder="Nomor induk kependudukan"
                    class="w-full px-4 py-2 border @error('nik') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('nik')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="npwp" class="block text-sm font-medium text-gray-700 mb-2">NPWP</label>
                <input type="text" id="npwp" name="npwp" value="{{ old('npwp', $employee->npwp) }}" placeholder="Nomor NPWP"
                    class="w-full px-4 py-2 border @error('npwp') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('npwp')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}" placeholder="email@example.com"
                    class="w-full px-4 py-2 border @error('email') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}" placeholder="08123456789"
                    class="w-full px-4 py-2 border @error('phone') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('phone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="place_of_birth" class="block text-sm font-medium text-gray-700 mb-2">Tempat Lahir</label>
                <input type="text" id="place_of_birth" name="place_of_birth" value="{{ old('place_of_birth', $employee->place_of_birth) }}" placeholder="Kota"
                    class="w-full px-4 py-2 border @error('place_of_birth') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('place_of_birth')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="date_of_birth" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', optional($employee->date_of_birth)->format('Y-m-d')) }}"
                    class="w-full px-4 py-2 border @error('date_of_birth') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('date_of_birth')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="gender" class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin</label>
                <select id="gender" name="gender"
                    class="w-full px-4 py-2 border @error('gender') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih --</option>
                    <option value="male" @selected(old('gender', $employee->gender) === 'male')>Laki-laki</option>
                    <option value="female" @selected(old('gender', $employee->gender) === 'female')>Perempuan</option>
                </select>
                @error('gender')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="marital_status" class="block text-sm font-medium text-gray-700 mb-2">Status Pernikahan <span class="text-red-600">*</span></label>
                <select id="marital_status" name="marital_status" required
                    class="w-full px-4 py-2 border @error('marital_status') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih --</option>
                    <option value="single" @selected(old('marital_status', $employee->marital_status) === 'single')>Lajang</option>
                    <option value="married" @selected(old('marital_status', $employee->marital_status) === 'married')>Menikah</option>
                    <option value="divorced" @selected(old('marital_status', $employee->marital_status) === 'divorced')>Cerai</option>
                </select>
                @error('marital_status')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="department_id" class="block text-sm font-medium text-gray-700 mb-2">Departemen</label>
                <select id="department_id" name="department_id"
                    class="w-full px-4 py-2 border @error('department_id') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih Departemen --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" @selected(old('department_id', $employee->department_id) == $dept->id)>{{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="position_id" class="block text-sm font-medium text-gray-700 mb-2">Posisi</label>
                <select id="position_id" name="position_id"
                    class="w-full px-4 py-2 border @error('position_id') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih Posisi --</option>
                    @foreach($positions as $pos)
                        <option value="{{ $pos->id }}" @selected(old('position_id', $employee->position_id) == $pos->id)>{{ $pos->name }}</option>
                    @endforeach
                </select>
                @error('position_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="office_location_id" class="block text-sm font-medium text-gray-700 mb-2">Lokasi Kantor</label>
                <select id="office_location_id" name="office_location_id" x-ref="officeLocationSelect"
                    class="w-full px-4 py-2 border @error('office_location_id') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih Lokasi --</option>
                    <template x-for="location in officeLocations" :key="location.id">
                        <option :value="location.id" :selected="location.id == '{{ old('office_location_id', $employee->office_location_id) }}'" x-text="location.name"></option>
                    </template>
                </select>
                @error('office_location_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="join_date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal Bergabung <span class="text-red-600">*</span></label>
                <input type="date" id="join_date" name="join_date" value="{{ old('join_date', $employee->join_date?->format('Y-m-d')) }}" required
                    class="w-full px-4 py-2 border @error('join_date') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('join_date')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="employment_status" class="block text-sm font-medium text-gray-700 mb-2">Status Karyawan <span class="text-red-600">*</span></label>
                <select id="employment_status" name="employment_status" required
                    class="w-full px-4 py-2 border @error('employment_status') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Pilih Status --</option>
                    <option value="permanent" @selected(old('employment_status', $employee->employment_status) === 'permanent')>Tetap</option>
                    <option value="contract" @selected(old('employment_status', $employee->employment_status) === 'contract')>Kontrak</option>
                    <option value="intern" @selected(old('employment_status', $employee->employment_status) === 'intern')>Magang</option>
                </select>
                @error('employment_status')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="base_salary" class="block text-sm font-medium text-gray-700 mb-2">Gaji Pokok <span class="text-red-600">*</span></label>
                <input type="number" min="0" step="0.01" id="base_salary" name="base_salary" value="{{ old('base_salary', $employee->base_salary) }}" placeholder="0"
                    class="w-full px-4 py-2 border @error('base_salary') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                @error('base_salary')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Bank</label>
                <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}" placeholder="Nama bank"
                    class="w-full px-4 py-2 border @error('bank_name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('bank_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="bank_account_name" class="block text-sm font-medium text-gray-700 mb-2">Nama Pemilik Rekening</label>
                <input type="text" id="bank_account_name" name="bank_account_name" value="{{ old('bank_account_name', $employee->bank_account_name) }}" placeholder="Nama di rekening"
                    class="w-full px-4 py-2 border @error('bank_account_name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('bank_account_name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="bank_account_number" class="block text-sm font-medium text-gray-700 mb-2">Nomor Rekening</label>
                <input type="text" id="bank_account_number" name="bank_account_number" value="{{ old('bank_account_number', $employee->bank_account_number) }}" placeholder="0123456789"
                    class="w-full px-4 py-2 border @error('bank_account_number') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('bank_account_number')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Alamat</label>
                <textarea id="address" name="address" rows="3" placeholder="Alamat lengkap"
                    class="w-full px-4 py-2 border @error('address') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('address', $employee->address) }}</textarea>
                @error('address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Catatan tambahan"
                    class="w-full px-4 py-2 border @error('notes') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes', $employee->notes) }}</textarea>
                @error('notes')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center space-x-3 md:col-span-2">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="h-5 w-5 text-blue-600 border-gray-300 rounded" @checked(old('is_active', $employee->is_active))>
                <label for="is_active" class="text-sm font-medium text-gray-700">Aktif</label>
            </div>
        </div>

        <div class="flex gap-4 mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="check" class="w-5 h-5 mr-2" />
                Update
            </button>
            <a href="{{ route('employees.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg inline-flex items-center">
                <x-app-icon name="x-mark" class="w-5 h-5 mr-2" />
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    function employeeForm() {
        return {
            selectedCompany: '{{ old('company_id', $employee->company_id) }}',
            officeLocations: [],
            
            async loadOfficeLocations() {
                if (!this.selectedCompany) {
                    this.officeLocations = [];
                    return;
                }
                
                try {
                    const response = await fetch(`/api/employees/office-locations/${this.selectedCompany}`);
                    if (response.ok) {
                        this.officeLocations = await response.json();
                        console.log('Office locations loaded:', this.officeLocations);
                    } else {
                        console.error('Failed to load office locations:', response.status);
                    }
                } catch (error) {
                    console.error('Error loading office locations:', error);
                    this.officeLocations = [];
                }
            },
            
            init() {
                // Load office locations if company is already selected
                if (this.selectedCompany) {
                    this.loadOfficeLocations();
                }
            }
        }
    }
</script>
@endsection
