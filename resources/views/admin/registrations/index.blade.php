@extends('layouts.admin')

@section('title', 'Pendaftaran - Admin')
@section('page-title', 'Pendaftaran')
@section('page-subtitle', $registrations->total() . ' pendaftaran ditemukan')

@section('content')
<div class="p-6">
    <!-- Alert Messages -->
    @if(session('success'))
    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg flex items-center gap-3">
        <i class="fas fa-check-circle text-green-500"></i>
        <span class="text-green-700">{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="ml-auto text-green-500 hover:text-green-700">
            <i class="fas fa-times"></i>
        </button>
    </div>
    @endif

    <!-- Filter Tabs -->
    <div class="bg-white rounded-lg shadow-sm mb-6">
        <div class="border-b border-gray-200 overflow-x-auto">
            <nav class="flex -mb-px min-w-max">
                <a href="{{ route('admin.registrations.index') }}" 
                   class="{{ !request('status') ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} 
                          py-2 sm:py-3 px-3 sm:px-6 border-b-2 font-medium text-xs sm:text-sm transition-colors whitespace-nowrap">
                    <i class="fas fa-list mr-1 sm:mr-2 hidden sm:inline"></i>Semua
                </a>
                <a href="{{ route('admin.registrations.index', ['status' => 'submitted']) }}" 
                   class="{{ request('status') == 'submitted' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} 
                          py-2 sm:py-3 px-3 sm:px-6 border-b-2 font-medium text-xs sm:text-sm transition-colors whitespace-nowrap">
                    <i class="fas fa-clock mr-1 sm:mr-2 hidden sm:inline"></i>Verifikasi
                </a>
                <a href="{{ route('admin.registrations.index', ['status' => 'verified']) }}" 
                   class="{{ request('status') == 'verified' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} 
                          py-2 sm:py-3 px-3 sm:px-6 border-b-2 font-medium text-xs sm:text-sm transition-colors whitespace-nowrap">
                    <i class="fas fa-check-circle mr-1 sm:mr-2 hidden sm:inline"></i>Verified
                </a>
                <a href="{{ route('admin.registrations.index', ['status' => 'rejected']) }}" 
                   class="{{ request('status') == 'rejected' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} 
                          py-2 sm:py-3 px-3 sm:px-6 border-b-2 font-medium text-xs sm:text-sm transition-colors whitespace-nowrap">
                    <i class="fas fa-times-circle mr-1 sm:mr-2 hidden sm:inline"></i>Ditolak
                </a>
            </nav>
        </div>
        
        <!-- Filter Form -->
        <div class="p-3 sm:p-4 border-b border-gray-200">
            <form method="GET" action="{{ route('admin.registrations.index') }}" class="flex flex-col sm:flex-row gap-3 sm:gap-4">
                <div class="flex-1 w-full sm:max-w-md">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari nama, NIK, atau email..." 
                           class="w-full px-3 sm:px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                </div>
                <div class="flex gap-2 sm:gap-3 w-full sm:w-auto">
                    <button type="submit" class="flex-1 sm:flex-none px-3 sm:px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                        <i class="fas fa-search mr-1 sm:mr-2"></i>Cari
                    </button>
                    <a href="{{ route('admin.registrations.index') }}" 
                       class="flex-1 sm:flex-none px-3 sm:px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm font-medium">
                        <i class="fas fa-redo mr-1 sm:mr-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm p-3 sm:p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm text-gray-600">Total Pendaftar</p>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800">{{ $registrations->total() }}</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-sm sm:text-base"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-3 sm:p-4 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm text-gray-600">Menunggu Verifikasi</p>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800">{{ $stats['submitted'] }}</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-yellow-600 text-sm sm:text-base"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-3 sm:p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm text-gray-600">Diverifikasi</p>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800">{{ $stats['verified'] }}</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 text-sm sm:text-base"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-3 sm:p-4 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs sm:text-sm text-gray-600">Ditolak</p>
                    <p class="text-xl sm:text-2xl font-bold text-gray-800">{{ $stats['rejected'] }}</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-times-circle text-red-600 text-sm sm:text-base"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($registrations as $registration)
                        <tr class="table-row-hover hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $registrations->firstItem() + $loop->index }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-user text-gray-500"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $registration->nama_lengkap }}</div>
                                        <div class="text-sm text-gray-500">{{ $registration->nama_panggilan }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ Str::limit($registration->alamat, 30) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $registration->submitted_at ? $registration->submitted_at->format('d M Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="status-badge
                                    @if($registration->status == 'submitted') bg-yellow-100 text-yellow-800
                                    @elseif($registration->status == 'verified') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ $registration->status_label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.registrations.show', $registration) }}" 
                                       class="action-btn text-blue-600 hover:text-blue-900" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    
                                    @if($registration->status == 'submitted')
                                        <form action="{{ route('admin.registrations.verify', $registration) }}" 
                                              method="POST" class="inline" 
                                              onsubmit="return confirm('Yakin ingin memverifikasi pendaftaran ini?')">
                                            @csrf
                                            <button type="submit" class="action-btn text-green-600 hover:text-green-900" title="Verifikasi">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        
                                        <form action="{{ route('admin.registrations.reject', $registration) }}" 
                                              method="POST" class="inline" 
                                              onsubmit="return confirm('Yakin ingin menolak pendaftaran ini?')">
                                            @csrf
                                            <button type="submit" class="action-btn text-red-600 hover:text-red-900" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <button class="action-btn text-gray-400 hover:text-gray-600" title="More">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl text-gray-300 mb-4 block"></i>
                                <p class="text-lg font-medium">Tidak ada data pendaftaran</p>
                                <p class="text-sm">Belum ada santri yang mengajukan pendaftaran</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($registrations->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between">
            <div class="text-sm text-gray-700">
                Menampilkan {{ $registrations->firstItem() }}-{{ $registrations->lastItem() }} dari {{ $registrations->total() }} data
            </div>
            
            <div class="flex items-center gap-2">
                <!-- Previous -->
                @if($registrations->onFirstPage())
                    <button class="pagination-btn px-3 py-2 text-gray-400 cursor-not-allowed" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                @else
                    <a href="{{ $registrations->previousPageUrl() }}" class="pagination-btn px-3 py-2 border border-gray-300 rounded-lg">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif
                
                <!-- Page Numbers -->
                @foreach($registrations->links()->elements[0] as $element)
                    @if(is_string($element))
                        <span class="px-3 py-2 text-gray-500">{{ $element }}</span>
                    @else
                        <a href="{{ $element['url'] }}" 
                           class="pagination-btn px-3 py-2 border border-gray-300 rounded-lg {{ $element['active'] ? 'active' : '' }}">
                            {{ $element['label'] }}
                        </a>
                    @endif
                @endforeach
                
                <!-- Next -->
                @if($registrations->hasMorePages())
                    <a href="{{ $registrations->nextPageUrl() }}" class="pagination-btn px-3 py-2 border border-gray-300 rounded-lg">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <button class="pagination-btn px-3 py-2 text-gray-400 cursor-not-allowed" disabled>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Auto-hide alerts
    setTimeout(() => {
        const alerts = document.querySelectorAll('.bg-green-50');
        alerts.forEach(alert => alert.remove());
    }, 5000);
    
    // Table row selection
    const tableRows = document.querySelectorAll('.table-row-hover');
    tableRows.forEach(row => {
        row.addEventListener('click', function(e) {
            // Don't select row if clicking on action buttons
            if (e.target.closest('.action-btn')) return;
            
            // Remove previous selection
            document.querySelectorAll('.table-row-hover').forEach(r => r.classList.remove('selected'));
            // Add selection to current row
            this.classList.add('selected');
        });
    });
</script>
@endpush
@endsection
