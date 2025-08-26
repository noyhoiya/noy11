@extends('layouts.app')

@section('title', 'ໜ້າຫຼັກ - ສູນການເງິນ')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">ໜ້າຫຼັກ</h1>
        <div class="flex space-x-4">
            <a href="/cash-requests/create" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                ສ້າງຄຳຂໍໃໝ່
            </a>
            <a href="/vault-movements/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                ການເຄື່ອນໄຫວໃໝ່
            </a>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">ຕູ້ເງິນທີ່ໃຊ້ງານ</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_vaults'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                    <div class="icon-vault text-xl text-green-600"></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">ຄຳຂໍລໍຖ້າ</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_requests'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                    <div class="icon-clock text-xl text-yellow-600"></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">ການເຄື່ອນໄຫວລ່າສຸດ</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['recent_movements'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                    <div class="icon-arrow-right-left text-xl text-blue-600"></div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">ຜູ້ໃຊ້ທີ່ໃຊ້ງານ</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['active_users'] }}</p>
                </div>
                <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center">
                    <div class="icon-users text-xl text-purple-600"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">ຄຳຂໍເງິນສົດລ່າສຸດ</h3>
            </div>
            <div class="p-6">
                @forelse($recentRequests as $request)
                    <div class="flex items-center justify-between py-3 border-b last:border-b-0">
                        <div>
                            <p class="font-medium">{{ $request->requesterUser->full_name }}</p>
                            <p class="text-sm text-gray-600">₭{{ number_format($request->amount_cents / 100, 2) }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full 
                            @if($request->status === 'PENDING') bg-yellow-100 text-yellow-800
                            @elseif($request->status === 'APPROVED') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            @if($request->status === 'PENDING') ລໍຖ້າ
                            @elseif($request->status === 'APPROVED') ອະນຸມັດ
                            @elseif($request->status === 'REJECTED') ປະຕິເສດ
                            @else {{ $request->status }} @endif
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500">ບໍ່ມີຄຳຂໍລ່າສຸດ</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">ການເຄື່ອນໄຫວລ່າສຸດ</h3>
            </div>
            <div class="p-6">
                @forelse($recentMovements as $movement)
                    <div class="flex items-center justify-between py-3 border-b last:border-b-0">
                        <div>
                            <p class="font-medium">{{ $movement->fromVault->vault_name }} → {{ $movement->toVault->vault_name }}</p>
                            <p class="text-sm text-gray-600">₭{{ number_format($movement->amount_cents / 100, 2) }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                            @if($movement->status === 'POSTED') ລົງບັນທຶກ
                            @elseif($movement->status === 'DRAFT') ແບບຮ່າງ
                            @else {{ $movement->status }} @endif
                        </span>
                    </div>
                @empty
                    <p class="text-gray-500">ບໍ່ມີການເຄື່ອນໄຫວລ່າສຸດ</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection