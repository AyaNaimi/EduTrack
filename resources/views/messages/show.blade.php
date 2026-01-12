@extends('layouts.dashboard')

@section('page-title', $conversation->titre)

@section('content')
<div class="h-[calc(100vh-10rem)] flex flex-col bg-white shadow rounded-lg overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
        <div class="flex items-center">
            <a href="{{ route('messages.index') }}" class="mr-4 text-gray-400 hover:text-gray-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
            </a>
            <div>
                <h1 class="text-lg font-bold text-gray-900">{{ $conversation->titre }}</h1>
                <p class="text-sm text-gray-500">
                    Avec : 
                    @foreach($conversation->users as $user)
                        @if($user->id !== auth()->id())
                            <span class="font-medium text-gray-700">{{ $user->name }}</span>
                        @endif
                    @endforeach
                </p>
            </div>
        </div>
        
        <!-- Options (dropdown could go here) -->
    </div>

    <!-- Messages List -->
    <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-gray-50" id="messages-container">
        @foreach($conversation->messages as $message)
            <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                <div class="flex max-w-[75%] {{ $message->sender_id === auth()->id() ? 'flex-row-reverse' : 'flex-row' }}">
                    <!-- Avatar -->
                    <div class="flex-shrink-0 {{ $message->sender_id === auth()->id() ? 'ml-3' : 'mr-3' }}">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full {{ $message->sender_id === auth()->id() ? 'bg-indigo-600' : 'bg-gray-400' }}">
                            <span class="text-xs font-medium leading-none text-white">
                                {{ substr($message->sender->name ?? '?', 0, 2) }}
                            </span>
                        </span>
                    </div>
                    
                    <!-- Message Bubble -->
                    <div>
                        <div class="rounded-lg px-4 py-2 shadow-sm {{ $message->sender_id === auth()->id() ? 'bg-indigo-600 text-white' : 'bg-white text-gray-900' }}">
                            <p class="text-sm whitespace-pre-wrap">{{ $message->contenu }}</p>
                        </div>
                        <p class="mt-1 text-xs text-gray-500 {{ $message->sender_id === auth()->id() ? 'text-right' : 'text-left' }}">
                            {{ $message->created_at->format('d/m/Y H:i') }}
                            @if($message->sender_id === auth()->id())
                                <span class="ml-1">
                                    @if($message->lu)
                                        <span class="text-indigo-600 font-bold">✓✓</span>
                                    @else
                                        <span>✓</span>
                                    @endif
                                </span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Reply Form -->
    <div class="px-6 py-4 border-t border-gray-200 bg-white">
        <form action="{{ route('messages.update', $conversation->id) }}" method="POST" class="flex items-end space-x-4">
            @csrf
            @method('PUT')
            
            <div class="flex-1 min-w-0">
                <label for="contenu" class="sr-only">Votre message</label>
                <textarea 
                    name="contenu" 
                    id="contenu" 
                    rows="2" 
                    class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm resize-none" 
                    placeholder="Écrivez votre message..."
                    required
                ></textarea>
            </div>
            
            <div class="flex-shrink-0">
                <button type="submit" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    Envoyer
                    <svg class="ml-2 -mr-0.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Scroll to bottom of messages container
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('messages-container');
        container.scrollTop = container.scrollHeight;
    });
</script>
@endsection
