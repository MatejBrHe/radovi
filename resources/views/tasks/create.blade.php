<x-app-layout>

<div class="container">

    <h1>{{ __('tasks.create_task') }}</h1>

    {{-- Language Switcher --}}
    <div class="mb-3">
        <a href="{{ route('lang.switch', 'hr') }}">HR</a> |
        <a href="{{ route('lang.switch', 'en') }}">EN</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">{{ __('tasks.title') }}</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('tasks.title_en') }}</label>
            <input type="text" name="title_en" class="form-control" value="{{ old('title_en') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('tasks.short_description') }}</label>
            <textarea name="short_description" class="form-control">{{ old('short_description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('tasks.study_type') }}</label>
            <select name="study_type" class="form-select" required>
                <option value="strucni">{{ __('tasks.strucni') }}</option>
                <option value="preddiplomski">{{ __('tasks.preddiplomski') }}</option>
                <option value="diplomski">{{ __('tasks.diplomski') }}</option>
            </select>
        </div>

        <button class="btn btn-primary" type="submit">
            {{ __('tasks.save') }}
        </button>

    </form>
</div>

</x-app-layout>

