@extends('layouts.dashboard')

@section('page-title', 'Messagerie')

@section('content')
<div class="h-[calc(100vh-12rem)] flex flex-col">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Messagerie</h1>
            <p class="mt-1 text-sm text-gray-500">Vos conversations privées</p>
        </div>
        @can('create-messages')
            <a href="{{ route('messages.create') }}"
                class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
            >
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                </svg>
                Nouveau message
            </a>
        @endcan
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden flex-1 flex flex-col">
        @if($conversations->isEmpty())
            <div class="flex-1 flex flex-col items-center justify-center p-6 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100">
                    <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                    </svg>
                </div>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">Aucune conversation</h3>
                <p class="mt-1 text-sm text-gray-500">Commencez une nouvelle conversation pour échanger avec d'autres utilisateurs.</p>
                @can('create-messages')
                    <div class="mt-6">
                        <a href="{{ route('messages.create') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                            </svg>
                            Nouveau message
                        </a>
                    </div>
                @endcan
            </div>
        @else
            <ul role="list" class="divide-y divide-gray-200 overflow-y-auto">
                @foreach($conversations as $conversation)
                    @php
                        $lastMessage = $conversation->lastMessage;
                        $otherUser = $conversation->users->where('id', '!=', auth()->id())->first();
                        $isUnread = $lastMessage && !$lastMessage->lu && $lastMessage->sender_id != auth()->id();
                    @endphp
                    <li class="relative hover:bg-gray-50 {{ $isUnread ? 'bg-blue-50' : '' }}">
                        <a href="{{ route('messages.show', $conversation) }}" class="block px-6 py-4">
                            <div class="flex items-center justify-between space-x-4">
                                <div class="flex items-center space-x-4 min-w-0">
                                    <div class="flex-shrink-0">
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-indigo-500">
                                            <span class="font-medium leading-none text-white">{{ substr($otherUser->name ?? '?', 0, 2) }}</span>
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between">
                                            <p class="truncate text-sm font-medium text-indigo-600">{{ $otherUser->name ?? 'Utilisateur inconnu' }}</p>
                                            <div class="ml-2 flex-shrink-0 flex">
                                                <p class="text-xs text-gray-500">{{ $lastMessage ? $lastMessage->created_at->diffForHumans() : '' }}</p>
                                            </div>
                                        </div>
                                        <div class="mt-1">
                                            <p class="text-sm text-gray-900 font-medium truncate">{{ $conversation->titre }}</p>
                                            <p class="text-sm text-gray-500 truncate">
                                                @if($lastMessage)
                                                    <span class="{{ $lastMessage->sender_id == auth()->id() ? 'text-gray-400' : '' }}">
                                                        {{ $lastMessage->sender_id == auth()->id() ? 'Vous: ' : '' }}
                                                    </span>
                                                    {{ $lastMessage->contenu }}
                                                @else
                                                    <em>Aucun message</em>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="border-t border-gray-200 px-6 py-4">
                {{ $conversations->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
