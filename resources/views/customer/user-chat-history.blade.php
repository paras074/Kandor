<x-customer-layout>
    <div class="col-12">
		@if (\Session::has('error'))
			<div class="alert alert-danger">
				<ul>
					<li>{!! \Session::get('error') !!}</li>
				</ul>
			</div>
		@endif
		@if (\Session::has('success'))
			<div class="alert alert-success">
				<ul>
					<li>{!! \Session::get('success') !!}</li>
				</ul>
			</div>
		@endif
		<div class="common-header">
			<h2 class="title_addcust">Chat History</h2>
		</div>
		<div class="main-chatbox-upper">
			<div class="chat_box">
				<div class="chat-head-t">
					<div class="user">
						<div class="avatar">
							<div class="chat-user-avatar">
								<span>k</span>
							</div>
						</div>
						<div class="name">Kandor</div>
					</div>
				</div>
				<div class="chat-box-wrape" id="chat_main">
					<div class="chat-body" id="chatBody">
						@if(count($get_user_chat) > 0)
							@foreach($get_user_chat as $key => $value)
								@php
									$message_type = '';
									$date_class = '';
									if($value->message_for == 'user'){
										$message_type = 'incoming';
										$date_class = 'int';
										$dv_class = 'bubble';
									}else{
										$message_type = 'outgoing';
										$date_class = 'outt';
										$dv_class = 'lower';
									}
								@endphp
								<div class="<?php echo $message_type; ?>">
									<div class="<?php echo $dv_class; ?>">
										<p>{{ $value->message }}</p>
										<div class="bubble-bottom-<?php echo $message_type; ?>-datetime">
											<div class="chat-date-<?php echo $date_class; ?>"><?php echo date('d M, Y h:i A', strtotime($value->created_at)) ?></div>
										</div>
									</div>
								</div>
							@endforeach
						@else
							<p class="m-0 text-center">No message found!</p>
						@endif
					</div>
				</div>
				<div class="foot">
                    @if(count($get_user_chat) > 0)
                        <form action="{{ route('customer.user_chat_history') }}" method="POST" class="d-flex w-100 justify-content-between">
                            @csrf
                            <input type="hidden" name="advocate_id" value="{{ $get_advocate_id }}">
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                            <input type="text" id="chatInput" name="message" class="chat-msg-t" placeholder="Type a message..." required />
                            <button class="send-chat-btn" id="sendButton" type="submit"><i class="fa fa-paper-plane"></i></button>
                        </form>
                    @endif
				</div>
			</div>
		</div>
	</div>	
	<script>
    	window.addEventListener('load', function () {
			const chatBody = document.getElementById('chat_main');
			chatBody.scrollTop = chatBody.scrollHeight;
		});
	</script>
</x-customer-layout>