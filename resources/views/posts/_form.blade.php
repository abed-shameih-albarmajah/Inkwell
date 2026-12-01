{{-- Title --}}
<div>
    <label for="title" class="block text-sm font-semibold text-slate-700 mb-1.5">
        {{ __('ui.Title') }}
    </label>
    <input
        type="text"
        id="title"
        name="title"
        value="{{ old('title', $post->title ?? '') }}"
        maxlength="255"
        autocomplete="off"
        placeholder="{{ __('ui.Give your post a title…') }}"
        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition @error('title') border-rose-400 bg-rose-50 focus:ring-rose-400 @enderror"
    >
    @error('title')
        <p class="mt-1.5 text-xs text-rose-600 flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            {{ $message }}
        </p>
    @enderror
</div>

{{-- Description --}}
<div>
    <label for="description" class="block text-sm font-semibold text-slate-700 mb-1.5">
        {{ __('ui.Description') }}
    </label>
    <textarea
        id="description"
        name="description"
        rows="6"
        placeholder="{{ __('ui.Write your post content here…') }}"
        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent transition resize-none @error('description') border-rose-400 bg-rose-50 focus:ring-rose-400 @enderror"
    >{{ old('description', $post->description ?? '') }}</textarea>
    @error('description')
        <p class="mt-1.5 text-xs text-rose-600 flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            {{ $message }}
        </p>
    @enderror
</div>

{{-- Image upload --}}
<div>
    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
        {{ __('ui.Cover Image') }}
        <span class="font-normal text-slate-400 ml-1">{{ __('ui.optional') }}</span>
    </label>

    {{-- Current image preview with remove toggle (edit only) --}}
    @if (!empty($post->image))
        <div id="current-image-box"
             class="mb-4 rounded-xl border border-slate-200 bg-white p-3 transition-colors"
             data-hint-replace="{{ __('ui.Upload a new image below to replace it.') }}"
             data-hint-remove="{{ __('ui.This cover image will be removed when you save.') }}"
             data-label-remove="{{ __('ui.Remove cover') }}"
             data-label-keep="{{ __('ui.Keep cover') }}">
            <div class="flex items-center gap-4">
                <img
                    src="{{ asset('storage/' . $post->image) }}"
                    alt="{{ __('ui.Current cover') }}"
                    class="h-24 w-32 shrink-0 rounded-lg border border-slate-200 object-cover"
                >
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-slate-700">{{ __('ui.Current cover image') }}</p>
                    <p id="current-image-hint" class="mt-1 text-xs text-slate-400">
                        {{ __('ui.Upload a new image below to replace it.') }}
                    </p>
                    <button
                        type="button"
                        id="remove-image-btn"
                        class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition-colors hover:bg-rose-100"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                        <span id="remove-image-label">{{ __('ui.Remove cover') }}</span>
                    </button>
                </div>
            </div>
        </div>
        <input type="hidden" name="remove_image" id="remove-image-input" value="{{ old('remove_image', 0) }}">
    @endif

    {{-- Drop zone --}}
    <label for="image"
           id="image-dropzone"
           class="flex flex-col items-center justify-center w-full h-32 rounded-xl border-2 border-dashed border-slate-200 bg-slate-50 cursor-pointer hover:bg-violet-50 hover:border-violet-300 transition-colors @error('image') border-rose-400 bg-rose-50 @enderror">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
        </svg>
        <p class="text-sm text-slate-500">
            <span class="font-semibold text-violet-600">{{ __('ui.Click to upload') }}</span>
            {{ __('ui.or drag and drop') }}
        </p>
        <p class="text-xs text-slate-400 mt-1">{{ __('ui.PNG, JPG, JPEG, WEBP — max 2 MB') }}</p>
        <input
            id="image"
            type="file"
            name="image"
            accept="image/png,image/jpeg,image/webp"
            class="hidden"
        >
    </label>

    {{-- Client-side feedback (file name or error) --}}
    <p id="file-feedback"
       class="mt-1.5 text-xs hidden"
       data-msg-type="{{ __('ui.files_not_allowed') }}"
       data-msg-size="{{ __('ui.file_too_large') }}">
    </p>

    @error('image')
        <p class="mt-1.5 text-xs text-rose-600 flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            {{ $message }}
        </p>
    @enderror
