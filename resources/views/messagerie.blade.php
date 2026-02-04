@extends('layouts.app')

@section('title', 'Messagerie | NovaCom')

@section('styles')
<style>
    .chat-container {
        display: grid;
        grid-template-columns: 350px 1fr;
        height: calc(100vh - 180px);
        background: #fff;
        margin-top: 20px;
        border-radius: 12px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .chat-sidebar {
        border-right: 1px solid #eee;
        display: flex;
        flex-direction: column;
    }
    .contact-list { 
        overflow-y: auto; 
        flex: 1; 
    }
    .contact-item {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        cursor: pointer;
        transition: all 0.2s ease;
        border-bottom: 1px solid #f8f9fa;
        text-decoration: none;
        color: inherit;
    }
    .contact-item:hover { background: #f0f7ff; }
    .contact-item.active { background: #eef2f7; border-left: 4px solid var(--primary-blue); }
    
    .contact-img { 
        width: 48px; 
        height: 48px; 
        border-radius: 50%; 
        margin-right: 15px;
        object-fit: cover;
    }

    .chat-window { 
        display: flex; 
        flex-direction: column; 
        background: #f4f7f6;
    }
    .chat-header {
        padding: 15px 25px;
        background: #fff;
        display: flex;
        align-items: center;
        border-bottom: 1px solid #eee;
    }
    .chat-messages {
        flex: 1;
        padding: 25px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .message { 
        max-width: 70%; 
        padding: 12px 18px; 
        border-radius: 18px; 
        font-size: 0.95rem;
    }
    .msg-received { background: #fff; align-self: flex-start; border-bottom-left-radius: 2px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    .msg-sent { background: var(--primary-blue); color: #fff; align-self: flex-end; border-bottom-right-radius: 2px; }

    .chat-input-area { 
        padding: 20px; 
        background: #fff; 
        display: flex; 
        gap: 10px;
        border-top: 1px solid #eee;
    }
    .chat-input-area input {
        flex: 1;
        padding: 12px 20px;
        border: 1px solid #ddd;
        border-radius: 30px;
        outline: none;
    }

    @media (max-width: 768px) {
        .chat-container { 
            grid-template-columns: 1fr; 
            height: calc(100vh - 120px);
            margin: 10px 0;
        }
        .chat-sidebar { 
            display: {{ isset($recipient) ? 'none' : 'block' }}; 
            width: 100%;
        }
        .chat-window { 
            display: {{ isset($recipient) ? 'flex' : 'none' }}; 
            width: 100%;
        }
        .chat-header {
            padding: 10px 15px;
        }
        .back-button {
            display: block !important;
            margin-right: 15px;
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--primary-blue);
        }
    }
    .back-button { display: none; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="chat-container">
        <aside class="chat-sidebar">
            <div style="padding: 20px; border-bottom: 1px solid #eee;">
                <h3 style="font-weight: 700;">Discussions</h3>
            </div>
            <div class="contact-list">
                @forelse($users as $userId => $user)
                    <a href="{{ route(Auth::user()->role === 'prestataire' ? 'prestataire.messages.show' : 'client.messages.show', $userId) }}" 
                       class="contact-item {{ (isset($recipient) && $recipient->id == $userId) ? 'active' : '' }}">
                        <img src="{{ $user->profile && $user->profile->profile_image ? asset('storage/'.$user->profile->profile_image) : asset('images/default-avatar.png') }}" class="contact-img">
                        <div style="flex: 1;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <strong>{{ $user->name }}</strong>
                                <small style="color: #999;">{{ $conversations[$userId]->isNotEmpty() ? $conversations[$userId]->first()->created_at->diffForHumans(null, true) : 'Nouveau' }}</small>
                            </div>
                            <p style="font-size:0.85rem; color:#888; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px;">
                                {{ $conversations[$userId]->isNotEmpty() ? $conversations[$userId]->first()->content : 'Démarrer une discussion...' }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div style="padding: 40px 20px; text-align: center; color: #888;">
                        <p>Aucune conversation pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </aside>

        <main class="chat-window">
            @if(isset($recipient))
                <div class="chat-header">
                    <button class="back-button" onclick="window.location.href='{{ route(Auth::user()->role === 'prestataire' ? 'prestataire.messages.index' : 'client.messages.index') }}'">←</button>
                    <img src="{{ $recipient->profile && $recipient->profile->profile_image ? asset('storage/'.$recipient->profile->profile_image) : asset('images/default-avatar.png') }}" 
                         style="width: 40px; height: 40px; border-radius: 50%; margin-right: 15px;">
                    <div style="flex: 1;">
                        <h4 style="margin: 0;">{{ $recipient->name }}</h4>
                        <small style="color: #2ecc71;">En ligne</small>
                    </div>
                </div>

                <div class="chat-messages" id="chatBox">
                    @foreach($messages as $msg)
                        <div class="message {{ $msg->sender_id == Auth::id() ? 'msg-sent' : 'msg-received' }}">
                            {{ $msg->content }}
                            <div style="font-size: 0.7rem; opacity: 0.7; margin-top: 5px; text-align: right;">
                                {{ $msg->created_at->format('H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <form class="chat-input-area" id="msgForm" action="{{ route(Auth::user()->role === 'prestataire' ? 'prestataire.messages.store' : 'client.messages.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $recipient->id }}">
                    <input type="text" name="content" id="msgInput" placeholder="Écrivez votre message..." required autocomplete="off">
                    <button type="submit" class="btn btn-primary" style="border-radius: 50px; padding: 10px 25px;">Envoyer</button>
                </form>
            @else
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #888;">
                    <div style="font-size: 5rem; margin-bottom: 20px;">Messages</div>
                    <h3>Sélectionnez une discussion</h3>
                    <p>Choisissez un contact pour voir vos messages.</p>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatBox = document.getElementById('chatBox');
        const msgForm = document.getElementById('msgForm');
        const msgInput = document.getElementById('msgInput');

        if (chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        if (msgForm) {
            msgForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const content = msgInput.value.trim();
                if (!content) return;

                const formData = new FormData(this);
                
                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Create and append the new message element
                        const msgDiv = document.createElement('div');
                        msgDiv.className = 'message msg-sent';
                        msgDiv.innerHTML = `
                            ${data.message.content}
                            <div style="font-size: 0.7rem; opacity: 0.7; margin-top: 5px; text-align: right;">
                                ${new Date().getHours()}:${String(new Date().getMinutes()).padStart(2, '0')}
                            </div>
                        `;
                        chatBox.appendChild(msgDiv);
                        
                        // Clear input and scroll
                        msgInput.value = '';
                        chatBox.scrollTop = chatBox.scrollHeight;
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        }
    });
</script>
@endsection