@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Vehicle</h2>
        <a href="{{ route('vehicles.index') }}" class="text-indigo-600 hover:text-indigo-900">
            &larr; Back to List
        </a>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg max-w-2xl mx-auto p-6">
        <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="plate_number" class="block text-sm font-medium text-gray-700">Plate Number</label>
                <input type="text" name="plate_number" id="plate_number" value="{{ old('plate_number', $vehicle->plate_number) }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('plate_number') border-red-500 @enderror" required>
                @error('plate_number')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="brand" class="block text-sm font-medium text-gray-700">Brand</label>
                <input type="text" name="brand" id="brand" value="{{ old('brand', $vehicle->brand) }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('brand') border-red-500 @enderror" required>
                @error('brand')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="model_name" class="block text-sm font-medium text-gray-700">Model Name</label>
                <input type="text" name="model_name" id="model_name" value="{{ old('model_name', $vehicle->model_name) }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('model_name') border-red-500 @enderror" required>
                @error('model_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                <select name="type" id="type" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('type') border-red-500 @enderror">
                    <option value="Mobil" {{ old('type', $vehicle->type) == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                    <option value="Motor" {{ old('type', $vehicle->type) == 'Motor' ? 'selected' : '' }}>Motor</option>
                </select>
                @error('type')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="daily_rate" class="block text-sm font-medium text-gray-700">Daily Rate (IDR)</label>
                <input type="number" name="daily_rate" id="daily_rate" value="{{ old('daily_rate', $vehicle->daily_rate) }}" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md @error('daily_rate') border-red-500 @enderror" min="0" required>
                @error('daily_rate')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('status') border-red-500 @enderror">
                    <option value="Tersedia" {{ old('status', $vehicle->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Disewa" {{ old('status', $vehicle->status) == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                    <option value="Perbaikan" {{ old('status', $vehicle->status) == 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Update Vehicle
                </button>
            </div>
        </form>
    </div>
@endsection
