@csrf

<div class="bg-white shadow-xl rounded-2xl p-8 space-y-6">

    {{-- Title --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Title
        </label>
        <input type="text"
               name="title"
               value="{{ old('title', $task->title ?? '') }}"
               class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
               required>
        @error('title')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Description --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Description
        </label>
        <textarea name="description"
                  rows="4"
                  class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  required>{{ old('description', $task->description ?? '') }}</textarea>
        @error('description')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Priority --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Priority
        </label>
        <select name="priority"
                class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                required>
            <option value="">Select Priority</option>
            <option value="low" {{ old('priority', $task->priority ?? '') == 'low' ? 'selected' : '' }}>Low</option>
            <option value="medium" {{ old('priority', $task->priority ?? '') == 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="high" {{ old('priority', $task->priority ?? '') == 'high' ? 'selected' : '' }}>High</option>
        </select>
        @error('priority')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Due Date --}}
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Due Date
        </label>
        <input type="date"
               name="due_date"
               value="{{ old('due_date', $task->due_date ?? '') }}"
               class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
               required>
        @error('due_date')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Assign To (Admin only) --}}
    @if(auth()->user()->role === 'admin')
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
            Assign To
        </label>
        <select name="assigned_to"
                class="w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                required>
            <option value="">Select User</option>
            @foreach(\App\Models\User::where('role', 'user')->get() as $user)
                <option value="{{ $user->id }}"
                    {{ old('assigned_to', $task->assigned_to ?? '') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('assigned_to')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>
    @endif

    {{-- Buttons --}}
    <div class="flex justify-end space-x-4 pt-4">
        <a href="{{ route('tasks.index') }}"
           class="px-6 py-2 rounded-lg bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
            Cancel
        </a>

        <button type="submit"
                class="px-6 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
            {{ $button ?? 'Save Task' }}
        </button>
    </div>
</div>