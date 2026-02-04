@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <h4>Conversations</h4>
            <div class="list-group">
                <!-- List of conversations would go here -->
                <a href="#" class="list-group-item list-group-item-action active">
                    {{ $recipient->name }}
                </a>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Chat with {{ $recipient->name }}</h5>
                </div>
                <div class="card-body chat-messages" style="height: 400px; overflow-y: auto;">
                    @foreach($messages as $message)
                        @if($message->sender_id == Auth::id())
                            <div class="d-flex justify-content-end mb-2">
                                <div class="bg-primary text-white p-2 rounded" style="max-width: 70%;">
                                    {{ $message->content }}
                                    <small class="d-block text-right mt-1">
                                        {{ $message->created_at->format('H:i') }}
                                    </small>
                                </div>
                            </div>
                        @else
                            <div class="d-flex justify-content-start mb-2">
                                <div class="bg-light p-2 rounded" style="max-width: 70%;">
                                    {{ $message->content }}
                                    <small class="d-block text-left mt-1">
                                        {{ $message->created_at->format('H:i') }}
                                    </small>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="card-footer">
                    <form id="message-form" action="{{ route('client.messages.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $recipient->id }}">
                        <div class="input-group">
                            <input type="text" name="content" id="message-content" class="form-control" placeholder="Type your message..." required>
                            <button type="submit" class="btn btn-primary">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('message-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            // Clear the input field
            document.getElementById('message-content').value = '';
            
            // Reload the page to show the new message
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});
</script>
@endsection