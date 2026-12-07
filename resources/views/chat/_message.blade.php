{{-- @var \App\Models\Message $message --}}
{{-- @var bool $isOwn --}}
<div class="flex {{ $isOwn ? 'justify-end' : 'justify-start' }}" data-message-id="{{ $message->id }}">
    <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm shadow-sm {{ $isOwn ? 'rounded-br-md bg-blue-600 text-white' : 'rounded-bl-md border border-slate-200 bg-white text-slate-800' }}">
        @unless ($isOwn)
            <p class="mb-1 text-xs font-semibold {{ $isOwn ? 'text-blue-100' : 'text-slate-500' }}">
                {{ $message->sender?->name ?? __('chat.counterpart') }}
            </p>
        @endunless
        <p class="whitespace-pre-line break-words leading-6">{{ $message->body }}</p>
        <p class="mt-2 text-[11px] {{ $isOwn ? 'text-right text-blue-100' : 'text-slate-400' }}">
            {{ $message->created_at?->format('d.m.Y H:i') }}
        </p>
    </div>
</div>
