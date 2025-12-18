@extends('layouts.app')

@section('title', __('messages.edit_student'))

@section('content')
<style>
    .form-container {
        max-width: 600px;
        margin: 0 auto;
    }

    .form-header {
        margin-bottom: 30px;
    }

    .form-header h2 {
        color: #374151;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 30px;
    }
</style>

<div class="form-container">
    <div class="form-header">
        <h2>{{ __('messages.edit_student') }}</h2>
    </div>

    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="first_name">{{ __('messages.first_name') }} *</label>
            <input type="text" 
                   id="first_name" 
                   name="first_name" 
                   class="form-control" 
                   value="{{ old('first_name', $student->first_name) }}" 
                   required>
            @error('first_name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="last_name">{{ __('messages.last_name') }} *</label>
            <input type="text" 
                   id="last_name" 
                   name="last_name" 
                   class="form-control" 
                   value="{{ old('last_name', $student->last_name) }}" 
                   required>
            @error('last_name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">{{ __('messages.email') }} *</label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   class="form-control" 
                   value="{{ old('email', $student->email) }}" 
                   required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="phone">{{ __('messages.phone') }}</label>
            <input type="text" 
                   id="phone" 
                   name="phone" 
                   class="form-control" 
                   value="{{ old('phone', $student->phone) }}">
            @error('phone')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="birth_date">{{ __('messages.birth_date') }}</label>
            <input type="date" 
                   id="birth_date" 
                   name="birth_date" 
                   class="form-control" 
                   value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}">
            @error('birth_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="address">{{ __('messages.address') }}</label>
            <textarea id="address" 
                      name="address" 
                      class="form-control" 
                      rows="3">{{ old('address', $student->address) }}</textarea>
            @error('address')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ __('messages.save') }}</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
        </div>
    </form>
</div>
@endsection
