@php($course = $course ?? new \App\Models\Course(['is_active' => true]))
<x-form-input name="name" label="Name" :value="$course->name" />
<x-form-textarea name="description" label="Description" :value="$course->description" />
<x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration" />
<x-form-input name="fee" label="Fee" type="number" step="0.01" min="0" :value="$course->fee" />
<div><label class="field-label" for="difficulty">Difficulty</label><select class="field-input" id="difficulty" name="difficulty">@foreach(['Easy', 'Medium', 'Hard'] as $level)<option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>@endforeach</select>@error('difficulty')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
<div class="flex items-center gap-2"><input type="hidden" name="is_active" value="0"><input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $course->is_active))><label for="is_active">Active</label></div>