</div>

{{-- Submit --}}
<div class="flex items-center gap-4 pt-2 border-t border-slate-100">
    <button
        type="submit"
        id="submit-btn"
        class="bg-violet-600 hover:bg-violet-700 text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-sm transition-colors"
    >
        {{ $submitLabel ?? __('ui.Save') }}
    </button>
    <a href="{{ route('posts.index') }}" class="text-sm text-slate-500 hover:text-slate-700 transition-colors">
        {{ __('ui.Cancel') }}
    </a>
</div>

<script>
    (function () {
        const input       = document.getElementById('image');
        const dropzone    = document.getElementById('image-dropzone');
        const feedback    = document.getElementById('file-feedback');
        const submitBtn   = document.getElementById('submit-btn');
        const removeInput = document.getElementById('remove-image-input');
        const removeBtn   = document.getElementById('remove-image-btn');
        const removeLabel = document.getElementById('remove-image-label');
        const imageBox    = document.getElementById('current-image-box');
        const imageHint   = document.getElementById('current-image-hint');

        // Translated strings rendered server-side into data attributes.
        const msgType    = feedback ? feedback.dataset.msgType : '';
        const msgSize    = feedback ? feedback.dataset.msgSize : '';
        const hintReplace = imageBox ? imageBox.dataset.hintReplace : '';
        const hintRemove  = imageBox ? imageBox.dataset.hintRemove  : '';
        const labelRemove = imageBox ? imageBox.dataset.labelRemove : '';
        const labelKeep   = imageBox ? imageBox.dataset.labelKeep   : '';

        const ALLOWED_TYPES = ['image/png', 'image/jpeg', 'image/webp'];
        const MAX_BYTES     = 2 * 1024 * 1024;

        function showError(msg) {
            feedback.textContent = msg;
            feedback.className   = 'mt-1.5 text-xs text-rose-600';
            feedback.classList.remove('hidden');
            dropzone.classList.add('border-rose-400', 'bg-rose-50');
            dropzone.classList.remove('border-slate-200', 'bg-slate-50');
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }

        function showSuccess(name) {
            feedback.textContent = '✓ ' + name;
            feedback.className   = 'mt-1.5 text-xs text-emerald-600';
            feedback.classList.remove('hidden');
            dropzone.classList.remove('border-rose-400', 'bg-rose-50');
            dropzone.classList.add('border-slate-200', 'bg-slate-50');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        function resetDropzone() {
            feedback.classList.add('hidden');
            dropzone.classList.remove('border-rose-400', 'bg-rose-50');
            dropzone.classList.add('border-slate-200', 'bg-slate-50');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        function applyRemoveState(removing) {
            if (!removeInput) return;
            removeInput.value = removing ? '1' : '0';

            if (imageBox) {
                imageBox.classList.toggle('border-rose-300',  removing);
                imageBox.classList.toggle('bg-rose-50',       removing);
                imageBox.classList.toggle('border-slate-200', !removing);
                imageBox.classList.toggle('bg-white',         !removing);
            }

            if (imageHint) {
                imageHint.textContent = removing ? hintRemove : hintReplace;
            }

            if (removeLabel) {
                removeLabel.textContent = removing ? labelKeep : labelRemove;
            }
        }

        if (input) {
            input.addEventListener('change', function () {
                if (!this.files.length) { resetDropzone(); return; }

                const file = this.files[0];

                if (!ALLOWED_TYPES.includes(file.type)) {
                    const ext = file.name.split('.').pop().toUpperCase();
                    showError('⚠ ' + ext + msgType);
                    this.value = '';
                    return;
                }

                if (file.size > MAX_BYTES) {
                    const mb = (file.size / 1024 / 1024).toFixed(1);
                    showError('⚠ ' + mb + msgSize);
                    this.value = '';
                    return;
                }

                showSuccess(file.name);
                applyRemoveState(false);
            });
        }

        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                const currentlyRemoving = removeInput.value === '1';
                applyRemoveState(!currentlyRemoving);

                if (!currentlyRemoving && input) {
                    input.value = '';
                    resetDropzone();
                }
            });

            applyRemoveState(removeInput.value === '1');
        }
    })();
</script>
