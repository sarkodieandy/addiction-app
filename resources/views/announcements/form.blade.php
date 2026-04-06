<div class="space-y-6">
    <div>
        <x-input-label for="title" value="Title" />
        <x-text-input id="title" name="title" class="mt-1 block w-full" :value="old('title', $announcement->title ?? null)" required />
    </div>
    <div>
        <x-input-label for="audience" value="Audience" />
        <select id="audience" name="audience" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">
            @foreach (['all', 'teachers', 'parents', 'students'] as $audience)
                <option value="{{ $audience }}" @selected(old('audience', $announcement->audience ?? 'all') === $audience)>{{ ucfirst($audience) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <x-input-label for="body" value="Message" />
        <textarea id="body" name="body" rows="6" class="mt-1 block w-full rounded-xl border-slate-300 text-sm">{{ old('body', $announcement->body ?? null) }}</textarea>
    </div>
    <div>
        <x-input-label for="published_at" value="Publish At" />
        <x-text-input id="published_at" name="published_at" type="datetime-local" class="mt-1 block w-full" :value="old('published_at', optional($announcement->published_at ?? now())->format('Y-m-d\TH:i'))" />
    </div>
</div>
